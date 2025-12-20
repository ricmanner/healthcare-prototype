<?php
session_start();
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<?php

echo "<head>";
renderRegHead('Logga in');
echo "</head>";

echo "<body>";
renderHeaderAndNav();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == false) {
    echo "<script>window.onload = function() {
        alert('Personnumret kunde inte verifieras, var snäll och försök igen');
    };
    </script>";
}
session_unset();
session_destroy();
?>
<!-- Login Section -->
<section class="login-section">
    <h1>Logga in hos Mölndals Vårdcentral!</h1>

    <form class="login-form" action="loginSimulation.php" method="POST">
        <div class="form-group">
            <label for="personalNumber">Personnummer:</label>
            <input type="text" id="personalNumber" name="pnr" placeholder="ÅÅÅÅMMDDXXXX" required>
        </div>
        <button type="submit" class="bankid-button">Logga in med BankID</button>
    </form>

    <!-- Speech Bubble -->
    <div class="speech-bubble">
        <p>Behöver du teknisk hjälp? Kontakta oss på <a href="mailto:support@vardcentral.se">support@vardcentral.se</a></p>
    </div>
</section>

<!-- Footer -->
<?php
renderFooter();
?>
<script src="javascript.js"></script>
</body>

</html>