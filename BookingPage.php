<?php
session_start();
require 'db.php';
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">
    
<?php

echo "<head>";
renderRegHead('Bokningssida');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>
<!-- Welcome Section -->
<section class="welcome-section">
    <h1>Vad gäller din bokning?</h1>
    <p>Välj ett alternativ nedan</p>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <button class="button action-button" onclick="window.location.href='nurseBooking.php';">
            <i class="fas fa-user-nurse"></i>
            Sjuksköterska
        </button>
        <button class="button action-button" onclick="window.location.href='curatorBooking.php';">
            <i class="fas fa-user"></i>
            Kurator
        </button>
        <button class="button action-button" onclick="window.location.href='vaccineBooking.php';">
            <i class="fas fa-syringe"></i>
            Vaccination
        </button>
        <button class="button action-button" onclick="window.location.href='manageBookings.php';">
            <i class="fas fa-user-clock"></i>
            Hantera dina bokningar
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