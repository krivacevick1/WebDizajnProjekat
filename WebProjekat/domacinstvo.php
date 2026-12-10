<?php
require __DIR__ . '/includes/pomocne.php';
trebaDomacinstvo();
$korisnik = trenutniKorisnik();
$dom = trenutnoDomacinstvo();

if (jePost() && ($_POST['akcija'] ?? '') === 'napusti') {
    db()->prepare('UPDATE users SET household_id = NULL WHERE id = ?')->execute([$korisnik['id']]);
    poruka('ok', 'Napustio/la si domacinstvo.');
    preusmjeri('lobi.php');
}

$st = db()->prepare('SELECT ime, email FROM users WHERE household_id = ? ORDER BY ime');
$st->execute([$dom['id']]);
$clanovi = $st->fetchAll();

$naslov = 'Domacinstvo';
$aktivno = 'domacinstvo';
require __DIR__ . '/includes/header.php';
?>
<h1><?= h($dom['naziv']) ?></h1>

<div class="kartice dvije">
  <section class="kartica centar">
    <h2>Pozovi cimere</h2>
    <p class="pomocni">Posalji ovaj kod cimerima. Oni ga upisu u lobiju kod "Pridruzi se kodom".</p>
    <p>Kod: <strong class="kod"><?= h($dom['kod']) ?></strong></p>
  </section>

  <section class="kartica">
    <h2>Clanovi (<?= count($clanovi) ?>)</h2>
    <ul class="clanovi">
      <?php foreach ($clanovi as $c): ?>
        <li><strong><?= h($c['ime']) ?></strong> <span class="pomocni"><?= h($c['email']) ?></span></li>
      <?php endforeach; ?>
    </ul>
    <form method="post" action="domacinstvo.php" data-potvrda="Sigurno zelis da napustis domacinstvo?">
      <input type="hidden" name="akcija" value="napusti">
      <button class="dugme opasno">Napusti domacinstvo</button>
    </form>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
