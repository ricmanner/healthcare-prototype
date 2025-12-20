<?php
session_start();
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<?php

echo "<head>";
renderRegHead('Personal');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<!-- Personal Section -->
<section class="personal">
    <h1>Anställda på Mölndals Vårdcentral</h1>
    <p>Här hittar du våra erfarna och dedikerade medarbetare som är redo att ta hand om dina hälsobehov.</p>

    <!-- Verksamhetschef och Controller -->
    <div class="department">
        <h2>Verksamhetschef och Business Controller</h2>
        <ul>
            <li><strong>Anna Carlsson</strong> - Verksamhetschef</li>
            <li><strong>Petter Petersson</strong> - Controller</li>
        </ul>
    </div>

    <!-- Läkare -->
    <div class="department">
        <h2>Läkare</h2>
        <ul>
            <li><strong>Ingrid-Marie Svensson</strong> - Specialist i allmänmedicin</li>
            <li><strong>Janne Petersson</strong> - Specialist i internmedicin</li>
            <li><strong>Julia Isaias</strong> - Specialist i allmänmedicin och medicinskt ledningsansvarig läkare</li>
            <li><strong>Karl Svensson</strong> - Leg. läkare</li>
            <li><strong>Philip Ka</strong> - Leg. läkare</li>
        </ul>
    </div>

    <!-- Sjuksköterskor -->
    <div class="department">
        <h2>Sjuksköterskor</h2>
        <ul>
            <li><strong>Beata Brax</strong> - Distriktssköterska och chefssjuksköterska</li>
            <li><strong>Linda Mark</strong> - Distriktssköterska</li>
            <li><strong>Amadeus Borges</strong> - Sjuksköterska och Mottagningssköterska</li>
            <li><strong>Marcus Bengtsson</strong> - Sjuksköterska och Mottagningssköterska</li>
        </ul>
    </div>

    <!-- Administrativ personal -->
    <div class="department">
        <h2>Administrativ personal</h2>
        <ul>
            <li><strong>Karin Petersson</strong> - Medicinsk sekreterare</li>
            <li><strong>Karl Olsson</strong> - Medicinsk sekreterare</li>
            <li><strong>Jening Fehram</strong> - Medicinsk sekreterare</li>
        </ul>
    </div>

    <!-- Psykosocial mottagning -->
    <div class="department">
        <h2>Psykosocial mottagning</h2>
        <ul>
            <li><strong>Mona Grealt</strong> - Kurator</li>
            <li><strong>Agust Persson</strong> - Kurator</li>
        </ul>
    </div>

    <!-- Fysioterapi och Dietist -->
    <div class="department">
        <h2>Fysioterapi och Dietist</h2>
        <ul>
            <li><strong>Christian Eliasson</strong> - Fysioterapeut</li>
            <li><strong>Roberto Absaruda</strong> - Dietist</li>
        </ul>
    </div>
</section>

<!-- Footer -->
<?php
renderFooter();
?>
<script src="javascript.js"></script>
</body>

</html>