<!DOCTYPE html>
<html lang="sv">

<?php
require 'functions.php';

echo "<head>";
renderRegHead('Registrering');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>
<div id="registrationStatus">
    Du är nu registrerad!<br>
</div>
<!-- Registration Section -->
<section class="registration">
    <h1>Registrera dig hos Mölndals Vårdcentral!</h1>
    <p>Skapa ett konto för att få tillgång till vårdportalen.</p>

    <form class="registration-form" action="register.php" method="POST">
        <div class="form-group">
            <label for="firstName">Förnamn:</label>
            <input type="text" id="firstName" name="firstName" placeholder="Förnamn" required />
        </div>

        <div class="form-group">
            <label for="lastName">Efternamn:</label>
            <input type="text" id="lastName" name="lastName" placeholder="Efternamn" required />
        </div>

        <div class="form-group">
            <label for="personalNumber">Personnummer (12 siffror):</label>
            <input type="text" id="personalNumber" name="personalNumber" pattern="\d{12}" placeholder="ÅÅÅÅMMDDXXXX" required />
        </div>

        <div class="form-group">
            <label for="sex">Kön:</label>
            <select id="sex" name="sex" required>
                <option value="" disabled selected>Välj kön</option>
                <option value="Male">Man</option>
                <option value="Female">Kvinna</option>
            </select>
        </div>

        <div class="form-group">
            <label for="phoneNumber">Telefonnummer:</label>
            <input type="text" id="phoneNumber" name="phone" pattern="\d{10}" placeholder="07XXXXXXXX" required />
        </div>

        <div class="form-group">
            <label for="address">Gatuadress:</label>
            <input type="text" id="address" name="address" placeholder="Gatuadress" required />
        </div>

        <div class="form-group">
            <label for="postalCode">Postnummer:</label>
            <input type="text" id="postalCode" name="postalCode" pattern="\d{5}" placeholder="Postnummer" required />
        </div>

        <div class="form-group">
            <label for="city">Stad:</label>
            <input type="text" id="city" name="city" placeholder="Stad" required />
        </div>

        <div class="checkbox-group">
            <label for="terms">
                Jag godkänner <a href="terms.php" target="_blank" class="terms-link">villkoren</a>:
            </label>
            <input type="checkbox" id="terms" required />
        </div>


        <button type="submit" class="submit-button">Skapa konto</button>
    </form>
</section>

<!-- Footer -->
<?php
renderFooter();
?>
</body>

</html>

<?php
//API-nyckel
$config = include('config.php');
$api_key = $config['api_key'];
$api_secret = $config['api_secret'];

// Visar felmeddelanden - Tas bort när webbsidan är klar
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$baseurl = 'http://193.93.250.83:8080/';
?>

<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=grupp5', 'sqllab', 'Hare#2022');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //Felhantering
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$registrationSQL = null;
$registrationAPI = null;

//Hämta data från formulär + felhantering
if (isset($_POST['firstName']) && isset($_POST['lastName']) && isset($_POST['personalNumber']) && isset($_POST['phone']) && isset($_POST['address']) && isset($_POST['postalCode']) && isset($_POST['city']) && isset($_POST['sex'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $ssn = $_POST['personalNumber'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $postalCode = $_POST['postalCode'];
    $city = $_POST['city'];
    $gender = $_POST['sex'];
}

// Kolla om ssn redan existerar
$stmt = $pdo->prepare('SELECT * FROM patients WHERE pnr = :PNR');
$stmt->bindParam(':PNR', $ssn);
$stmt->execute();
$result = $stmt->fetchAll();
$stmt->closeCursor();
if (count($result) > 0) {
    echo "Det finns redan en patient registrerad med detta personnummer.";
} else {
    //Insättning i DB
    try {
        if (isset($firstName) && isset($lastName) && isset($ssn) && isset($phone) && isset($address) && isset($postalCode) && isset($city) && isset($gender)) {
            $stmt = $pdo->prepare("INSERT INTO patients (firstName, lastName, pnr, phone, address, postalCode, city, sex) VALUES (:FIRSTNAME, :LASTNAME, :SSN, :PHONE, :STREETNAME, :POSTALCODE, :CITY, :GENDER)");
            $stmt->bindParam(':FIRSTNAME', $firstName);
            $stmt->bindParam(':LASTNAME', $lastName);
            $stmt->bindParam(':SSN', $ssn);
            $stmt->bindParam(':PHONE', $phone);
            $stmt->bindParam(':STREETNAME', $address);
            $stmt->bindParam(':POSTALCODE', $postalCode);
            $stmt->bindParam(':CITY', $city);
            $stmt->bindParam(':GENDER', $gender);

            if ($stmt->execute()) {
                $registrationSQL = true;
            } else {
                $registrationSQL = false;
            }
            // Insättning i ERP via API om insättning mot DB genomförts

            $cookiepath = "/tmp/cookies.txt";
            $tmeout = 3600; // (3600=1hr) 
            $headers = [
                'Content-Type: application/json',
                'Authorization: token ' . $api_key . ':' . $api_secret
            ];

            $yyyymmdd = substr($ssn, 0, 8);
            $year = substr($yyyymmdd, 0, 4);
            $month = substr($yyyymmdd, 4, 2);
            $day = substr($yyyymmdd, 6, 2);
            $dob = $year . '-' . $month . '-' . $day;

            $data = json_encode([
                'first_name' => $firstName,
                'last_name' => $lastName . ' (G5)',
                'sex' => $gender,
                'phone' => $phone,
                'dob' => $dob,
                'uid' => $ssn,
                // '_user_tags' => ',Grupp5'
            ]);
           
            try {
                $ch = curl_init($baseurl . 'api/resource/Patient');
            } catch (Exception $e) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
            }
            $createPatient = executePOSTData($ch, $headers, $cookiepath, $tmeout, $data);
            curlError($createPatient);
            if ($createPatient['success'] == true) {
                $registrationAPI = true;
            } else {
                $registrationAPI = false;
            }
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
<script>
    var registrationSQL = <?php echo $registrationSQL !== null ? json_encode($registrationSQL) : 'null'; ?>;
    var registrationAPI = <?php echo $registrationAPI !== null ? json_encode($registrationAPI) : 'null'; ?>;

    // Kontroll för att avgöra vad som ska visas
    if (registrationSQL === true && registrationAPI === true) {
        document.getElementById('registrationStatus').style.display = 'block';
        document.getElementById('registrationStatus').innerHTML = 'Registrering lyckades! <br><a href="loginForm.php" style="color: white;">Logga in</a>';


    } else if (registrationSQL === false || registrationAPI === false) {
        document.getElementById('registrationStatus').style.display = 'block';
        document.getElementById('registrationStatus').innerHTML = 'Registrering misslyckades.';
        document.getElementById('registrationStatus').style.backgroundColor = 'red';
    }
</script>