<?php
session_start();
require 'db.php';
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<?php

echo "<head>";
renderRegHead('Journal');
echo "<head>";

echo "<body>";
$config = include('config.php');
$api_key = $config['api_key'];
$api_secret = $config['api_secret'];
$headers = [
    'Content-Type: application/json',
    'Authorization: token ' . $api_key . ':' . $api_secret
];
$cookiepath = "/tmp/cookies.txt";
$tmeout = 3600; // (3600=1hr) 
$baseurl = 'http://193.93.250.83:8080/';

//Felhantering - Kan tas bort efter komplett projekt.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


//URL För encounter-data
//Hämtar alla encounters (med angivna fields) för inloggad patient
$patientName = $firstName . " " . $lastName . " " . "(G5)";
$fields = '["name", "title", "encounter_date", "appointment"]';
$filters = [["patient", "=", $patientName]];
$filters2 = json_encode($filters);
try {
    $ch1 = curl_init($baseurl . 'api/resource/Patient%20Encounter/?fields=' . urlencode($fields) . '&filters=' . urlencode($filters2));
} catch (Exception $e) {
    echo 'Caught exception: ',  $e->getMessage(), "\n";
}
$encounterResponse = curlExecuteGET($ch1, $headers, $cookiepath, $tmeout);


//URL För LabTest-data
//Hämtar ID för alla LabTest för inloggad patient
try {
    $ch4 = curl_init($baseurl . 'api/resource/Lab%20Test/?filters=' . urlencode($filters2));
} catch (Exception $e) {
    echo 'Caught exception: ',  $e->getMessage(), "\n";
}
$labtestResponse = curlExecuteGET($ch4, $headers, $cookiepath, $tmeout);
?>

<!-- Header -->
<?php
renderHeaderAndNav();
?>

