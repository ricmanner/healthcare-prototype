<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_POST['pnr'])) {
    header("Location: frontPage.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loggas in...</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="MolndalsVardcentralLogo.png">
</head>
<!-- Header -->
<header>
    <div class="header-info">
        <span><i class="fas fa-phone-alt"></i> +46 70-910 48 92</span>
        <span><i class="fas fa-location-dot"></i> Mölndalsvägen 27, 421 30</span>
        <span><i class="fas fa-clock"></i> Mån-Fre 08:30 - 16:00</span>
    </div>
</header>

<body>
    <div id="icon-center">
        <span><i class="fa-solid fa-spinner fa-spin icon-large"></i></span>
    </div>
    <div id="text-center">
        <p>Vänligen vänta, inloggning pågår</p>
    </div>
</body>

</html>

<?php

// JSON-baserad databashantering
class JsonDB {
    private $dataDir;
    
    public function __construct($dataDir = __DIR__ . '/data') {
        $this->dataDir = $dataDir;
    }
    
    private function readJson($filename) {
        $filepath = $this->dataDir . '/' . $filename;
        if (!file_exists($filepath)) {
            return [];
        }
        $content = file_get_contents($filepath);
        return json_decode($content, true) ?? [];
    }
    
    public function query($table, $conditions = []) {
        $data = $this->readJson($table . '.json');
        
        if (empty($conditions)) {
            return $data;
        }
        
        return array_filter($data, function($item) use ($conditions) {
            foreach ($conditions as $key => $value) {
                if (!isset($item[$key]) || $item[$key] != $value) {
                    return false;
                }
            }
            return true;
        });
    }
}

$db = new JsonDB();

// hämta pnr från formuläret
$personalNumber = $_POST['pnr'];

// Kontrollera om PNR finns i patients-tabellen
$patientResult = $db->query('patients', ['pnr' => $personalNumber]);

if (count($patientResult) > 0) {
    // Pnr hittad i patients-tabellen
    $_SESSION['loggedin'] = true;
    $_SESSION['role'] = 'patient'; // Lägg till roll
    $_SESSION['personnummer'] = $personalNumber;

    foreach ($patientResult as $row) {
        $_SESSION['firstName'] = $row['firstName'];
        $_SESSION['lastName'] = $row['lastName'];
    }
    echo "<script>setTimeout(function(){ location.href='mainMenu.php' }, 1500);</script>";
} else {
    // Kontrollera om PNR finns i practitioner-tabellen
    $practitionerResult = $db->query('practitioner', ['pracPnr' => $personalNumber]);

    if (count($practitionerResult) > 0) {
        // Pnr hittad i practitioner-tabellen
        $_SESSION['loggedin'] = true;
        $_SESSION['role'] = 'practitioner'; // Lägg till roll
        $_SESSION['personnummer'] = $personalNumber;

        foreach ($practitionerResult as $row) {
            $_SESSION['firstName'] = $row['pracFirstName'];
            $_SESSION['lastName'] = $row['pracLastName'];
        }
        echo "<script>setTimeout(function(){ location.href='mainMenu.php' }, 1500);</script>";
    } else {
        // Pnr inte hittad i någon tabell
        $_SESSION['loggedin'] = false;
        echo "<script>setTimeout(function(){ location.href='loginForm.php' }, 1500);</script>";
    }
}
?>
