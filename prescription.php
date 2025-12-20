<?php
session_start();
require 'db.php';
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<?php

echo "<head>";
renderRegHead('Recept');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>
<section class="faq">
    <h1>Recept</h1>
    <div>
        <p style='margin-bottom: 20px'>Här kan du se dina aktiva recept.<br>Om du vill förnya ett recept, gå till förnyelsesidan för att skicka in en förfrågan.</p>
    </div>
    <?php
    $patientName = $firstName . " " . $lastName . " " . "(G5)";

    $config = include('config.php');
    $api_key = $config['api_key'];
    $api_secret = $config['api_secret'];

    $headers = [
        'Content-Type: application/json',
        'Authorization: token ' . $api_key . ':' . $api_secret
    ];

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    $cookiepath = "/tmp/cookies.txt";
    $tmeout = 3600; // (3600=1hr) 

    // här sätter ni er domän
    $baseurl = 'http://193.93.250.83:8080/';




    //---------Encounter API------------
    // $fields = json_encode(["name", "title", "patient_name", "encounter_date", "practitioner_name"]);
    // $filters = json_encode([["patient", "=", "Lars Bergström (G5)"]]);
    $fields = '["name", "title", "encounter_date", "appointment"]';
    $filters = [["patient", "=", $patientName]];
    $filters2 = json_encode($filters);

    try {
        $ch1 = curl_init($baseurl . 'api/resource/Patient%20Encounter/?fields=' . urlencode($fields) . '&filters=' . urlencode($filters2));
    } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
    }
    $encounterResponse = curlExecuteGET($ch1, $headers, $cookiepath, $tmeout);
    foreach ($encounterResponse['response'] as $encounterData) {
        if (isset($encounterData) && (!empty($encounterData))) {
            echo "<div class='overview-button'>";
            echo "<button onclick=\"window.location.href='prescriptionRenewal.php'\">Förnya recept</button>";
            echo "</div>";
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

                if (isset($fullEncounterRow['drug_prescription']) && !empty($fullEncounterRow['drug_prescription'])) {
                    foreach ($fullEncounterRow['drug_prescription'] as $drugPrescription) {        ?>

                        <div class='accordion'>
                            <div class='accordion-item'>
                                <button class='accordion-button'>
                                    <?php
                                    echo "<span>" . dateFormatShort($drugPrescription['creation']) . " " . $drugPrescription['medication'] . "</span>";
                                    ?>
                                    <i class='fas fa-chevron-down'></i>
                                </button>
                                <div class='accordion-content'>
                                    <div class="accordion-headdiv">

                                        <div class='headdiv-head'>
                                            <span class='headspan-type'>
                                                Receptbelagt läkemedel
                                            </span>
                                            <span class='headspan-date'>
                                                <?php
                                                dateFormatLong($fullEncounterRow['creation']);
                                                ?>
                                            </span>
                                        </div>

                                        <div class='headdiv-head'>
                                            <div class='headdiv-h4'>
                                                <h4>Antecknad av</h4>
                                            </div>
                                            <div class='headdiv-cont'>
                                                <?php
                                                echo $fullEncounterRow['practitioner_name'];
                                                ?>
                                            </div>
                                            <div class='headdiv-cont'>
                                                <?php
                                                echo $fullEncounterRow['company'];
                                                ?>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                    if (isset($fullEncounterRow['drug_prescription']) && !empty($fullEncounterRow['drug_prescription'])) {
                                    ?>
                                        <div class='accordion-infodiv'>
                                            <?php
                                            // foreach ($fullEncounterRow['drug_prescription'] as $drugPrescription) {
                                            ?>
                                            <div class='infodiv-section'>
                                                <?php echo "<span class='infodiv-head'>Beredningsform (t ex tabletter): </span>";
                                                echo "<div class='infodiv-cont'><span class='details-span'>" . $drugPrescription['dosage_form'] . "</span></div>"; ?>
                                            </div>

                                            <div class='infodiv-section'>
                                                <?php echo "<span class='infodiv-head'>Styrka(t ex 100mg/ml): </span>";
                                                echo "<div class='infodiv-cont'><span class='details-span'>" . $drugPrescription['strength'] . " " . $drugPrescription['strength_uom'] . "</span></div>"; ?>
                                            </div>

                                            <div class='infodiv-section'>
                                                <?php echo "<span class='infodiv-head'>Dosering: </span>";
                                                echo "<div class='infodiv-cont'><span class='details-span'>" . dosage($drugPrescription['dosage']) . "</span></div>"; ?>
                                            </div>

                                            <div class='infodiv-section'>
                                                <?php echo "<span class='infodiv-head'>Period:</span>";
                                                echo "<div class='infodiv-cont'><span class='details-span'>" . period($drugPrescription['period']) . "</span></div>"; ?>
                                            </div>

                                            <div class='infodiv-section'>
                                                <?php echo "<span class='infodiv-head'>Nationella läkemedelskod:</span>";
                                                echo "<div class='infodiv-cont'><span class='details-span'>" . $drugPrescription['drug_code'] . "</span></div>"; ?>
                                            </div>
                                            <?php
                                            echo "<div class='infodiv-section'>";
                                            echo "<span class='infodiv-head'>Förnybar:</span>";
                                            if ($drugPrescription['number_of_repeats_allowed'] > 0) {
                                                echo "<div class='infodiv-cont'><span class='details-span'>Upp till " . $drugPrescription['number_of_repeats_allowed'] . " gånger</span></div>";
                                            } else {
                                                echo "<div class='infodiv-cont'><span class='details-span'>Nej</span></div>";
                                            }
                                            echo "</div>";
                                            ?>
                                        </div>
                                    <?php

                                    }
                                    ?>
                                </div>
                            </div> <!-- accordion diven-->
        <?php

                    }
                }
            }
        } else {
            echo "<p style='font-size: 18px; color: black;'><b>Inga registrerade recept</b></p>";
        }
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