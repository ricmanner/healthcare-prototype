<?php
session_start();
require 'db.php';
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="sv">
  
<?php

echo "<head>";
renderRegHead('Kurator symptom');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<section class="registration">
  <h1>Symptom för Kuratorkontakt</h1>
  <p>Besvara frågorna nedan för att hjälpa oss att bedöma din situation.</p>
  <form action="curatorCalendar.php" method="POST" class="symptom-form-container">

    <div class="form-group">
      <label>Känner du dig nedstämd?</label>
      <div>
        <input type="radio" id="nedstamd-ja" name="depressed" value="1" required>
        <label for="nedstamd-ja">Ja</label>
        <input type="radio" id="nedstamd-nej" name="depressed" value="0">
        <label for="nedstamd-nej">Nej</label>
      </div>
    </div>

    <div class="form-group">
      <label>Känner du av ångest och oro?</label>
      <div>
        <input type="radio" id="angest-ja" name="anxiety" value="1" required>
        <label for="angest-ja">Ja</label>
        <input type="radio" id="angest-nej" name="anxiety" value="0">
        <label for="angest-nej">Nej</label>
      </div>
    </div>

    <div class="form-group">
      <label for="beskrivning">Beskriv dina besvär med max 150 ord:</label>
      <textarea id="beskrivning" name="curatorDescription" rows="5" placeholder="Skriv dina besvär här..." required></textarea>
      <p id="wordCount">Antal ord: 0/150</p>
    </div>

    <button type="submit" class="submit-button">
      Nästa
    </button>

  </form>
</section>

<?php
renderFooter();
?>
<script src="javascript.js"></script>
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
</body>

</html>