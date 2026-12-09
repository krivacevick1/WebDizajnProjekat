<?php
// Lobi: pravljenje novog domacinstva ili pridruzivanje kodom.
require __DIR__ . '/includes/pomocne.php';
trebaPrijavu();
if (trenutnoDomacinstvo()) preusmjeri('frizider.php');
$korisnik = trenutniKorisnik();
$greska = null;

function noviKod(): string {
    $znakovi = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    do {
        $kod = '';
        for ($i = 0; $i < 6; $i++) {
            $kod .= $znakovi[random_int(0, strlen($znakovi) - 1)];
        }
        $st = db()->prepare('SELECT id FROM households WHERE kod = ?');
        $st->execute([$kod]);
    } while ($st->fetch());
    return $kod;
}

if (jePost()) {
    $akcija = $_POST['akcija'] ?? '';

    if ($akcija === 'napravi') {
        $naziv = mb_substr(trim($_POST['naziv'] ?? ''), 0, 40);
        if ($naziv === '') {
            $greska = 'Unesi naziv domacinstva.';
        } else {
            db()->prepare('INSERT INTO households (naziv, kod) VALUES (?, ?)')->execute([$naziv, noviKod()]);
            $id = db()->lastInsertId();
            db()->prepare('UPDATE users SET household_id = ? WHERE id = ?')->execute([$id, $korisnik['id']]);
            poruka('ok', "Domacinstvo \"$naziv\" je napravljeno. Pozovi ostale skeniranjem QR koda.");
            preusmjeri('domacinstvo.php');
        }
    } elseif ($akcija === 'pridruzi') {
        $kod = strtoupper(trim($_POST['kod'] ?? ''));
        $st = db()->prepare('SELECT * FROM households WHERE kod = ?');
        $st->execute([$kod]);
        $dom = $st->fetch();
        if (!$dom) {
            $greska = 'Ne postoji domacinstvo sa tim kodom.';
        } else {
            db()->prepare('UPDATE users SET household_id = ? WHERE id = ?')->execute([$dom['id'], $korisnik['id']]);
            poruka('ok', 'Pridruzio/la si se domacinstvu "' . $dom['naziv'] . '".');
            preusmjeri('frizider.php');
        }
    }
}

$naslov = 'Lobi';
require __DIR__ . '/includes/header.php';
?>
<h1>Dobrodosao/la, <?= h($korisnik['ime']) ?></h1>
<p class="pomocni">Za pocetak ti treba domacinstvo, to je zajednicki frizider tvog stana ili porodice.</p>
<?php if ($greska): ?><div class="poruka greska"><?= h($greska) ?></div><?php endif; ?>

<div class="kartice dvije">
  <section class="kartica">
    <h2>Napravi novo domacinstvo</h2>
    <form method="post" action="lobi.php">
      <input type="hidden" name="akcija" value="napravi">
      <label>Naziv (npr. "Stan 12" ili "Porodica Petrovic")
        <input type="text" name="naziv" required maxlength="40">
      </label>
      <button class="dugme">Napravi</button>
    </form>
  </section>
  <section class="kartica">
    <h2>Pridruzi se kodom</h2>
    <p class="pomocni">Mozes i skenirati QR kod koji ti pokaze cimer.</p>
    <form method="post" action="lobi.php">
      <input type="hidden" name="akcija" value="pridruzi">
      <label>Kod domacinstva
        <input type="text" name="kod" required maxlength="6" placeholder="npr. K7M2QX" data-veliko>
      </label>
      <button class="dugme">Pridruzi se</button>
    </form>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
