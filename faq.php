<?php
session_start();
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<?php

echo "<head>";
renderRegHead('Vanliga frågor');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<!-- FAQ Section -->
<section class="faq">
    <h1>Vanliga Frågor</h1>
    <p>Här hittar du svaren på de vanligaste frågorna om vår vårdportal och hur du använder den.</p>

    <div class="accordion">
        <div class="accordion-item">
            <button class="accordion-button">
                <span>Hur registrerar jag ett konto?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="accordion-content">
                <p>Klicka på "Registrera dig" på startsidan och fyll i dina uppgifter i formuläret.<br>Glöm inte att läsa och godkänna villkoren.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-button">
                <span>Hur loggar jag in?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="accordion-content">
                <p>Klicka på "Logga in" på startsidan och ange ditt personnummer.<br>Du behöver BankID för att logga in.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-button">
                <span>Hur kan jag boka en tid?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="accordion-content">
                <p>Logga in på ditt konto och klicka på "Tidsbokning".<br>Välj därefter typ av bokning, och en tid som passar dig.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-button">
                <span>Kan jag få rådgivning utan att boka en tid?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="accordion-content">
                <p>Ja, vi har en telefonrådgivningstjänst där du kan få medicinska råd från våra sjuksköterskor.<br>
                    Tjänsten är tillgänglig under våra öppettider.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-button">
                <span>Vilka tjänster erbjuder ni?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="accordion-content">
                <p>Vi erbjuder ett brett utbud av tjänster, inklusive allmänmedicin, specialistvård, vaccinationer, hälsokontroller och rådgivning.
                    Se en fullständig lista på vår <a href='about.php'>tjänstesida</a>.</p>
            </div>
        </div>


        <div class="accordion-item">
            <button class="accordion-button">
                <span>Vad behöver jag ta med mig till mitt besök?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="accordion-content">
                <p>Ta med giltig legitimation, eventuella försäkringsuppgifter, och en lista på mediciner du tar.
                    <br>Om du har fått remisser eller tidigare journaler kan de också vara till hjälp.
                </p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-button">
                <span>Hur kontaktar jag support?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="accordion-content">
                <p>Du kan kontakta oss via formuläret på kontaktsidan eller genom att skicka ett mejl till <a href="mailto:support@vardcentral.se">support@vardcentral.se</a>.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-button">
                <span>Vad gör jag om jag behöver akut vård?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="accordion-content">
                <p><b>Vid akuta medicinska tillstånd, ring 112.</b><br>Om du behöver snabb hjälp men inte är i livshotande tillstånd,
                    kan du kontakta oss för att se om vi har möjlighet att hjälpa dig.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<?php
renderFooter();
?>
<script src="javascript.js"></script>
</body>

</html>