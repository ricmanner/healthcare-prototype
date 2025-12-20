<!DOCTYPE html>
<html lang="sv">
    
<?php
require 'db.php'; //Ta bort ifall användaren inte måste vara inloggad
require 'functions.php';

echo "<head>";
renderRegHead('Vad som ska stås på sidan');
echo "</head>";
?>
<body>
    <?php
    renderHeaderAndNav(); //Tar fram header och nav fält
    ?>

<!-- Här ska allt visas -->

    <?php
    renderFooter(); //Tar fram footer
    ?>

<script src="javascript.js"></script> <!-- lägg till all javascript i denna -->
</body>

</html>