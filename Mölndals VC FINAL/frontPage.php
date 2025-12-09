<!DOCTYPE html>
<html lang="sv">

<?php
require 'functions.php';

echo "<head>";
renderRegHead('Mölndals Vårdcentral');
echo "</head>";

echo "<body>";
renderHeaderAndNav();
?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Din hälsa är vår prioritet!</h1>
    <p>Trygg och kvalitativ vård i en välkomnande miljö.</p>

    <div class="buttons">
      <button class="button" onclick="window.location.href='loginForm.php'">Logga in</button>
      <button class="button" onclick="window.location.href='register.php'">Registrera dig</button>
    </div>
  </div>
  <div class="hero-image">
    <div class="image-wrapper">
      <img src="hero1.webp" alt="Doctor Image" />
    </div>
    <a href="https://www.vecteezy.com/free-png/woman-doctor" target="_blank" class="image-credit">
      PNGs by Vecteezy
    </a>
  </div>
</section>

<!-- Main Content -->
<section class="welcome">
  <h2>Välkommen till Mölndals Vårdcentral</h2>
  <p>
    Med ett engagerat team av läkare och sjuksköterskor erbjuder vi tjänster inom barnhälsovård, diabetesvård, KBT,
    medicinsk fotvård, och mer. Vår målsättning är att öka tillgängligheten och effektiviteten i vården, och vi
    arbetar ständigt för att möta våra patienters behov.
  </p>
</section>

<!-- Footer -->
<?php
renderFooter();
?>

<script src="javascript.js"></script>

</body>

</html>