<section class="faq">
    <h1>Journal</h1>
    <p>Här kan du läsa din journal och se dina provsvar</p>

    <!-- Knappar för anteckningar/provsvar -->
    <div class='prescription-buttons'>
        <form method="GET" action="">
            <input type="radio" name="selection" value="notes" id="active" class="presc-input" checked onchange="this.form.submit()"
                <?php if (isset($_GET['selection']) && $_GET['selection'] == 'notes') echo 'checked'; ?>>
            <label class='prescription-button' for="active">
                Anteckningar
            </label>

            <input type="radio" name="selection" value="testresults" id="inactive" class="presc-input" onchange="this.form.submit()"
                <?php if (isset($_GET['selection']) && $_GET['selection'] == 'testresults') echo 'checked'; ?>>
            <label class='prescription-button' for="inactive">
                Provsvar
            </label>
        </form>
    </div>

    <!-- Provsvar -->
    <?php
    if (isset($_GET['selection']) && $_GET['selection'] == "testresults") {

        echo "<div class='accordion'>";
        //Hämtar all nödvändig data
        foreach ($labtestResponse['response'] as $labtestData) {
            if (empty($labtestData)) {
                echo "<p style='color: black'><b>Inga laboratorieprov utförda</b></p>";
            }
            foreach ($labtestData as $labtestRow) {

                try {
                    $ch5 = curl_init($baseurl . 'api/resource/Lab%20Test/' . urlencode($labtestRow['name']));
                    $fullLabtestResponse = curlExecuteGET($ch5, $headers, $cookiepath, $tmeout);
                    foreach ($fullLabtestResponse['response'] as $fullLabtestRow) {
                    }
                } catch (Exception $e) {
                    echo 'Caught exception: ',  $e->getMessage(), "\n";
                }

                // Skriver ut data

                //Ta fram designation
                if (isset($fullLabtestRow['practitioner']) && !empty($fullLabtestRow['practitioner'])) {
                    $practitionerID = $fullLabtestRow['practitioner'];
                    $fields = '["designation"]';

                    try {
                        $ch6 = curl_init($baseurl . 'api/resource/Healthcare%20Practitioner/' . urlencode($practitionerID));
                        $fullHealthcarePractitioner = curlExecuteGET($ch6, $headers, $cookiepath, $tmeout);
                    } catch (Exception $e) {
                        echo 'Caught exception: ',  $e->getMessage(), "\n";
                    }
                    foreach ($fullHealthcarePractitioner['response'] as $data) {
                    }
                    $practitionerDesignation = $data['designation'];
                }
                //Ta fram designation

                echo "<div class='accordion-item'>";
                echo "<button class='accordion-button'>";
                echo "<span>";
                $labDate = dateFormatShort($fullLabtestRow['creation']);
                echo $labDate;
                echo "</span>";
                echo "<span>";
                echo $fullLabtestRow['lab_test_name'];
                echo "</span>";
                echo "<i class='fas fa-chevron-down'></i>";
                echo "</button>";

                echo "<div class='accordion-content'>";
                echo "<div class='accordion-headdiv'>";
                echo "<div class='headdiv-head'>";
                echo "<span class='headspan-type'>";
                echo $fullLabtestRow['lab_test_group'];
                echo "</span>";
                echo "<span class='headspan-date'>";
                echo dateFormatShort($fullLabtestRow['creation']);
                // echo $creationDate;
                echo "</span>";
                echo "</div>";
                echo "<div class='headdiv-head'>";
                echo "<div class='headdiv-h4'>";
                echo "<h4>Antecknad av</h4>";
                echo "</div>";

                echo "<div class='headdiv-cont'>";
                if (isset($fullLabtestRow['practitioner_name']) && !empty($fullLabtestRow['practitioner_name'])) {
                    echo $fullLabtestRow['practitioner_name'] . " - " . $practitionerDesignation;
                }
                echo "</div>";
                echo "<div class='headdiv-cont'>";
                if (isset($fullLabtestRow['company']) && !empty($fullLabtestRow['company'])) {

                    echo $fullLabtestRow['company'];
                }
                echo "</div>";
                echo "</div>";
                echo "</div>";
                echo "<div class='accordion-infodiv'>";




                echo "<div class='infodiv-section'>";

                echo "<span class='infodiv-head'>";
                echo "Patient";
                echo "</span>";
                echo "<div class='infodiv-cont'>";
                echo "<span class='patient-span'>";
                echo $firstName . " " . $lastName;
                echo "</span>";
                echo "<span class='patient-span'>";
                echo $echoPnr;
                echo "</span>";
                echo "</div>";
                echo "</div>";
                if (isset($fullLabtestRow['normal_test_items']) && !empty($fullLabtestRow['normal_test_items'])) {
                    echo "<div class='infodiv-section'>";
                    echo "<span class='infodiv-head'>";
                    echo "Prov";
                    echo "</span>";
                    echo "<div class='infodiv-cont'>";
                    foreach ($fullLabtestRow['normal_test_items'] as $tests) {
                        echo "<div class='druginfo'>";
                        if (!empty($tests['lab_test_name'])) {
                            echo "<span class='details-span'>";
                            echo $tests['lab_test_name'];
                            echo "</span>";
                        }
                        if (!empty($tests['result_value'])) {
                            echo "<span class='details-span'>";
                            echo "Resultatvärde: " . $tests['result_value'] . " " . $tests['lab_test_uom'];
                            echo "</span>";
                        }
                        if (!empty($tests['normal_range'])) {
                            echo "<span class='details-span'>";
                            echo "Referensvärde: " . $tests['normal_range'];
                            echo "</span>";
                        }
                        echo "</div>";
                    }
                    echo "</div>";
                    echo "</div>";
                }
                if (!empty($fullLabtestRow['lab_test_comment'])) {
                    echo "<div class='infodiv-section'>";
                    echo "<span class='infodiv-head'>";
                    echo "Kommentar";
                    echo "</span>";
                    echo "<div class='infodiv-cont'>";
                    echo "<span class='details-span'>";
                    echo $fullLabtestRow['lab_test_comment'];
                    echo "</span>";
                    echo "</div>";
                    echo "</div>";
                }
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
        }
        echo "</div>";
    } else {

        // Anteckningar
        echo "<div class='accordion'>";


        //Hämta all nödvädnig data
        foreach ($encounterResponse['response'] as $encounterData) {
            if (isset($encounterData) && (!empty($encounterData))) {
                foreach ($encounterData as $encounterRow) {
                    try {
                        $ch2 = curl_init($baseurl . 'api/resource/Patient%20Appointment/' . urlencode($encounterRow['appointment']));
                        $appointmentResponse = curlExecuteGET($ch2, $headers, $cookiepath, $tmeout);
                        foreach ($appointmentResponse['response'] as $appointmentRow) {
                        }
                        $ch3 = curl_init($baseurl . 'api/resource/Patient%20Encounter/' . urlencode($encounterRow['name']));
                        $fullEncounterResponse = curlExecuteGET($ch3, $headers, $cookiepath, $tmeout);
                        foreach ($fullEncounterResponse['response'] as $fullEncounterRow) {
                        }
                    } catch (Exception $e) {
                        echo 'Caught exception: ',  $e->getMessage(), "\n";
                    }

                    //Skriv ut data
                    echo "<div class='accordion-item'>";
                    echo "<button class='accordion-button'>";
                    echo "<span>";
                    echo dateFormatShort($fullEncounterRow['encounter_date']);
                    // echo $fullEncounterRow['encounter_date'];
                    echo "</span>";
                    echo "<span>";
                    echo $appointmentRow['appointment_type'];
                    echo "</span>";
                    echo "<i class='fas fa-chevron-down'></i>";
                    echo "</button>";
                    echo "<div class='accordion-content'>";
                    echo "<div class='accordion-headdiv'>";

                    echo "<div class='headdiv-head'>";
                    echo "<span class='headspan-type'>";
                    echo $appointmentRow['appointment_type'];
                    echo "</span>";
                    echo "<span class='headspan-date'>";
                    echo dateFormatLong($fullEncounterRow['creation']);
                    echo "</span>";
                    echo "</div>";

                    echo "<div class='headdiv-head'>";
                    echo "<div class='headdiv-h4'>";
                    echo "<h4>Antecknad av</h4>";
                    echo "</div>";
                    echo "<div class='headdiv-cont'>";
                    echo $fullEncounterRow['practitioner_name'];
                    echo "</div>";
                    echo "<div class='headdiv-cont'>";
                    echo $fullEncounterRow['company'];
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";

                    echo "<div class='accordion-infodiv'>";
                    echo "<div class='infodiv-section'>";
                    echo "<span class='infodiv-head'>";
                    echo "Patient";
                    echo "</span>";
                    echo "<div class='infodiv-cont'>";
                    echo "<span class='patient-span'>";
                    echo $firstName . " " . $lastName;
                    echo "</span>";
                    echo "<span class='patient-span'>";
                    echo $echoPnr;
                    echo "</span>";
                    echo "</div>";
                    echo "</div>";

                    if (isset($fullEncounterRow['symptoms']) && !empty($fullEncounterRow['symptoms'])) {
                        echo "<div class='infodiv-section'>";
                        echo "<span class='infodiv-head'>";
                        echo "Symptom";
                        echo "</span>";
                        echo "<div class='infodiv-cont'>";
                        if (!empty($appointmentRow['notes'])) {
                            echo "<span class='details-span'>";
                            echo $appointmentRow['notes'];
                            echo "</span>";
                        }
                        foreach ($fullEncounterRow['symptoms'] as $symptoms) {
                            if (!empty($symptoms['complaint'])) {
                                echo "<span class='details-span'>";
                                echo $symptoms['complaint'];
                                echo "</span>";
                            }
                        }
                        echo "</div>";
                        echo "</div>";
                    }
                    if (isset($fullEncounterRow['diagnosis']) && !empty($fullEncounterRow['diagnosis'])) {
                        echo "<div class='infodiv-section'>";
                        echo "<span class='infodiv-head'>";
                        echo "Diagnos";
                        echo "</span>";
                        echo "<div class='infodiv-cont'>";
                        foreach ($fullEncounterRow['diagnosis'] as $diagnosis) {
                            if (!empty($diagnosis['diagnosis'])) {
                                echo "<span class='details-span'>";
                                echo $diagnosis['diagnosis'];
                                echo "</span>";
                            }
                        }
                        echo "</div>";
                        echo "</div>";
                    }
                    if (isset($fullEncounterRow['encounter_comment']) && !empty($fullEncounterRow['encounter_comment'])) {
                        echo "<div class='infodiv-section'>";
                        echo "<span class='infodiv-head'>";
                        echo "Behandling";
                        echo "</span>";
                        echo "<div class='infodiv-cont'>";
                        echo "<span class='details-span'>";
                        echo $fullEncounterRow['encounter_comment'] . "<br>";
                        echo "</span>";
                        echo "</div>";
                        echo "</div>";
                    }
                    if (isset($fullEncounterRow['drug_prescription']) && !empty($fullEncounterRow['drug_prescription'])) {
                        echo "<div class='infodiv-section'>";
                        echo "<span class='infodiv-head'>";
                        echo "Medicinering";
                        echo "</span>";
                        echo "<div class='infodiv-cont'>";
                        foreach ($fullEncounterRow['drug_prescription'] as $drugPrescription) {
                            echo "<div class='druginfo'>";
                            if (!empty($drugPrescription['medication'])) {
                                echo "<span class='details-span'>";
                                echo "Medicinering: " . $drugPrescription['medication'];
                                echo "</span>";
                            }
                            if (!empty($drugPrescription['dosage'])) {
                                echo "<span class='details-span'>";
                                echo "Dosering: " . dosage($drugPrescription['dosage']);
                                echo "</span>";
                            }
                            if (!empty($drugPrescription['period'])) {
                                echo "<span class='details-span'>";
                                echo "Period: " . period($drugPrescription['period']);
                                echo "</span>";
                            }
                            echo "</div>";
                        }
                        echo "</div>";
                        echo "</div>";
                    }
                    if (isset($fullEncounterRow['therapies']) && !empty($fullEncounterRow['therapies'])) {
                        echo "<div class='infodiv-section'>";
                        echo "<span class='infodiv-head'>";
                        echo "Terapi";
                        echo "</span>";
                        echo "<div class='infodiv-cont'>";
                        foreach ($fullEncounterRow['therapies'] as $therapies) {
                            if (!empty($therapies['therapy_type'])) {
                                echo "<span class='details-span'>";
                                echo "Terapi-Typ: " . $therapies['therapy_type'];
                                echo "</span>";
                            }
                            if (!empty($therapies['no_of_sessions'])) {
                                echo "<span class='details-span'>";
                                echo "Antal sessioner: " . $therapies['no_of_sessions'];
                                echo "</span>";
                            }
                            if (isset($therapies['sessions_completed'])) {
                                echo "<span class='details-span'>";
                                echo "Genomförda sessioner: " . $therapies['sessions_completed'];
                                echo "</span>";
                            }
                        }
                        echo "</div>";
                        echo "</div>";
                    }
                    if (isset($fullEncounterRow['custom_vaccin']) && !empty($fullEncounterRow['custom_vaccin'])) {
                        echo "<div class='infodiv-section'>";
                        echo "<span class='infodiv-head'>";
                        echo "Vaccin";
                        echo "</span>";
                        echo "<div class='infodiv-cont'>";
                        foreach ($fullEncounterRow['custom_vaccin'] as $vaccine) {
                            echo "<div class='druginfo'>";
                            if (!empty($vaccine['medication']) && !empty($vaccine['strength']) && !empty($vaccine['strength_uom'])) {
                                echo "<span class='details-span'>";
                                echo "Vaccin: " . $vaccine['medication'] . " " . $vaccine['strength'] . " " . $vaccine['strength_uom'];
                                echo "</span>";
                            }
                            if (!empty($vaccine['dosage'])) {
                                echo "<span class='details-span'>";
                                echo "Dosering: " . dosage($vaccine['dosage']);
                                echo "</span>";
                            }
                            echo "</div>";
                        }
                        echo "</div>";
                        echo "</div>";
                    }

                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color: black'><b>Inga registrerade patientjournaler</b></p>";
            }
        }
        echo "</div>";
    }
    ?>
</section>

<!-- Footer -->
<?php
renderFooter();
?>

<script src="javascript.js"></script>
</body>

</html>