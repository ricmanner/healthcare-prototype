<?php
session_start();
require 'functions.php';
require 'db.php';
?>
<!DOCTYPE html>
<html lang="sv">

<head>
    <?php
renderRegHead('Boka tid hos kurator');
    ?>   
    <script>
        function confirmBooking() {
            return confirm('Är du säker på att du vill boka den här tiden?');
        }

        // Auto skicka appointment type form vid en förändring
        function onAppointmentTypeChange() {
            document.getElementById('appointmentTypeForm').submit();
        }
    </script>
</head>

<body>
    <?php
    renderHeaderAndNav();
    
    // Check if ERP system is available
    $erpAvailable = false;
    $config = @include('config.php');
    if ($config) {
        $baseurl = 'http://193.93.250.83:8080/';
        $ch = @curl_init($baseurl);
        if ($ch) {
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 2);
            @curl_exec($ch);
            if (curl_errno($ch) == 0) {
                $erpAvailable = true;
            }
            curl_close($ch);
        }
    }
    
    if (!$erpAvailable) {
        echo "<div style='max-width: 800px; margin: 50px auto; padding: 30px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; text-align: center;'>";
        echo "<h2 style='color: #856404; margin-bottom: 20px;'>⚠️ Begränsad funktionalitet</h2>";
        echo "<p style='font-size: 16px; color: #856404; margin-bottom: 15px;'>Denna sida kräver anslutning till vårdcentralens journalsystem (ERP).</p>";
        echo "<p style='font-size: 14px; color: #856404;'><strong>Obs:</strong> Detta är en demo-version för portfolio. I produktionsmiljön skulle denna sida hämta kuratorers scheman från det externa journalsystemet via REST API.</p>";
        echo "<p style='margin-top: 20px;'><a href='mainMenu.php' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Tillbaka till huvudmeny</a></p>";
        echo "</div>";
        echo "</body></html>";
        exit();
    }
    
    // Original ERP code below
    $api_key = $config['api_key'];
    $api_secret = $config['api_secret'];
    $headers = [
        'Content-Type: application/json',
        'Authorization: token ' . $api_key . ':' . $api_secret
    ];
    $cookiepath = "/tmp/cookies.txt";
    $tmeout = 3600;

    // Nollställa session arrayen
    unset($_SESSION['bookingDetails']);

    // Om POST skickas, lagra symptomdata i session
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['depressed']) && isset($_POST['anxiety']) && isset($_POST['curatorDescription'])) {
            $_SESSION['curatorSymptoms'] = [
                'depressed' => $_POST['depressed'],
                'anxiety' => $_POST['anxiety'],
                'curatorDescription' => $_POST['curatorDescription']
            ];
        }
    }

    $appointmentType = $_GET['appointmentType'] ?? '';

    // Hämta sjuksköterskor för "Vårdcentral G5", deras namn och "ID"
    $fields = '["name", "practitioner_name"]';
    $filters = '[["hospital", "=", "Vårdcentral G5.1"]]';
    try {
        $ch1 = curl_init($baseurl . 'api/resource/Healthcare%20Practitioner/?fields=' . urlencode($fields) . '&filters=' . urlencode($filters));
        $practitionerResponse = curlExecuteGET($ch1, $headers, $cookiepath, $tmeout);
    } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
    }
    ?>
    <!-- DROPDOWN FÖR VAL AV SJUKSKÖTERSKA -->
    <section class="practitioners">
        <h1>Boka en tid</h1>
        <p>Välj typ av besök, en kurator, typ av möte, och sedan en ledig tid</p>

        <!-- Appointment Type Form - synlig (alltid?) -->
        <form method="GET" id="appointmentTypeForm">
            <label for="appointmentType">Typ av besök:</label>
            <select name="appointmentType" id="appointmentType" onchange="onAppointmentTypeChange()">
                <option value="" disabled <?php echo empty($appointmentType) ? 'selected' : ''; ?>>Välj typ av besök</option>
                <option value="Återbesök (G5)" <?php echo ($appointmentType === "Återbesök (G5)") ? 'selected' : ''; ?>>Återbesök (G5)</option>
                <option value="Nybesök (G5)" <?php echo ($appointmentType === "Nybesök (G5)") ? 'selected' : ''; ?>>Nybesök (G5)</option>
            </select>

        </form>

        <?php
        // Visa nurse dropdown BARA om appointmentType är vald.
        if (!empty($appointmentType)) {
        ?>
            <form action="" method="GET">
                <input type="hidden" name="appointmentType" value="<?php echo htmlspecialchars($appointmentType, ENT_QUOTES, 'UTF-8'); ?>" />
                <label for="practitioner">Välj en kurator:</label>
                <select id="practitioner" name="practitioner" onchange="this.form.submit()">
                    <?php if (isset($_GET['practitioner'])) {
                        $selectedPractitioner = explode(",", $_GET['practitioner']);
                        echo "<option value='' disabled selected>" . htmlspecialchars($selectedPractitioner[0]) . "</option>";
                    } else {
                        echo "<option value='' disabled selected>Välj en kurator</option>";
                    }

                    if (!empty($practitionerResponse['response'])) {
                        foreach ($practitionerResponse['response'] as $practitionerData) {
                        }
                        foreach ($practitionerData as $practitionerRow) {
                            if (isset($selectedPractitioner[0]) && $practitionerRow['practitioner_name'] == $selectedPractitioner[0]) {
                                continue;
                            }
                            echo "<option value='" . htmlspecialchars($practitionerRow['practitioner_name']) . "," . htmlspecialchars($practitionerRow['name']) . "'>" . htmlspecialchars($practitionerRow['practitioner_name']) . "</option>";
                        }
                    } else {
                        echo "<option disabled>Inga kuratorer hittades.</option>";
                    }
                    ?>
                </select>
            </form>
        <?php
        }

        //När sjuksköterska är vald hämta alla tider från dennes schema (practitioner schedule)
        if (!empty($appointmentType) && isset($_GET['practitioner']) && !empty($_GET['practitioner'])) {

            if (!isset($_SESSION['videoconf'])) {
                $_SESSION['videoconf'] = '0';
            }
            //Digitalt möte eller fysiskt möte?
            if (isset($_POST['meeting'])) {
                $_SESSION['videoconf'] = $_POST['meeting'];
            }
            echo "<div class='meetingType'>";
            echo "<form action='' method='POST'>";
            echo "<input type='radio' name='meeting' id='video' value='1' required onchange='this.form.submit()'";
            if ($_SESSION['videoconf'] == '1') {
                echo " checked";
            }
            echo "/>";
            echo "<label for='video'>Videomöte</label>";

            echo "<input type='radio' name='meeting' id='plats' value='0' onchange='this.form.submit()'";
            if ($_SESSION['videoconf'] == '0') {
                echo "checked";
            }
            echo "/>";
            echo "<label for='plats'>Möte på plats</label>";
            echo "</form>";
            echo "</div>";




            $practitionerInfo = $_GET['practitioner']; //pracName + name
            $data = explode(',', $practitionerInfo);
            $practitioner = $data[0]; //pracName
            $practitionerID = $data[1]; //name
            try {
                $ch2 = curl_init($baseurl . 'api/resource/Practitioner%20Schedule/' . rawurlencode($practitioner));
                $practitionerSchedule = curlExecuteGET($ch2, $headers, $cookiepath, $tmeout);
                // curlError($practitionerSchedule);
            } catch (Exception $e) {
                echo 'Caught exception: ', $e->getMessage(), "\n";
            }

            $allTimeSlots = []; //Array med alla bokningsbara tider för vald sjuksköterska

            if (!empty($practitionerSchedule['response'])) {
                foreach ($practitionerSchedule['response'] as $scheduleData) {
                }
                foreach ($scheduleData['time_slots'] as $timeSlot) {
                    $allTimeSlots[] = [
                        'day' => $timeSlot['day'],
                        'from_time' => $timeSlot['from_time'],
                        'to_time' => $timeSlot['to_time']
                    ];
                }

                $calendarStart = new DateTime('today', new DateTimeZone('Europe/Stockholm'));
                $calendarEnd = (clone $calendarStart)->modify('+31 days');

                //mapping av månader
                //Arrayen - alla veckodagar med deras respektive datum för aktuell månad (vilka datum som hör till vilken veckodag)
                $daysInMonth = [];
                $currentIter = clone $calendarStart;
                while ($currentIter <= $calendarEnd) {
                    $weekday = $currentIter->format('l'); //Hämtar veckodag för aktuell dag
                    $daysInMonth[$weekday][] = $currentIter->format('Y-m-d'); //Lägger till datum i assoc-array
                    $currentIter->modify('+1 day');
                }


                // $startDate = new DateTime('first day of this month'); //Startdatum
                // $endDate = new DateTime('last day of this month'); //Slutdatum


                // Skapa en lista med svenska månader
                //för att visa aktuell månad i rubriken
                $swedishMonths = ["Januari", "Februari", "Mars", "April", "Maj", "Juni", "Juli", "Augusti", "September", "Oktober", "November", "December"];
                $monthIndex = (int)$calendarStart->format('n') - 1;
                $monthName = $swedishMonths[$monthIndex] . " " . $calendarStart->format('Y');

                $allTimeSlotsWithDate = []; //Array som ska innehålla alla tider för alla datum i aktuell månad. (alla tider måndag 01-12-2024, alla tider måndag 08-12-2024 osv.)
                foreach ($allTimeSlots as $d) { //För varje tid/veckdag, placera tiden i $data(måndag 8:30-8:50)
                    $day = $d['day']; //För varje tid lagra veckodag i $day
                    if (isset($daysInMonth[$day])) { //kollar om det finns en array med samma namn som värdet i $day i arrayen daysinMonth (med alla datum som är en måndag ex. denna månad)
                        foreach ($daysInMonth[$day] as $date) { //För varje rad i daysInMonth lagra värdet på raden i date (ex 2024-12-05)
                            $timeSlotWithDate = $d; //Placerar varje $data i $timeSlotWithDate för att skapa en ny variabel.
                            $timeSlotWithDate['date'] = $date; // Lägger till en nyckel 'date' med värdet $date till $timeSlotWithDate.
                            $allTimeSlotsWithDate[] = $timeSlotWithDate; // Lägger till $timeSlotWithDate i slutresultatet $allTimeSlotsWithDate.
                            //allTimeSoltswithDate innehåller nu samma som $allTimeSlots men med datum på formatet Y-m-d (men med tider för alla datum)
                        }
                    }
                }

                $weekDays = ['Måndag', 'Tisdag', 'Onsdag', 'Torsdag', 'Fredag', 'Lördag', 'Söndag'];

                //Vald dag om någon
                $chosenDate = $_GET['trip-start'] ?? null;

                if (isset($_GET['trip-start']) && !empty($_GET['trip-start'])) {
                    $chosenMonth = date('m', strtotime($_GET['trip-start']));
                    $showMonth = (int)$chosenMonth - 1;

                    $showYear = substr($_GET['trip-start'], 0, 4);
                } else {
                    $showMonth = date('m') - 1;
                    $showYear = date('Y');
                }

                echo "<div class='calendar-container'>";
                echo "<h2>" . $swedishMonths[$showMonth] . " " . $showYear . "</h2>";
                echo "<table class='calendar'>";
                echo "<tr>";
                foreach ($weekDays as $dayName) {
                    echo "<th>" . htmlspecialchars($dayName) . "</th>";
                }
                echo "</tr><tr>";

                $startDayOfWeek = (int)$calendarStart->format('N');
                $emptyCells = $startDayOfWeek - 1;
                for ($i = 0; $i < $emptyCells; $i++) {
                    echo "<td></td>";
                }

                $cellsPrinted = $emptyCells;
                $dateRange = new DatePeriod($calendarStart, new DateInterval('P1D'), $calendarEnd->modify('+1 day'));

                
                //HÄR BÖRJAR DET ATT GRÅA UT HELGDAGAR
                //loop skriver ut varje dag i kalendern
                foreach ($dateRange as $date) {
                    $cellDate = $date->format('Y-m-d');
                    $dayNum = $date->format('j');

                    $highlightClass = '';
                    if ($chosenDate && $cellDate === $chosenDate) {
                        $highlightClass = 'highlighted';
                    }

                    // Bestäm om det är lördag (6) eller söndag (7)
                    $dayOfWeek = (int)$date->format('N');
                    if ($dayOfWeek == 6 || $dayOfWeek == 7) {
                        // Helg: Grå
                        echo "<td class='grey'>$dayNum</td>";
                    } else {
                        // Mån-fre, klickbar.
                        echo "<td class='$highlightClass'><a href='?appointmentType="
                            . urlencode($appointmentType) 
                            . "&practitioner=" . urlencode($practitionerInfo) 
                            . "&trip-start=" . $cellDate . "'>$dayNum</a></td>";
                    }

                    
                    $cellsPrinted++;

                    
                    if ($cellsPrinted % 7 === 0) {
                        echo "</tr><tr>";
                    }
                }

                
                while ($cellsPrinted % 7 !== 0) {
                    echo "<td></td>";
                    $cellsPrinted++;
                }
                // HÄR SLUTAR ATT GRÅA UT HELGDAGAR.

                echo "</tr></table>";
                echo "</div>";

                // Om datum är valt och trip-start finns, hämta tider
                if ($chosenDate) {
                    //Hämta alla bokade tider för vald sjuksköterska
                    $filter = '[["practitioner_name", "=", "' . $practitioner . '"], ["appointment_date", "=", "' . $chosenDate . '"]]';
                    $field = '["name", "practitioner_name", "practitioner", "appointment_date", "appointment_time", "appointment_datetime", "duration"]';
                    try {
                        $ch3 = curl_init($baseurl . 'api/resource/Patient%20Appointment/?fields=' . urlencode($field) . '&filters=' . urlencode($filter));
                        $practitionerAppointments = curlExecuteGET($ch3, $headers, $cookiepath, $tmeout);
                        // curlError($practitionerAppointments);
                    } catch (Exception $e) {
                        echo 'Caught exception: ', $e->getMessage(), "\n";
                    }

                    foreach ($practitionerAppointments['response'] as $practitionerAppointmentsData) {
                    }

                    //För varje bokad tid, skapa en array av datum, tid och längd.
                    if (!empty($practitionerAppointmentsData)) {
                        foreach ($practitionerAppointmentsData as $practitionerAppointmentsRow) {
                            $bookedTimeSlots[] = [
                                'appointment_date' => $practitionerAppointmentsRow['appointment_date'],
                                'appointment_time' => $practitionerAppointmentsRow['appointment_time'],
                                'duration' => $practitionerAppointmentsRow['duration']
                            ];
                        }
                    }

                    $newAllTimeSlots = array_map(function ($key) {
                        return $key['date'] . ' ' . $key['from_time'];
                    }, $allTimeSlotsWithDate);

                    if (!empty($practitionerAppointmentsData)) {
                        //Sortera ut datum och tid och gör till en sträng (för array_diff)
                        $newBookedTimeSlots = array_map(function ($key) {
                            return $key['appointment_date'] . ' ' . $key['appointment_time'];
                        }, $bookedTimeSlots);

                        //Ta fram alla lediga tider
                        $availableTimeSlots = array_diff($newAllTimeSlots, $newBookedTimeSlots);

                        //Bryter upp sträng till array igen.
                        $availableTimeSlotsArray = array_map(function ($string) {
                            list($date, $time) = explode(' ', $string);
                            return ['date' => $date, 'time' => $time];
                        }, $availableTimeSlots);
                    } else {
                        //Hantering för de datum som inte har någon bokad tid.
                        $availableTimeSlotsArray = array_map(function ($key) {
                            return [
                                "date" => $key["date"],
                                "time" => $key["from_time"]
                            ];
                        }, $allTimeSlotsWithDate);
                    }

                    $currentDate = (new DateTime('now', new DateTimeZone('Europe/Stockholm')))->format('Y-m-d');
                    $currentTime = (new DateTime('now', new DateTimeZone('Europe/Stockholm')))->format('H:i:s');

                    //Hämta bara de arrayer med det valda datumet
                    $filteredAvailableSlots = array_filter($availableTimeSlotsArray, function ($key) use ($currentDate, $currentTime, $chosenDate) {
                        if ($chosenDate > $currentDate) {
                            return $key['date'] == $chosenDate;
                        } elseif ($chosenDate == $currentDate) {
                            $key['time'] = date('H:i:s', strtotime($key['time']));
                            $currentTime = date('H:i:s', strtotime($currentTime));
                            return $key['date'] == $chosenDate && $key['time'] >= $currentTime;
                        }
                        return false;
                    });

                    // Skapar formulär för att välja tid att boka
                    echo "<div>";
                    echo "<form action='' method='POST' onsubmit='return confirmBooking();'>";
                    echo "<select name='choosenTime'>";
                    echo '<option value="" disabled selected>Välj en tid</option>';
                    if (!empty($filteredAvailableSlots)) {
                        foreach ($filteredAvailableSlots as $availableSlot) {
                            echo '<option value="' . $availableSlot['time'] . "," . $availableSlot['date'] . '">' . $availableSlot['time'] . '</option>';
                        }
                    } else {
                        echo '<option disabled>Hittade inga lediga tider denna dag</option>';
                    }
                    echo "</select>";
                    echo "<input type='submit' value='Boka'/>";
                    echo "</form>";
                    echo "</div>";
                }
            }
        }


        if (isset($_POST['choosenTime'])) {
            $bookingValue = $_POST['choosenTime'];
            $booking = explode(',', $bookingValue);
            $bookingTime = $booking[0];
            $bookingDate = $booking[1];


            // använd vald app type
            $chosenAppointmentType = $_GET['appointmentType'] ?? 'Återbesök (G5)';

            $patient = $firstName . " " . $lastName . " (G5)";
            $company = "Mölndals Vårdcentral (G5)";

            $postData = '{"appointment_type":"' . $chosenAppointmentType . '", "company":"' . $company . '", "practitioner":"' . $practitionerID . '", "appointment_date":"' . $bookingDate . '", "patient":"' . $patient . '", "appointment_time":"' . $bookingTime . '", "add_video_conferencing":"' . $_SESSION['videoconf'] . '"}';

            try {
                $ch4 = curl_init($baseurl . 'api/resource/Patient%20Appointment');
            } catch (Exception $e) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
            }
            $sendAppointment = executePOSTData($ch4, $headers, $cookiepath, $tmeout, $postData);
        }

        if (isset($sendAppointment)) {
            if ($sendAppointment['success'] == true) {

                // Kontrollera om 'response' och 'data' finns
                if (isset($sendAppointment['response']['data']) && is_array($sendAppointment['response']['data'])) {
                    $sendAppointmentData = $sendAppointment['response']['data']; // Hämta data-arrayen
                    $appointmentID = $sendAppointmentData['name'] ?? null; // Hämta 'name'

                    // if ($appointmentID) {
                    //     echo "Din bokning har genomförts!<br>";
                    //     echo "Appointment ID: $appointmentID<br>";
                    // } else {
                    //     echo "Boknings-ID saknas i data.<br>";
                    // }
                } else {
                    echo "Response-data saknas eller är inte en array.";
                }

                // Om det finns servermeddelanden
                // if (isset($sendAppointment['response']['_server_messages'])) {
                //     $serverMessages = json_decode($sendAppointment['response']['_server_messages'], true);
                //     if (is_array($serverMessages)) {
                //         echo "<p class='error'>Meddelanden från servern:</p>";
                //         foreach ($serverMessages as $message) {
                //             echo "<p class='error'>$message</p>"; // Visa varje servermeddelande
                //         }
                //     }
                // }

                try {
                    if (isset($_SESSION['curatorSymptoms'])) {
                        $symptoms = $_SESSION['curatorSymptoms'];
                    }
                } catch (Exception $e) {
                    echo 'Error fetching form data: ',  $e->getMessage(), "\n";
                }

                try {
                    $stmt = $pdo->prepare("INSERT INTO curatorSymptoms (created, patientPnr, appointmentID, depressed, anxiety, curatorDescription) VALUES (NOW(), :PATIENTPNR, :APPOINTMENTID, :DEPRESSED, :ANXIETY, :CURATORDESC)");
                    $stmt->bindParam(':PATIENTPNR', $_SESSION['personnummer']);
                    $stmt->bindParam(':APPOINTMENTID', $appointmentID);
                    $stmt->bindParam(':DEPRESSED', $symptoms['depressed']);
                    $stmt->bindParam(':ANXIETY', $symptoms['anxiety']);
                    $stmt->bindParam(':CURATORDESC', $symptoms['curatorDescription']);
                    $stmt->execute();
                } catch (PDOException $e) {
                    echo "Error inserting to database: " . $e->getMessage();
                }
                unset($_SESSION['videoconf']);

                $_SESSION['bookingDetails'] = [
                    'appointment' => $appointmentID,
                    'practitioner' => $selectedPractitioner[0],
                    'time' => $bookingTime,
                    'date' => $bookingDate,
                    'appointmentType' => $chosenAppointmentType,
                    'company' => $company,
                    'anxiety' => $symptoms['anxiety'],
                    'description' => $symptoms['curatorDescription']
                ];

                // skicka till overview.php
                echo "<script>setTimeout(function(){ location.href='overview.php' });</script>";
            } elseif ($sendAppointment['success'] == false) {
                echo "<p class='error'>Din bokning har inte genomförts, var god kontakta kundservice</p>";
            }
        }
        ?>
    </section>
    <?php
    renderFooter();
    ?>
    <script src="javascript.js"></script>
</body>

</html>