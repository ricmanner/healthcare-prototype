<?php
session_start();
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">
    
<?php

echo "<head>";
renderRegHead('Kontakt');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<!-- Contact Section -->
<section class="contact">
    <h1>Kontakta Oss</h1>
    <p>Vi finns här för att hjälpa dig med dina frågor och funderingar</p>

    <div class="contact-details">
        <div class="detail">
            <i class="fas fa-clock"></i>
            <h2>Öppettider</h2>
            <p>Mån-Fre: 08:30 - 16:00</p>
            <p>Lunch: 12:00 - 13:00</p>
            <p>Administrativ tid: 10:00 - 11:00</p>
        </div>
        <div class="detail">
            <i class="fas fa-phone-alt"></i>
            <h2>Telefon</h2>
            <p>+46 70-910 48 92</p>
        </div>
        <div class="detail">
            <i class="fas fa-envelope"></i>
            <h2>E-post</h2>
            <p>support@vardcentral.se</p>
        </div>
        <div class="detail">
            <i class="fas fa-map-marker-alt"></i>
            <h2>Adress</h2>
            <p>Mölndalsvägen 27, 421 30</p>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="contact-form-container">
        <h2>Skicka ett meddelande</h2>
        <p>Vi svarar så fort vi kan</p>
        <form class="contact-form" action="" method="POST">
            <div class="form-group">
                <label for="name">Namn:</label>
                <input type="text" id="name" name="name" placeholder="Ditt namn" required>
            </div>
            <div class="form-group">
                <label for="email">E-post:</label>
                <input type="email" id="email" name="email" placeholder="Din e-post" required>
            </div>
            <div class="form-group">
                <label for="message">Meddelande:</label>
                <textarea id="message" name="message" placeholder="Skriv ditt meddelande här..." rows="5" required></textarea>
            </div>
            <button type="submit" class="submit-button">Skicka Meddelande</button>
        </form>
    </div>
</section>

<?php
renderFooter();
?>
<script src="javascript.js"></script>
</body>

</html>