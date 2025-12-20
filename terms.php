<?php
session_start();
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<?php

echo "<head>";
renderRegHead('Villkor');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<!-- Terms Section -->
<section class="about">
    <h1>Villkor</h1>
    <p>
        Välkommen till vår vårdportal. Genom att använda denna webbplats samtycker du till följande villkor och regler.
    </p>

    <h2>Användarvillkor</h2>
    <br>
    <p>
        Användningen av denna webbplats är endast tillåten för lagliga ändamål. Du får inte använda webbplatsen för att bryta mot lokala, nationella eller internationella lagar.
    </p>

    <h2>Personuppgifter</h2>
    <br>
    <p>
        Genom att registrera dig och använda vår tjänst godkänner du att vi hanterar dina personuppgifter enligt vår integritetspolicy.
        Du har rätt att begära åtkomst till, rättelse av eller radering av dina personuppgifter enligt gällande dataskyddslagstiftning.
    </p>

    <h2>Ändringar av villkor</h2>
    <br>
    <p>
        Vi förbehåller oss rätten att ändra dessa villkor när som helst. Ändringar kommer att meddelas via denna sida, samt via mejl om du är registrerad.
    </p>

    <h2>Kontakta Oss</h2>
    <br>
    <p>
        Om du har några frågor eller funderingar, vänligen kontakta oss på <a href="mailto:support@vardcentral.se">support@vardcentral.se</a>.
    </p>
</section>

<!-- Footer -->
<?php
renderFooter();
?>
<script src="javascript.js"></script>
</body>

</html>