<?php
session_start();
require 'functions.php';
require 'db.php';
?>
<!DOCTYPE html>
<html lang="sv">
    
<?php

echo "<head>";
renderRegHead('Välkommen');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<!-- Welcome Section -->
<section class="welcome-section">
    <?php
    echo "<h1>Välkommen, <span id='patient-name'> " . htmlspecialchars($firstName) . " " . htmlspecialchars($lastName) . "</span>!</h1>";
    ?>
    <p>Vad har du för ärende idag?</p>
    <!-- Action Buttons -->
    <div class="action-buttons">
        <button class="button action-button" onclick="window.location.href='BookingPage.php';">
            <i class="fas fa-calendar-check"></i>
            Tidsbokning
        </button>

        <button class="button action-button" onclick="window.location.href='patientRecord.php';">
            <i class="fas fa-file-medical-alt"></i>
            Läs din journal
        </button>
        <button class="button action-button" onclick="window.location.href='prescription.php';">
            <i class="fas fa-prescription-bottle-alt"></i>
            Se dina recept
        </button>
        <button class="button action-button" onclick="window.location.href='prescriptionRenewal.php';">
            <i class="fas fa-sync-alt"></i>
            Förnya recept
        </button>
    </div>
</section>

<!-- Footer -->
<?php
renderFooter();
?>
<script src="javascript.js"></script>
</body>

</html>