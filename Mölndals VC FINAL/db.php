<?php
session_start();

// Kontrollera om användarnamn och lösenord finns i sessionen
if (!isset($_SESSION['personnummer'])) {
    die("<script>setTimeout(function(){ location.href='loginForm.php' });</script>");
}

// Definiera variabler för databasen
try {
    // Skapa en PDO-anslutning och spara den i en variabel
    $pdo = new PDO('mysql:dbname=grupp5;host=localhost', 'sqllab', 'Hare#2022');
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Använda exception för felhantering
    $firstName = $_SESSION['firstName'];
    $lastName = $_SESSION['lastName'];


    $originalPnr = $_SESSION['personnummer'];
    $echoPnr = substr_replace($originalPnr, '-', 8, 0);

    $company = 'Mölndals Vårdcentral (G5)';
} catch (PDOException $e) {
    // Hantera fel vid anslutning
    die("Databasanslutning misslyckades: " . $e->getMessage());
}
?>