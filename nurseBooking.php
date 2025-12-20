<?php
session_start();
require 'db.php';
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">

<?php

echo "<head>";
renderRegHead('Hälsodeklaration');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<section class="registration">
  <h1>Symptomundersökning</h1>
  <p>Besvara frågorna nedan för att hjälpa oss att bedöma din situation.</p>
  <form action="nurseCalendar.php" method="POST" class="symptom-form-container">

    <div class="form-group">
      <label>Har du haft feber i över sju dygn?</label>
      <div>
        <input type="radio" id="feber-ja" name="fever" value="1" required>
        <label for="feber-ja">Ja</label>
        <input type="radio" id="feber-nej" name="fever" value="0">
        <label for="feber-nej">Nej</label>
      </div>
    </div>

    <div class="form-group">
      <label>Har du hosta?</label>
      <div>
        <input type="radio" id="hosta-ja" name="cough" value="1" required>
        <label for="hosta-ja">Ja</label>
        <input type="radio" id="hosta-nej" name="cough" value="0">
        <label for="hosta-nej">Nej</label>
      </div>
    </div>

    <div class="form-group">
      <label>Kommer det blod när du hostar?</label>
      <div>
        <input type="radio" id="blod-ja" name="blood" value="1" required>
        <label for="blod-ja">Ja</label>
        <input type="radio" id="blod-nej" name="blood" value="0">
        <label for="blod-nej">Nej</label>
      </div>
    </div>

    <div class="form-group">
      <label>Känns det tungt när du andas?</label>
      <div>
        <input type="radio" id="andas-ja" name="breath" value="1" required>
        <label for="andas-ja">Ja</label>
        <input type="radio" id="andas-nej" name="breath" value="0">
        <label for="andas-nej">Nej</label>
      </div>
    </div>

    <div class="form-group">
      <label>Har du muskelvärk och/eller huvudvärk?</label>
      <div>
        <input type="radio" id="vark-ja" name="pain" value="1" required>
        <label for="vark-ja">Ja</label>
        <input type="radio" id="vark-nej" name="pain" value="0">
        <label for="vark-nej">Nej</label>
      </div>
    </div>

    <div class="form-group">
      <label>Har du varit sjuk i mer än 7 dagar?</label>
      <div>
        <input type="radio" id="dagar-ja" name="days" value="1" required>
        <label for="dagar-ja">Ja</label>
        <input type="radio" id="dagar-nej" name="days" value="0">
        <label for="dagar-nej">Nej</label>
      </div>
    </div>

    <div class="form-group">
      <label for="beskrivning">Beskriv dina besvär med max 150 ord:</label>
      <textarea id="beskrivning" name="description" rows="5" placeholder="Skriv dina besvär här..." required></textarea>
      <p id="wordCount">Antal ord: 0/150</p>
    </div>

    <button type="submit" class="submit-button">

      Nästa
    </button>

  </form>
</section>


<!-- Footer -->
<?php
renderFooter();
?>

<script>
  const textarea = document.getElementById('beskrivning');
  const wordCount = document.getElementById('wordCount');
  const maxWords = 150;

  textarea.addEventListener('input', () => {
    // Dela texten i ord baserat på mellanslag
    let words = textarea.value.trim().split(/\s+/);

    // Uppdatera ordantal
    wordCount.textContent = `Words: ${words.length}/${maxWords}`;

    // Kontrollera om antalet ord överskrider maxgränsen
    if (words.length > maxWords) {
      // Behåll endast de första maxWords orden
      words = words.slice(0, maxWords);
      textarea.value = words.join(" ");

      // Uppdatera ordantal igen
      wordCount.textContent = `Words: ${maxWords}/${maxWords}`;
    }
  });
</script>
<script src="javascript.js"></script>
</body>

</html>