<?php
session_start();
require 'db.php';
require 'functions.php';
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <?php renderRegHead('Hantera bokningar'); ?>
    <script>
        function filterAppointments(filter) {
            const appointments = document.querySelectorAll('.appointment');
            appointments.forEach(appointment => {
                const status = appointment.dataset.status;

                if (
                    filter === 'all' ||
                    (filter === 'Scheduled' && (status === 'Scheduled' || status === 'Open')) ||
                    (filter === 'Cancelled' && (status === 'Cancelled' || status === 'Closed'))
                ) {
                    appointment.style.display = 'block';
                } else {
                    appointment.style.display = 'none';
                }
            });
        }

        function confirmReschedule() {
            return confirm('Är du säker på att du vill omboka denna tid? Du kommer att dirigeras vidare till bokningssidan där du kan boka en ny tid. Befintlig tid kommer att avbokas.');
        }

        function confirmCancel() {
            return confirm('Är du säker på att du vill avboka denna tid? Faller tiden inom 24 timmar från bokningen kommer du att debiteras.');
        }
    </script>
</head>

<?php renderHeaderAndNav(); ?>

<section class="faq">
    <div class="appointments-header">
        <h1>Hantera dina bokningar</h1>
        <p>Här kan du se alla bokningar och hantera ombokningar och avbokningar.</p>
    </div>

    <div class="filter-buttons">
        <button onclick="filterAppointments('all')">Alla</button>
        <button onclick="filterAppointments('Scheduled')">Aktiva tider</button>
        <button onclick="filterAppointments('Cancelled')">Avslutade tider</button>
    </div>

    <?php
    $baseurl = 'http://193.93.250.83:8080/';
    $cookiepath = '/tmp/cookies.txt';
    $patientName = $firstName . " " . $lastName . " " . "(G5)";
    $fields = '["name", "appointment_date", "practitioner", "status"]';
    $filters = json_encode([["patient", "=", $patientName]]);
    $apiUrl = $baseurl . 'api/resource/Patient%20Appointment?fields=' . urlencode($fields) . '&filters=' . urlencode($filters);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookiepath);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    // curl_close($ch); // Deprecated in PHP 8.5

    if ($http_code != 200) {
        echo "<p>Fel vid hämtning av bokningar. HTTP-kod: $http_code</p>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
        exit;
    }

    $responseData = json_decode($response, true);

    if (!isset($responseData['data']) || empty($responseData['data'])) {
        echo "<h2>Inga bokningar hittades för patienten: $patientName</h2>";
    } else {
        
        

        // loopar alla bokningar
        foreach ($responseData['data'] as &$appointment) {
            $appointmentDetailsUrl = $baseurl . 'api/resource/Patient%20Appointment/' . rawurlencode($appointment['name']);
            $chDetails = curl_init($appointmentDetailsUrl);
            curl_setopt($chDetails, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($chDetails, CURLOPT_COOKIEFILE, $cookiepath);
            $detailsResponse = curl_exec($chDetails);
            // curl_close($chDetails); // Deprecated in PHP 8.5

            $detailsData = json_decode($detailsResponse, true);
            $practitioner_name = $detailsData['data']['practitioner_name'] ?? $appointment['practitioner'];
            $appointment_type = $detailsData['data']['appointment_type'] ?? 'N/A';
            $appointment_time = $detailsData['data']['appointment_time'] ?? 'N/A';
            $duration = $detailsData['data']['duration'] ?? 0;
            $status = $detailsData['data']['status'] ?? 'N/A';

            // håll i arrayen
            $appointment['practitioner_name'] = $practitioner_name;
            $appointment['appointment_type'] = $appointment_type;
            $appointment['status'] = $status;

            if ($appointment_time === 'N/A') {
                // 
                $appointment['appointment_time'] = '23:59';
            } else {
                // Konvertera till H:i
                $appointment['appointment_time'] = (new DateTime($appointment_time))->format('H:i');
            }
        }
        unset($appointment); 

        
        usort($responseData['data'], function ($a, $b) {
            $dateA = strtotime($a['appointment_date']);
            $dateB = strtotime($b['appointment_date']);

            if ($dateA === $dateB) {
                
                return strtotime($a['appointment_time']) - strtotime($b['appointment_time']);
            }
            return $dateA - $dateB;
        });

        
        foreach ($responseData['data'] as $appointment) {
            $practitioner_name = $appointment['practitioner_name'];
            $appointment_type = $appointment['appointment_type'];
            $status = $appointment['status'];
            $time_slot = $appointment['appointment_time'];

            echo "<div class='appointment' data-status='$status'>";
            echo "<h3>" . htmlspecialchars($appointment['appointment_date']) . " - " . htmlspecialchars($practitioner_name) . "</h3>";
            echo "<p>Tid: " . htmlspecialchars($time_slot) . "</p>";
            echo "<p>Typ av bokning: " . htmlspecialchars($appointment_type) . "</p>";
            echo "<p>Boknings ID: " . htmlspecialchars($appointment['name']) . "</p>";
            echo "<p>Status: ";
            if ($status == 'Open') {
                echo "Öppen";
            } else if ($status == 'Closed') {
                echo "Stängd";
            } else if ($status == 'Scheduled') {
                echo "Bokad";
            } else {
                echo "Avbokad";
            }
            echo "</p>";
            if ($status === 'Scheduled' || $status === 'Open') {
                echo "<div class='appointment-buttons'>";
                echo "<form method='post'>";
                echo "<input type='hidden' name='appointmentId' value='" . htmlspecialchars($appointment['name']) . "'>";
                echo "<button type='submit' name='action' value='cancel' class='cancel-button' onclick='return confirmCancel();'>Avboka</button>";
                echo "<button type='submit' name='action' value='reschedule' class='reschedule-button' onclick='return confirmReschedule();'>Omboka</button>";
                echo "</form>";
                echo "</div>";
            }
            echo "</div>";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $appointmentId = $_POST['appointmentId'] ?? null;
        $action = $_POST['action'] ?? null;

        if (!$appointmentId || !$action) {
            die('Fel: Boknings-ID eller åtgärd saknas.');
        }


        if ($action === 'cancel') {
            $result = deleteAppointment($baseurl, $cookiepath, $appointmentId);
            if ($result === null) {

                // TAR BORT HÄLSODEK SJUKSKÖTERSKA:

                $stmt = $pdo->prepare("DELETE FROM nurseSymptoms WHERE appointmentID = :appointmentID");
                $stmt->execute([':appointmentID' => $appointmentId]);

                $stmt = $pdo->prepare("DELETE FROM curatorSymptoms WHERE appointmentID = :appointmentID");
                $stmt->execute([':appointmentID' => $appointmentId]);


                echo "<script>alert('Bokningen har tagits bort.'); window.location.href = 'manageBookings.php';</script>";
            } else {
                echo "<script>alert('Ett fel uppstod: $result'); window.location.href = 'manageBookings.php';</script>";
            }
        } elseif ($action === 'reschedule') {
            $result = deleteAppointment($baseurl, $cookiepath, $appointmentId);
            if ($result === null) {

                // TAR BORT HÄLSODEK CURATOR:

                $stmt = $pdo->prepare("DELETE FROM nurseSymptoms WHERE appointmentID = :appointmentID");
                $stmt->execute([':appointmentID' => $appointmentId]);

                $stmt = $pdo->prepare("DELETE FROM curatorSymptoms WHERE appointmentID = :appointmentID");
                $stmt->execute([':appointmentID' => $appointmentId]);

                echo "<script>window.location.href = 'BookingPage.php';</script>";
            } else {
                echo "<script>alert('Ett fel uppstod: $result');</script>";
            }
        }
    }

    function deleteAppointment($baseurl, $cookiepath, $appointmentId)
    {
        $loginUrl = $baseurl . 'api/method/login';
        $loginPayload = [
            'usr' => 'b23ricma@student.his.se',
            'pwd' => 'Grupp5ERP'
        ];

        $ch = curl_init($loginUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($loginPayload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookiepath);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookiepath);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            return 'Inloggning misslyckades: ' . curl_error($ch);
        }
        // curl_close($ch); // Deprecated in PHP 8.5

        $loginResponse = json_decode($response, true);
        if (!isset($loginResponse['message']) || strtolower($loginResponse['message']) !== 'logged in') {
            return 'Inloggning misslyckades.';
        }

        $deleteUrl = $baseurl . "api/resource/Patient%20Appointment/" . rawurlencode($appointmentId);
        $ch = curl_init($deleteUrl);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookiepath);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            return 'Fel vid borttagning: ' . curl_error($ch);
        }

        // curl_close($ch); // Deprecated in PHP 8.5

        $deleteResponse = json_decode($response, true);
        return isset($deleteResponse['data']) && strtolower($deleteResponse['data']) === 'ok' ? null : 'Avbokning misslyckades.';
    }
    ?>
</section>

<!-- Footer -->
<?php renderFooter(); ?>
</body>

</html>
