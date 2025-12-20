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
    
    private function writeJson($filename, $data) {
        $filepath = $this->dataDir . '/' . $filename;
        file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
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
    
    public function insert($table, $data) {
        $existing = $this->readJson($table . '.json');
        
        // Auto-increment ID if not provided
        if (!isset($data['id'])) {
            $maxId = 0;
            foreach ($existing as $item) {
                if (isset($item['id']) && $item['id'] > $maxId) {
                    $maxId = $item['id'];
                }
            }
            $data['id'] = $maxId + 1;
        }
        
        $existing[] = $data;
        $this->writeJson($table . '.json', $existing);
        return $data['id'];
    }
}

$db = new JsonDB();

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
$result = $db->query('patients', ['pnr' => $ssn]);

if (count($result) > 0) {
    echo "Det finns redan en patient registrerad med detta personnummer.";
} else {
    //Insättning i DB
    try {
        if (isset($firstName) && isset($lastName) && isset($ssn) && isset($phone) && isset($address) && isset($postalCode) && isset($city) && isset($gender)) {
            $patientData = [
                'pnr' => $ssn,
                'firstName' => $firstName,
                'lastName' => $lastName,
                'email' => strtolower($firstName) . '.' . strtolower($lastName) . '@email.se',
                'phone' => $phone,
                'address' => $address . ', ' . $postalCode . ' ' . $city,
                'sex' => $gender,
                'registeredDate' => date('Y-m-d')
            ];
            
            $result = $db->insert('patients', $patientData);
            
            if ($result) {
                $registrationSQL = true;
                // Skip API registration for demo purposes
                $registrationAPI = true;
            } else {
                $registrationSQL = false;
            }
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        $registrationSQL = false;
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