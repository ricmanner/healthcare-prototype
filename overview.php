<?php
session_start();
require 'db.php';
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<?php

echo "<head>";
renderRegHead('Bokningsbekräftelse');
echo "</head>";

echo "<body>";
renderHeaderAndNav(); //Tar fram header och nav fält
$today = date("Y-m-d");
$tomorrow = date("Y-m-d", strtotime("+1 day"));
$bookingDetails = $_SESSION['bookingDetails'];
$showTime = substr($bookingDetails['time'], 0, -3);
$currentTime = (new DateTime('now', new DateTimeZone('Europe/Stockholm')))->format('H:i:s');
?>
<section class='overview'>


    <div class='overview-header'>
        <i class='fa-solid fa-circle-check'></i><br>
        <?php
        echo "<p>Bokningsbekräftelse<br>"
            . htmlspecialchars($bookingDetails['appointmentType'])
            . " <br><span style='display: block; margin: 10px 0;'></span>Boknings ID: "
            . htmlspecialchars($bookingDetails['appointment'])
            . "</p>";
        ?>
    </div>


    <div class='overview-info'>
        <div>
            <?php
            echo "<p><i class='fa-regular fa-calendar'></i> ";
            if ($bookingDetails['date'] == $tomorrow) {
                echo "Imorgon";
            } elseif ($bookingDetails['date'] == $today) {
                echo "Idag";
            } else {
                echo dateFormatLong($bookingDetails['date']);
            }
            echo "</p>"; ?>
        </div>
        <div>
            <?php
            echo "<p><i class='fa-regular fa-clock'></i> " . $showTime;
            if ($bookingDetails['appointmentType'] == "Vaccination (G5)" || $bookingDetails['appointmentType'] == "Återbesök (G5)") {
                echo ", 10 min";
            } else {
                echo ", 20 min";
            }
            echo "</p>";
            ?>
        </div>

        <div>
            <?php
            if (isset($bookingDetails['vaccination']) && !empty($bookingDetails['vaccination'])) {
                echo "<p><i class='fa-solid fa-shield-virus'></i> " . $bookingDetails['vaccination'] . "</p>";
            }
            ?>
        </div>

        <div>
            <?php
            echo "<p><i class='fa-regular fa-user'></i> " . htmlspecialchars($firstName) . " " . htmlspecialchars($lastName) . "</p>";
            ?>
        </div>
        <div>
            <?php
            echo "<p><i class='fa-solid fa-user-nurse'></i> " . htmlspecialchars($bookingDetails['practitioner']) . "</p>";
            ?>
        </div>
        <div>
            <?php
            echo "<p><i class='fa-regular fa-hospital'></i> " . htmlspecialchars($bookingDetails['company']) . "</p>";
            ?>
        </div>
        <?php
        if (isset($bookingDetails['description']) && !empty($bookingDetails['description'])) {
            echo "<div>";
            echo "<p><i class='fa-regular fa-message'></i> " . $bookingDetails['description'] . "</p>";
            echo "</div>";
        }
        ?>
        <div>
            <?php if (isset($symptoms['anxiety']) && !empty($symptoms['anxiety'])) {
                if ($symptoms['anxiety'] === true) {
                    echo "<p><i class='fa-solid fa-comment-sms'></i> Ingen stress, ditt bekräftelse-sms skickas till din mobil via sms där du kan läsa igenom allt igen</p>";
                } else {
                    echo "<p><i class='fa-solid fa-comment-sms'></i> Bekräftelse-sms skickad</p>";
                }
            } else {
                echo "<p><i class='fa-solid fa-comment-sms'></i> Bekräftelse-sms skickad</p>";
            }
            ?>
        </div>
    </div>


    <div class='overview-button'>
        <button onclick="window.location.href='mainMenu.php';">Till huvudmenyn</button>
        <button onclick="window.location.href='manageBookings.php';">Hantera bokningen</button>
    </div>
</section>

<?php
renderFooter(); //Tar fram footer
?>

<script src="javascript.js"></script> <!-- lägg till all javascript i denna fil -->
</body>

</html>