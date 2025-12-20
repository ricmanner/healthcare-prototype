<?php
session_start();
require 'db.php';
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<head>
    <?php renderRegHead('Boka vaccinering'); ?>
    <script>
        function confirmBooking() {
            return confirm('Är du säker på att du vill boka den här tiden?');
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
        echo "<p style='font-size: 14px; color: #856404;'><strong>Obs:</strong> Detta är en demo-version för portfolio. I produktionsmiljön skulle denna sida hämta tillgängliga vacciner och bokningsbara tider från det externa journalsystemet via REST API.</p>";
        echo "<p style='margin-top: 20px;'><a href='mainMenu.php' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Tillbaka till huvudmeny</a></p>";
        echo "</div>";
        echo "</body></html>";
        exit();
    }
    
    // Original ERP code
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

    //Hämtar alla vaccin
    $patientName = $firstName . " " . $lastName . " " . "(G5)";
    $filters = [["medication_class", "=", "Vaccin (G5)"]];
    $filters2 = json_encode($filters);
    try {
        $ch1 = curl_init($baseurl . 'api/resource/Medication/?filters=' . urlencode($filters2));
        $vaccineResponse = curlExecuteGET($ch1, $headers, $cookiepath, $tmeout);
    } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
    }

    //hämta practitioner
    $fields = '["name", "practitioner_name"]';
    $filters = '[["hospital", "=", "Vårdcentral G5"]]'; // Filtrera på sjukhus
    try {
        $ch2 = curl_init($baseurl . 'api/resource/Healthcare%20Practitioner/?fields=' . urlencode($fields) . '&filters=' . urlencode($filters));
        $practitionerResponse = curlExecuteGET($ch2, $headers, $cookiepath, $tmeout);
        // curlError($practitionerResponse);
    } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
    }
    $appointmentType = "Vaccination (G5)";
    ?>
    <section class="practitioners">
        <h1>Vaccination</h1>
        <p>Välj vaccin, sjuksköterska och en ledig tid</p>

        <!-- DROPDOWN FÖR VAL AV VACCIN -->
        <form method="GET" action="" id="vaccineForm">
            <label for="vaccineForm">Välj vaccin:</label>
            <select name="vaccine" id="vaccine" onchange="this.form.submit()">
                <?php
                if (isset($_GET['vaccine'])) {
                    $selectedVaccine = $_GET['vaccine'];
                    echo "<option value='' disabled selected>" . htmlspecialchars($selectedVaccine) . "</option>";
                } else {
                    echo "<option value='' disabled selected>Välj ett vaccin</option>";
                }
                foreach ($vaccineResponse['response'] as $successArray) {
                    foreach ($successArray as $response) {
                        if ($response['name'] != $selectedVaccine) {
                            echo "<option value='" . htmlspecialchars($response['name']) . "'>" . htmlspecialchars($response['name']) . "</option>";
                        }
                    }
                }
                ?>
            </select>
        </form>

        <?php
        // Visa nurse dropdown BARA om vaccine är vald.
        if (isset($_GET['vaccine']) && !empty($_GET['vaccine'])) {
        ?>
            <form action="" method="GET">
                <input type="hidden" name="vaccine" value="<?php echo htmlspecialchars($_GET['vaccine'], ENT_QUOTES, 'UTF-8'); ?>" />

                <label for="practitioner">Välj en sjuksköterska:</label>
                <select id="practitioner" name="practitioner" onchange="this.form.submit()">
                    <?php if (isset($_GET['practitioner'])) {
                        $selectedPractitioner = explode(",", $_GET['practitioner']);
                        echo "<option value='' disabled selected>" . htmlspecialchars($selectedPractitioner[0]) . "</option>";
                    } else {
                        echo "<option value='' disabled selected>Välj en sjuksköterska</option>";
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
                        echo "<option disabled>Inga sjuksköterskor hittades.</option>";
                    }
                    ?>
                </select>
            </form>
        <?php
        }

        //När sjuksköterska är vald hämta alla tider från dennes schema (practitioner schedule)
        if (!empty($_GET['vaccine']) && isset($_GET['practitioner']) && !empty($_GET['practitioner'])) {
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
                        // Helg
                        echo "<td class='grey'>$dayNum</td>";
                    } else {
                        // Veckodag
                        echo "<td class='$highlightClass'><a href='?appointmentType="
                            . urlencode($appointmentType)
                            . "&practitioner=" . urlencode($practitionerInfo)
                            . "&vaccine=" . urlencode($_GET['vaccine'])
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

                    // Skapar formulär för att välja tid att oka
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
            $patient = $firstName . " " . $lastName . " (G5)";
            $company = "Mölndals Vårdcentral (G5)";
            $appointmentType = "Vaccination (G5)";


            $postData = '{"appointment_type":"' . $appointmentType . '", "company":"' . $company . '", "practitioner":"' . $practitionerID . '", "appointment_date":"' . $bookingDate . '", "patient":"' . $patient . '", "appointment_time":"' . $bookingTime . '", "notes":"' . $_GET['vaccine'] . '"}';

            try {
                $ch4 = curl_init($baseurl . 'api/resource/Patient%20Appointment');
            } catch (Exception $e) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
            }
            $sendAppointment = executePOSTData($ch4, $headers, $cookiepath, $tmeout, $postData);
        }

        if (isset($sendAppointment)) {
            if ($sendAppointment['success'] == true) {

                if (isset($sendAppointment['response']['data']) && is_array($sendAppointment['response']['data'])) {
                    $sendAppointmentData = $sendAppointment['response']['data']; // Hämta data-arrayen
                    $appointmentID = $sendAppointmentData['name'] ?? null; // Hämta 'name'
                }

                $_SESSION['bookingDetails'] = [
                    'appointment' => $appointmentID,
                    'practitioner' => $selectedPractitioner[0],
                    'time' => $bookingTime,
                    'date' => $bookingDate,
                    'appointmentType' => $appointmentType,
                    'vaccination' => $_GET['vaccine'],
                    'company' => $company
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
    renderFooter(); //Tar fram footer
    ?>
    <script src=" javascript.js"></script>
</body>

</html>