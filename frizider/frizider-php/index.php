<?php
require __DIR__ . '/includes/pomocne.php';
$naslov = 'Pocetna';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <h1>Zna se sta je u frizideru. I ko je sta pojeo.</h1>
  <p>Zajednicki frizider za cimere, porodicu i partnere. Dodaj namirnice, prati rok trajanja, vidi sta mozes da skuvas
     od onoga sto uskoro istice i ko je sta potrosio.</p>
  <div class="dugmad">
    <?php if ($k): ?>
      <a class="dugme" href="frizider.php">Otvori frizider</a>
    <?php else: ?>
      <a class="dugme" href="registracija.php">Napravi nalog</a>
      <a class="dugme sekundarno" href="prijava.php">Prijavi se</a>
    <?php endif; ?>
  </div>
</section>

<section class="kartice">
  <div class="kartica">
    <h3> Rok trajanja</h3>
    <p>Svaka namirnica ima datum dodavanja i datum do kad se moze koristiti. Odmah se vidi sta je isteklo.</p>
  </div>
  <div class="kartica">
    <h3> Sta da spremimo</h3>
    <p>Uz svaku namirnicu stoji sta se od nje moze napraviti, a prednost imaju stvari koje uskoro isticu.</p>
  </div>
  <div class="kartica">
    <h3> Pridruzivanje QR kodom</h3>
    <p>Cimeri skeniraju QR kod i ulaze u isto domacinstvo. Nema dijeljenja lozinki.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
