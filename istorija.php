<?php
require __DIR__ . '/includes/pomocne.php';
trebaDomacinstvo();
$hid = trenutnoDomacinstvo()['id'];

$st = db()->prepare(
    'SELECT u.id, u.ime, COUNT(i.id) AS broj FROM users u
     LEFT JOIN items i ON i.potrosio_id = u.id AND i.household_id = ? AND i.potroseno = 1
     WHERE u.household_id = ? GROUP BY u.id ORDER BY broj DESC, u.ime ASC'
);
$st->execute([$hid, $hid]);
$clanovi = $st->fetchAll();
$potroseno = ucitajPotrosene($hid, 200);

$naslov = 'Istorija';
$aktivno = 'istorija';
require __DIR__ . '/includes/header.php';
?>
<h1>Ko je sta potrosio</h1>

<section class="kartica">
  <h2>Po clanovima</h2>
  <table>
    <thead><tr><th>Clan</th><th>Potrosio/la namirnica</th></tr></thead>
    <tbody>
      <?php foreach ($clanovi as $c): ?>
        <tr><td><?= h($c['ime']) ?></td><td><?= (int)$c['broj'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<section class="kartica">
  <h2>Sve potroseno</h2>
  <?php if (!$potroseno): ?>
    <p class="pomocni">Jos nista nije potroseno.</p>
  <?php else: ?>
    <div class="tabela-omot">
    <table>
      <thead><tr><th>Namirnica</th><th>Kategorija</th><th>Dodao/la</th><th>Potrosio/la</th><th>Kada</th></tr></thead>
      <tbody>
        <?php foreach ($potroseno as $p): ?>
          <tr>
            <td><?= h($p['naziv']) ?><?php if ($p['kolicina']): ?> <span class="pomocni">(<?= h($p['kolicina']) ?>)</span><?php endif; ?></td>
            <td><?= h($p['kategorija']) ?></td>
            <td><?= h($p['dodao']) ?></td>
            <td><strong><?= h($p['potrosio']) ?></strong></td>
            <td><?= prikaziDatum($p['datum_potrosnje']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
