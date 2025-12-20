<?php
session_start();
require 'db.php'; //Ta bort ifall användaren inte måste vara inloggad
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">
<?php

echo "<head>";
renderRegHead('Förnya recept');
echo "</head>";
?>

<body>
    <?php
    renderHeaderAndNav();
    ?>

    <?php
    $company = "Mölndals Vårdcentral (G5)";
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

    //Felhantering - kan tas bort när applikation är färdig
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    ?>
    <section class='pr-section'>
        <h1>Förnya recept</h1>
        <div class='pr-header-p'>
            <p>På denna sida kan du se dina aktuella recept som du kan förnya.<br>Vill du förnya ett recept som utgått behöver du ta kontakt med din vårdgivare, vilket kan utföras på vår kontaktsida.</p>
        </div>

        <?php
        $patientName = $firstName . " " . $lastName . " " . "(G5)";
        $medField = '["name", "patient"]';
        $medFilter = '[["patient", "=", "' . $patientName . '"]]';

        try {
            $ch1 = curl_init($baseurl . 'api/resource/Medication%20Request/?fields=' . urlencode($medField) . '&filters=' . urlencode($medFilter));
            $medRequestResponse = curlExecuteGET($ch1, $headers, $cookiepath, $tmeout);
            // curlError($medRequestResponse);
        } catch (Exception $e) {
            echo 'Caught exception: ',  $e->getMessage(), "\n";
        }

        $patient = $firstName . " " . $lastName . " (G5)";


        //skicka data till ERP
        if (isset($_POST['renew']) && !empty($_POST['renew'])) {
            $medDataDecode = json_decode($_POST['renew'], true);
            $orderDate = (new DateTime('today', new DateTimeZone('Europe/Stockholm')))->format('Y-m-d');
            $orderTime = (new DateTime('now', new DateTimeZone('Europe/Stockholm')))->format('H:i:s');

            $postData = json_encode([
                'company' => $company,
                'medication' => $medDataDecode['medication'],
                'medication_item' => $medDataDecode['medication_item'],
                'patient' => $patient,
                'order_date' => $orderDate,
                'order_time' => $orderTime,
                'practitioner' => $medDataDecode['practitioner'],
                'dosage_form' => $medDataDecode['dosage_form'],
                'dosage' => $medDataDecode['dosage'],
                'order_group' => $medDataDecode['order_group'],
                'period' => $medDataDecode['period'],
                'number_of_repeats_allowed' => intval($medDataDecode['number_of_repeats_allowed'])
            ]);

            try {
                $ch3 = curl_init($baseurl . 'api/resource/Medication%20Request');
            } catch (Exception $e) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
            }
            $sendMedRequest = executePOSTData($ch3, $headers, $cookiepath, $tmeout, $postData);
        }

        //Resultat-hantering av post-anropet
        if (isset($sendMedRequest)) {
            if ($sendMedRequest['success'] == true) {
                // Visa framgångsmedellande
                echo "<script>
                        alert('Din förfrågan har mottagits och kommer behandlas inom kort!');
                        window.location.href = 'prescriptionRenewal.php';
                    </script>";
            } elseif ($sendMedRequest['success'] == false) {
                // Visa error
                echo "<script>
                        alert('Förnyelse av recept misslyckades!');
                        window.location.href = 'prescriptionRenewal.php';
                    </script>";
            }
        }
        foreach ($medRequestResponse['response'] as $medRequestData) {
            if (isset($medRequestData) && !empty($medRequestData)) {
                foreach ($medRequestData as $medRequestRow) {
                    $medRequestID = $medRequestRow['name'];
                    try {
                        $ch2 = curl_init($baseurl . 'api/resource/Medication%20Request/' . urlencode($medRequestID));
                        $requestIdResponse = curlExecuteGET($ch2, $headers, $cookiepath, $tmeout);
                    } catch (Exception $e) {
                        echo 'Caught exception: ',  $e->getMessage(), "\n";
                    }
                    foreach ($requestIdResponse['response'] as $medRequest) {
                        // Skapa nyckeln och spara endast den senaste posten
                        $medGroupKey = $medRequest['order_group'] . "|" . $medRequest['medication'];
                        $latestMedGroups[$medGroupKey] = $medRequest; // Skriver över äldre poster
                    }
                }
            }
        }
        if (isset($medRequestData) && !empty($medRequestData)) {

            //Rendrera tabell med data
            echo "<table>";
            echo "<tr class='pr-tr'>";
            echo "<th>Medicin</th>";
            echo "<th>Datum</th>";
            echo "<th>Boknings ID</th>";
            echo "<th>Antal</th>";
            echo "<th>Doseringsform</th>";
            echo "<th>Dosering</th>";
            echo "<th>Period</th>";
            echo "<th>Antal uttag kvar</th>";
            echo "<th>Förnya här</th>";

            foreach ($latestMedGroups as $medRequest) {
                echo "<tr>";
                echo "<td>";
                echo htmlspecialchars($medRequest['medication']);
                echo "</td>";
                echo "<td>";
                echo htmlspecialchars($medRequest['order_date']);
                echo "</td>";
                echo "<td>";
                echo htmlspecialchars($medRequest['order_group']);
                echo "</td>";
                echo "<td>";
                echo htmlspecialchars($medRequest['quantity']);
                echo "</td>";
                echo "<td>";
                echo htmlspecialchars($medRequest['dosage_form']);
                echo "</td>";
                echo "<td>";
                echo htmlspecialchars(dosage($medRequest['dosage']));
                echo "</td>";
                echo "<td>";
                echo htmlspecialchars(period($medRequest['period']));
                echo "</td>";
                echo "<td>";
                echo htmlspecialchars($medRequest['number_of_repeats_allowed']);
                echo "</td>";
                echo "<td>";
                if ($medRequest['number_of_repeats_allowed'] > 0) {
                    if (is_numeric($medRequest['number_of_repeats_allowed'])) {
                        $repeats = $medRequest['number_of_repeats_allowed'] - 1;
                    } else {
                        echo "repeats är inte numeric";
                    }
                    $medData = [
                        'medication' => $medRequest['medication'],
                        'medication_item' => $medRequest['medication_item'],
                        'practitioner' => $medRequest['practitioner'],
                        'dosage_form' => $medRequest['dosage_form'],
                        'dosage' => $medRequest['dosage'],
                        'order_group' => $medRequest['order_group'],
                        'period' => $medRequest['period'],
                        'number_of_repeats_allowed' => $repeats,
                    ];
                    $medDataJSON = (json_encode($medData));
                    echo "<form action='' method='POST'>";
                    echo "<input type='hidden' name='renew' value='" . $medDataJSON . "'>";
                    echo "<button type='submit'>Förnya recept</button>";
                    echo "</form>";
                } else {
                    echo "Inga uttag kvar.";
                }

                //lägg till något som tar bort värdet ur arrayen vid förnyelse av recept.
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='text-align: center; font-size: 18px;'><b>Inga registrerade recept</b></p>";
        }
        ?>
    </section>

    <?php
    renderFooter();
    ?>
    <script src="javascript.js"></script>
</body>

</html>