<?php
// Glavna stranica: lista namirnica, dodavanje, pretraga, prijedlozi jela i ko je sta potrosio.
require __DIR__ . '/includes/pomocne.php';
require __DIR__ . '/includes/recepti.php';
trebaDomacinstvo();
$korisnik = trenutniKorisnik();
$dom = trenutnoDomacinstvo();

// ---------- Akcije (forme salju POST) ----------
if (jePost()) {
    $akcija = $_POST['akcija'] ?? '';

    if ($akcija === 'dodaj') {
        $naziv = mb_substr(trim($_POST['naziv'] ?? ''), 0, 60);
        $kategorija = $_POST['kategorija'] ?? '';
        $kolicina = mb_substr(trim($_POST['kolicina'] ?? ''), 0, 30);

        if ($naziv === '' || !isset(KATEGORIJE[$kategorija])) {
            poruka('greska', 'Unesi naziv i izaberi kategoriju.');
        } else {
            // Rok trajanja: ono sto je korisnik upisao, a ako nije - podrazumijevani rok kategorije
            $rok = (int)($_POST['rok_dana'] ?? 0);
            if ($rok < 1 || $rok > 365) $rok = KATEGORIJE[$kategorija];

            $dodato = danas();
            $istice = dodajDane($dodato, $rok);
            db()->prepare(
                'INSERT INTO items (household_id, naziv, kategorija, kolicina, dodao_id, datum_dodavanja, datum_isteka)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            )->execute([$dom['id'], $naziv, $kategorija, $kolicina, $korisnik['id'], $dodato, $istice]);
            poruka('ok', "Dodato: $naziv. Za upotrebu do " . prikaziDatum($istice));
        }
        preusmjeri('frizider.php');
    }

    if ($akcija === 'potroseno') {
        $st = db()->prepare('SELECT * FROM items WHERE id = ? AND household_id = ? AND potroseno = 0');
        $st->execute([(int)($_POST['id'] ?? 0), $dom['id']]);
        $n = $st->fetch();
        if ($n) {
            db()->prepare('UPDATE items SET potroseno = 1, potrosio_id = ?, datum_potrosnje = ? WHERE id = ?')
                ->execute([$korisnik['id'], sada(), $n['id']]);
            poruka('ok', 'Potroseno: ' . $n['naziv']);
        }
        // vrati korisnika na istu pretragu na kojoj je bio
        $upit = array_filter(['q' => $_POST['q'] ?? '', 'kat' => $_POST['kat'] ?? '']);
        preusmjeri('frizider.php' . ($upit ? '?' . http_build_query($upit) : ''));
    }
}

// ---------- Podaci za prikaz ----------
$sve = ucitajNamirnice($dom['id']);
$dostupne = array_filter($sve, fn($n) => $n['status']['dana'] >= 0);   // za recepte samo ono sto nije isteklo
$izracunati = izracunaj($dostupne);

$q = trim($_GET['q'] ?? '');
$kat = $_GET['kat'] ?? '';
$namirnice = [];
foreach ($sve as $n) {
    if ($q !== '' && strpos(norm($n['naziv']), norm($q)) === false) continue;
    if ($kat !== '' && $n['kategorija'] !== $kat) continue;
    $n['recepti'] = $n['status']['dana'] >= 0 ? receptiZaNamirnicu($izracunati, $n['naziv']) : [];
    $namirnice[] = $n;
}
$prijedlozi = array_slice(array_filter($izracunati, fn($r) => $r['imaBroj'] >= 2), 0, 3);
$potroseno = ucitajPotrosene($dom['id'], 8);

$naslov = 'Frizider';
$aktivno = 'frizider';
require __DIR__ . '/includes/header.php';
?>
<h1>Frizider: <?= h($dom['naziv']) ?></h1>

<section class="kartica">
  <h2>Dodaj namirnicu</h2>
  <form method="post" action="frizider.php" class="forma-red">
    <input type="hidden" name="akcija" value="dodaj">
    <label>Naziv
      <input type="text" name="naziv" required maxlength="60" placeholder="npr. Mlijeko">
    </label>
    <label>Kolicina
      <input type="text" name="kolicina" maxlength="30" placeholder="npr. 1 l">
    </label>
    <label>Kategorija
      <select name="kategorija" required>
        <?php foreach (KATEGORIJE as $ime => $dana): ?>
          <option value="<?= h($ime) ?>"><?= h($ime) ?> (rok <?= $dana ?> d)</option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Rok u danima <span class="pomocni">(nije obavezno)</span>
      <input type="number" name="rok_dana" min="1" max="365" placeholder="iz kategorije">
    </label>
    <button class="dugme">Dodaj</button>
  </form>
</section>

<section class="kartica">
  <h2>Pretraga</h2>
  <form method="get" action="frizider.php" class="forma-red">
    <label>Naziv
      <input type="search" name="q" value="<?= h($q) ?>" placeholder="Sta trazis?">
    </label>
    <label>Kategorija
      <select name="kat" data-auto-submit>
        <option value="">Sve kategorije</option>
        <?php foreach (array_keys(KATEGORIJE) as $ime): ?>
          <option value="<?= h($ime) ?>" <?= $kat === $ime ? 'selected' : '' ?>><?= h($ime) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <button class="dugme">Trazi</button>
    <?php if ($q !== '' || $kat !== ''): ?><a class="dugme sekundarno" href="frizider.php">Ponisti</a><?php endif; ?>
  </form>
</section>

<h2>U frizideru (<?= count($namirnice) ?><?= ($q !== '' || $kat !== '') ? ' od ' . count($sve) : '' ?>)</h2>

<?php if (!$namirnice): ?>
  <div class="prazno">
    <?= count($sve) === 0 ? 'Frizider je prazan. Dodaj prvu namirnicu iznad.' : 'Nema namirnica za ovu pretragu.' ?>
  </div>
<?php endif; ?>

<?php if ($namirnice): ?>
<div class="tabela-omot">
<table class="namirnice">
  <thead>
    <tr>
      <th>Naziv</th><th>Kolicina</th><th>Kategorija</th><th>Dodao</th><th>Dodato</th>
      <th>Za upotrebu do</th><th>Status</th><th>Sta se moze napraviti</th><th></th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($namirnice as $n): ?>
    <tr class="<?= h($n['status']['klasa']) ?>">
      <td><strong><?= h($n['naziv']) ?></strong></td>
      <td><?= h($n['kolicina']) ?></td>
      <td><?= h($n['kategorija']) ?></td>
      <td><?= h($n['dodao']) ?></td>
      <td><?= prikaziDatum($n['datum_dodavanja']) ?></td>
      <td><?= prikaziDatum($n['datum_isteka']) ?></td>
      <td class="status-<?= h($n['status']['klasa']) ?>"><?= h($n['status']['tekst']) ?></td>
      <td>
        <?php if ($n['status']['dana'] < 0): ?>
          Rok je istekao. Provjeri prije upotrebe ili baci.
        <?php else: ?>
          <?php foreach ($n['recepti'] as $i => $r): ?><?= $i ? ', ' : '' ?><a href="recepti.php#<?= h($r['id']) ?>"><?= h($r['naziv']) ?></a><?php endforeach; ?>
        <?php endif; ?>
      </td>
      <td>
        <form method="post" action="frizider.php" class="u-tabeli">
          <input type="hidden" name="akcija" value="potroseno">
          <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
          <input type="hidden" name="q" value="<?= h($q) ?>">
          <input type="hidden" name="kat" value="<?= h($kat) ?>">
          <button class="dugme">Potroseno</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>

<section class="kartica sekcija">
  <h2>Sta mozemo da spremimo</h2>
  <?php if (!$prijedlozi): ?>
    <p class="pomocni">Dodaj jos namirnica i ovdje ce se pojaviti prijedlozi jela.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($prijedlozi as $r):
        $fale = array_map(fn($s) => $s['naziv'], array_filter($r['sast'], fn($s) => !$s['ima'])); ?>
        <li>
          <a href="recepti.php#<?= h($r['id']) ?>"><strong><?= h($r['naziv']) ?></strong></a>
          - imas <?= $r['imaBroj'] ?> od <?= $r['ukupno'] ?> sastojaka (<?= h($r['vrijeme']) ?>).
          <?= $fale ? 'Fali: ' . h(implode(', ', $fale)) . '.' : 'Imas sve sto treba.' ?>
          <?php if ($r['uskoroBroj'] > 0): ?><span class="oznaka uskoro">koristi namirnice koje uskoro isticu</span><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <p><a href="recepti.php">Svi recepti</a></p>
  <?php endif; ?>
</section>

<section class="kartica sekcija">
  <h2>Ko je sta potrosio</h2>
  <?php if (!$potroseno): ?>
    <p class="pomocni">Jos nista nije potroseno. Klikni "Potroseno" pored namirnice kad je pojedes.</p>
  <?php else: ?>
    <ul class="lista-potrosnje">
      <?php foreach ($potroseno as $p): ?>
        <li><strong><?= h($p['potrosio']) ?></strong> je potrosio/la <strong><?= h($p['naziv']) ?></strong>
          <span class="pomocni">| <?= prikaziDatum($p['datum_potrosnje']) ?><?= $p['dodao'] !== $p['potrosio'] ? ' | dodao/la: ' . h($p['dodao']) : '' ?></span></li>
      <?php endforeach; ?>
    </ul>
    <p><a href="istorija.php">Cijela istorija ></a></p>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
