<?php
require 'db.php';
require 'functions.php';

if ($_SESSION['role'] !== 'practitioner') {
    header("Location: mainMenu.php");
    exit();
}

$resultsNurse = [];
$resultsCurator = [];
$personnummer = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $personnummer = $_POST['personnummer'];

    try {
        // hämta nurseSymptoms tabell
        $stmtNurse = $pdo->prepare("SELECT * FROM nurseSymptoms WHERE patientPnr = :personnummer");
        $stmtNurse->bindParam(':personnummer', $personnummer, PDO::PARAM_STR);
        $stmtNurse->execute();
        $resultsNurse = $stmtNurse->fetchAll(PDO::FETCH_ASSOC);

        // hämta curatorSymptoms tabell
        $stmtCurator = $pdo->prepare("SELECT * FROM curatorSymptoms WHERE patientPnr = :personnummer");
        $stmtCurator->bindParam(':personnummer', $personnummer, PDO::PARAM_STR);
        $stmtCurator->execute();
        $resultsCurator = $stmtCurator->fetchAll(PDO::FETCH_ASSOC);

        if (empty($resultsNurse) && empty($resultsCurator)) {
            $error_message = "Ingen data hittades för personnummer: $personnummer";
        }
    } catch (PDOException $e) {
        $error_message = "Ett fel inträffade vid hämtning av data: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="sv">
    
<?php
echo "<head>";
renderRegHead('Hälsodeklarationer');
echo "</head>";

echo "<body>";
    /* Header */
renderHeaderAndNav(); 
?>

    <!-- Page Content -->
    <main>
        <section class="practitioner-header">
            <h1>Hälsodeklarationer</h1>
            <p>Här kan du se alla aktuella hälsodeklarationer för våra patienter.</p>
        </section>

        <!-- Input Form -->
        <form method="POST" action="practitionerView.php" class="search-form">
            <label for="personnummer">Ange patientens personnummer:</label>
            <input type="text" id="personnummer" name="personnummer" placeholder="YYYYMMDDXXXX" value="<?php echo htmlspecialchars($personnummer); ?>" required>
            <button type="submit" class="button">Sök</button>
        </form>

        <!-- Error Message -->
        <?php if (!empty($error_message)): ?>
            <p class="error-message"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <!-- Nurse Symptoms tab -->
        <?php if (!empty($resultsNurse)): ?>
            <div class="table-container">
                <h2>Symptom från sjuksköterskadeklarationen</h2>
                <br>
                <table>
                    <thead>
                        <tr>
                            <?php
                            $columnNameMapNurse = [
                                // Mappa kolumn namn till de svenska namnen i applikationen
                                'created' => 'Skapad',
                                'patientPnr' => 'Patientens personnummer',
                                'appointmentID' => 'Boknings-ID',
                                'fever' => 'Har du haft feber i över sju dygn?',
                                'cough' => 'Har du hosta?',
                                'bloodCough' => 'Kommer det blod när du hostar?',
                                'heavyBreathing' => 'Känns det tungt när du andas?',
                                'musclehead' => 'Har du muskelvärk och/eller huvudvärk?',
                                'sevenDays' => 'Har du varit sjuk i mer än 7 dagar?',
                                'symptomDesc' => 'Beskriv dina besvär med max 150 ord:'
                            ];
                            foreach (array_keys($resultsNurse[0]) as $columnName) {
                                $displayName = $columnNameMapNurse[$columnName] ?? $columnName;
                                echo "<th>" . htmlspecialchars($displayName) . "</th>";
                            }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultsNurse as $row): ?>
                            <tr>
                                <?php foreach ($row as $cell): ?>
                                    <td>
                                        <?php
                                        if ($cell === 1 || $cell === '1') {
                                            echo 'Ja';
                                        } elseif ($cell === 0 || $cell === '0') {
                                            echo 'Nej';
                                        } else {
                                            echo htmlspecialchars($cell);
                                        }
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <!-- Curator Symptoms tab -->
        <?php if (!empty($resultsCurator)): ?>
            <div class="table-container">
                <h2>Symptom från kuratordeklarationen</h2>
                <br>
                <table>
                    <thead>
                        <tr>
                            <?php
                            $columnNameMapCurator = [
                                // Mappa kolumn namn till de svenska namnen i applikationen (kurator)
                                'created' => 'Skapad',
                                'patientPnr' => 'Patientens personnummer',
                                'appointmentID' => 'Boknings-ID',
                                'depressed' => 'Känner du dig nedstämd?',
                                'anxiety' => 'Känner du av ångest och oro?',
                                'curatorDescription' => 'Beskriv dina besvär med max 150 ord:'
                            ];
                            foreach (array_keys($resultsCurator[0]) as $columnName) {
                                $displayName = $columnNameMapCurator[$columnName] ?? $columnName;
                                echo "<th>" . htmlspecialchars($displayName) . "</th>";
                            }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultsCurator as $row): ?>
                            <tr>
                                <?php foreach ($row as $cell): ?>
                                    <td>
                                        <?php
                                        if ($cell === 1 || $cell === '1') {
                                            echo 'Ja';
                                        } elseif ($cell === 0 || $cell === '0') {
                                            echo 'Nej';
                                        } else {
                                            echo htmlspecialchars($cell);
                                        }
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
<?php 
renderFooter(); 
?>
</body>
</html>
