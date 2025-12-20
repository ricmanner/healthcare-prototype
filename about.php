<?php
session_start();
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">
    
<?php

echo "<head>";
renderRegHead('Om oss');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<!-- About Section -->
<section class="about">
    <h1>Din hälsa är vår prioritet!</h1>
    <p>Vi erbjuder ett brett utbud av vårdtjänster för att säkerställa ditt välmående och hjälpa dig med dina hälsobehov.</p>

    <div class="services">
        <div class="service">
            <i class="fas fa-user-md"></i>
            <h2>Distriktsläkare</h2>
            <p>Erfarna läkare för hälsoundersökningar, diagnoser och behandlingar för hela familjen.</p>
        </div>

        <div class="service">
            <i class="fas fa-baby"></i>
            <h2>Barnhälsovård/BVC</h2>
            <p>Barnhälsovård och rådgivning för föräldrar och barn för att stödja en hälsosam uppväxt.</p>
        </div>

        <div class="service">
            <i class="fas fa-user-nurse"></i>
            <h2>Distriktssköterska</h2>
            <p>Professionell vård av distriktssköterskor för rådgivning, provtagning och vaccinering.</p>
        </div>

        <div class="service">
            <i class="fas fa-syringe"></i>
            <h2>Diabetesvård</h2>
            <p>Specialiserad vård och stöd för diabetiker för att hantera och kontrollera blodsockret.</p>
        </div>

        <div class="service">
            <i class="fas fa-lungs"></i>
            <h2>Astma/KOL</h2>
            <p>Diagnos och behandling för astma och KOL för att förbättra andning och livskvalitet.</p>
        </div>

        <div class="service">
            <i class="fas fa-heart"></i>
            <h2>Hypertoni</h2>
            <p>Kontroll och behandling för högt blodtryck för att minska risken för hjärt- och kärlsjukdomar.</p>
        </div>

        <div class="service">
            <i class="fas fa-hands-helping"></i>
            <h2>Hälsoundersökningar för asylsökande</h2>
            <p>Hälsoundersökningar och stöd för asylsökande för att säkerställa deras hälsa och välbefinnande.</p>
        </div>

        <div class="service">
            <i class="fas fa-brain"></i>
            <h2>KBT</h2>
            <p>Kognitiv beteendeterapi för mental hälsa och stöd i att hantera stress och ångest.</p>
        </div>

        <div class="service">
            <i class="fas fa-shoe-prints"></i>
            <h2>Medicinsk fotvård</h2>
            <p>Specialistbehandling för fötter och naglar för att förebygga och behandla fotproblem.</p>
        </div>

        <div class="service">
            <i class="fas fa-vials"></i>
            <h2>Laboratorium</h2>
            <p>Provtagning och analyser för att hjälpa till att identifiera och förebygga sjukdomar.</p>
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