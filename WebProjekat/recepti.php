<?php
require __DIR__ . '/includes/pomocne.php';
require __DIR__ . '/includes/recepti.php';
trebaDomacinstvo();

$dostupne = array_filter(ucitajNamirnice(trenutnoDomacinstvo()['id']), fn($n) => $n['status']['dana'] >= 0);
$recepti = izracunaj($dostupne);

$naslov = 'Recepti';
$aktivno = 'recepti';
require __DIR__ . '/includes/header.php';
?>
<h1>Recepti</h1>
<p class="pomocni">Poredani prema tome koliko sastojaka vec imas i koliko koristis namirnica koje uskoro isticu.
  Namirnice kojima je rok istekao se ne racunaju.</p>

<?php foreach ($recepti as $r): ?>
  <article class="kartica recept" id="<?= h($r['id']) ?>">
    <div class="recept-glava">
      <h2><?= h($r['naziv']) ?></h2>
      <span class="oznaka <?= $r['mozeOdmah'] ? 'svjeze' : 'kat' ?>">
        <?= $r['mozeOdmah'] ? 'Imas sve' : 'Imas ' . $r['imaBroj'] . ' od ' . $r['ukupno'] ?>
      </span>
    </div>
    <p class="pomocni">Priprema: <?= h($r['vrijeme']) ?></p>
    <ul class="sastojci">
      <?php foreach ($r['sast'] as $s): ?>
        <li class="<?= $s['ima'] ? 'ima' : 'nema' ?>">
          <?= $s['ima'] ? '+' : '-' ?> <?= h($s['naziv']) ?>
          <?php if ($s['uskoro']): ?><span class="oznaka uskoro">uskoro istice</span><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <ol class="koraci">
      <?php foreach ($r['koraci'] as $korak): ?><li><?= h($korak) ?></li><?php endforeach; ?>
    </ol>
  </article>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
