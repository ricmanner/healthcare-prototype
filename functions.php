<?php
function dateFormatShort($value)
{
    $date = new DateTime($value);
    echo $date->format('d M Y');
}

function dateFormatLong($value)
{
    $date = new DateTime($value);
    echo $date->format('d F Y');
}

function dosage($dosage)
{
    if (preg_match('/^[01]-[01]-[01](-[01])?$/', $dosage)) {

        $output = '';

        $parts = explode('-', $dosage);
        $times = ['morgon', 'dag', 'kväll', 'läggdags'];
        $activetimes = [];

        foreach ($parts as $index => $value) {
            if ($value === '1') {
                $activetimes[] = $times[$index];
            }
        }

        if (count($activetimes) > 1) {
            $output = implode(", ", array_slice($activetimes, 0, -1)) . " och " . end($activetimes);
        } else {
            $output = implode("", $activetimes);
        }
        return ucfirst($output);
    } else if ($dosage == "Once Daily") {
        return "Dagligen";
    } else if ($dosage == "Once Bedtime") {
        return "Läggdags";
    } else if (preg_match('/(day|week|month|year)$/', $dosage)) {
        return timesPer($dosage); // Returnera resultatet från period här
    } else {
        return $dosage;
    }
}


function timesPer($times)
{
    $output = "";
    $period = substr($times, 0, 2);
    if (is_numeric($period) && $period >= 10) {
        $period2 = $period . " gånger per ";
    } else {
        $period2 = $period . "gånger per ";
    }

    if (str_ends_with(($times), 'day')) {
        $output = $period2 . "dag";
    } else if (str_ends_with(($times), 'week')) {
        $output = $period2 . "vecka";
    } else if (str_ends_with(($times), 'month')) {
        $output = $period2 . "månad";
    } else if (str_ends_with(($times), 'year')) {
        $output = $period2 . "år";
    }
    return $output;
}


function period($periodEng)
{
    $output = "";

    if (str_ends_with(strtolower($periodEng), 'day')) {
        $period = substr_replace($periodEng, '', -3);
        if ($period < 2) {
            $output = $period . " dag";
        } else {
            $output = $period . " dagar";
        }
    } elseif (str_ends_with(strtolower($periodEng), 'week')) {
        $period = substr_replace($periodEng, '', -4);
        if ($period < 2) {
            $output = $period . " vecka";
        } else {
            $output = $period . " veckor";
        }
    } elseif (str_ends_with(strtolower($periodEng), 'month')) {
        $period = substr_replace($periodEng, '', -5);
        if ($period < 2) {
            $output = $period . " månad";
        } else {
            $output = $period . " månader";
        }
    } else {
        $period = substr_replace($periodEng, '', -2);
        $output = $period . " år";
    }
    return $output;
}

/* Detta är delen för header nav och footer */
function renderRegHead($headLine)
{
?>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            <?php
            if ($headLine != 'Mölndals Vårdcentral') {
                echo $headLine . " | Mölndals Vårdcentral";
            } else {
                echo $headLine;
            }
            ?>
        </title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="icon" href="MolndalsVardcentralLogo.png">
<?php
}

function renderHeaderAndNav()
{
?>
    <header>
        <div class="header-info">
            <span><i class="fas fa-phone-alt"></i> +46 70-910 48 92</span>
            <span><i class="fas fa-location-dot"></i> Mölndalsvägen 27, 421 30</span>
            <span><i class="fas fa-clock"></i> Mån-Fre 08:30 - 16:00</span>
        </div>
    </header>
    <?php
    renderNav();
}

//Nav 
function renderNav()
{
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    ?>
        <nav>
            <div class="nav-container">
                <div class="logo">
                    <a href="mainMenu.php" class="logo" style="text-decoration: none; color: inherit;">
                        <i class="fas fa-heartbeat"></i>
                        <span>Mölndals Vårdcentral</span>
                    </a>
                </div>
                <button class="menu-toggle" id='menu-toggle'><i class="fa-solid fa-bars"></i></i></button>
                <ul id="nav-menu">
                    <li><a href="mainMenu.php">Hem</a></li>
                    <li><a href="about.php">Om oss</a></li>
                    <li><a href="personel.php">Personal</a></li>
                    <li><a href="faq.php">Frågor & Svar</a></li>
                    <li><a href="contact.php">Kontakt</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'practitioner') {
                        echo "<li><a href='practitionerView.php'>Hälsodeklarationer</a></li>";
                    } ?>
                    <li><a href="logout.php">Logga ut <i class="fa-solid fa-right-from-bracket"></i></a></li>

                </ul>
            </div>
        </nav>
    <?php
    } else {
    ?>
        <nav>
            <div class="nav-container">
                <div class="logo">
                    <a href="frontPage.php" class="logo" style="text-decoration: none; color: inherit;">
                        <i class="fas fa-heartbeat"></i>
                        <span>Mölndals Vårdcentral</span>
                    </a>
                </div>
                <button class="menu-toggle" id='menu-toggle'><i class="fa-solid fa-bars"></i></button>
                <ul id="nav-menu">
                    <li><a href="frontPage.php">Hem</a></li>
                    <li><a href="about.php">Om oss</a></li>
                    <li><a href="personel.php">Personal</a></li>
                    <li><a href="faq.php">Frågor & Svar</a></li>
                    <li><a href="contact.php">Kontakt</a></li>
                </ul>
            </div>
        </nav>
    <?php
    }
}

//Footer 
function renderFooter()
{
    ?>
    <footer class="footer">
        <div class="footer-container">
            <p class="footer-text">Mölndals Vårdcentral – en tjänst från Grupp 5 AB.</p>
            <a href="mailto:support@vardcentral.se" class="footer-link">support@vardcentral.se</a>
            <a href="faq.php" class="footer-link">Vanliga frågor & svar</a>
        </div>
    </footer>
<?php
}

function curlExecuteGET($ch, $headers, $cookiepath, $tmeout)
{
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookiepath);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookiepath);
    curl_setopt($ch, CURLOPT_TIMEOUT, $tmeout);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $response = json_decode($response, true);
    $error_no = curl_errno($ch);
    $error = curl_error($ch);
    // curl_close($ch); // Deprecated in PHP 8.5

    if (!empty($error_no)) {
        return [
            'success' => false,
            'error_no' => $error_no,
            'error' => $error
        ];
    }
    return [
        'success' => true,
        'response' => $response,
    ];
}

function executePOSTData($ch, $headers, $cookiepath, $tmeout, $postField)
{

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postField);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookiepath);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookiepath);
    curl_setopt($ch, CURLOPT_TIMEOUT, $tmeout);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $response = json_decode($response, true);
    $error_no = curl_errno($ch);
    $error = curl_error($ch);
    // curl_close($ch); // Deprecated in PHP 8.5

    if (!empty($error_no)) {
        return [
            'success' => false,
            'error_no' => $error_no,
            'error' => $error
        ];
    }
    return [
        'success' => true,
        'response' => $response,
    ];
}


function curlError($response)
{
    if (!$response['success']) {
        echo "<div style='background-color:red'>";
        echo '$error_no<br>';
        var_dump($response['error_no']);
        echo "<hr>";
        echo '$error<br>';
        var_dump($response['error']);
        echo "<hr>";
        echo "</div>";
    }
    echo "<div style='background-color:lightgray; border:1px solid black'>";
    echo "Utskrift från curlError Funktion :)";
    echo "<br>";
    echo '$response<br><pre>';
    echo print_r($response['response']) . "</pre><br>";
    echo "</div>";
}

/* Detta är delen för header nav och footer */
?>