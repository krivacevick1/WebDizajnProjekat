<?php
// Zaglavlje svake stranice. Prije ukljucivanja treba postaviti $naslov i (nije obavezno) $aktivno.
$k = trenutniKorisnik();
$poruka = uzmiPoruku();
$aktivno = $aktivno ?? '';
?>
<!DOCTYPE html>
<html lang="me">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($naslov) ?> | Sta ima u frizideru</title>
  <link rel="icon" href="data:,">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container nav">
    <a class="brand" href="index.php"> Sta ima u frizideru</a>
    <nav>
      <?php if ($k): ?>
        <a href="frizider.php" class="<?= $aktivno === 'frizider' ? 'aktivno' : '' ?>">Frizider</a>
        <a href="recepti.php" class="<?= $aktivno === 'recepti' ? 'aktivno' : '' ?>">Recepti</a>
        <a href="istorija.php" class="<?= $aktivno === 'istorija' ? 'aktivno' : '' ?>">Istorija</a>
        <a href="domacinstvo.php" class="<?= $aktivno === 'domacinstvo' ? 'aktivno' : '' ?>">Domacinstvo</a>
        <span class="korisnik"><?= h($k['ime']) ?></span>
        <form method="post" action="odjava.php" class="inline"><button class="link-dugme">Odjava</button></form>
      <?php else: ?>
        <a href="prijava.php" class="<?= $aktivno === 'prijava' ? 'aktivno' : '' ?>">Prijava</a>
        <a href="registracija.php" class="<?= $aktivno === 'registracija' ? 'aktivno' : '' ?>">Registracija</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
  <?php if ($poruka): ?>
    <div class="poruka <?= h($poruka['tip']) ?>"><?= h($poruka['tekst']) ?></div>
  <?php endif; ?>
