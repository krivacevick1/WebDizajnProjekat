<?php
// Domacinstvo: QR kod za pozivanje cimera i spisak clanova.
require __DIR__ . '/includes/pomocne.php';
trebaDomacinstvo();
$korisnik = trenutniKorisnik();
$dom = trenutnoDomacinstvo();

if (jePost() && ($_POST['akcija'] ?? '') === 'napusti') {
    db()->prepare('UPDATE users SET household_id = NULL WHERE id = ?')->execute([$korisnik['id']]);
    poruka('ok', 'Napustio/la si domacinstvo.');
    preusmjeri('lobi.php');
}

// IP adresa racunara u lokalnoj mrezi (da QR kod radi na telefonu, a ne samo na "localhost")
function lokalnaIp(): ?string {
    $s = @stream_socket_client('udp://8.8.8.8:53', $e, $es, 1);
    if ($s) {
        $ime = stream_socket_get_name($s, false);
        fclose($s);
        if ($ime && strpos($ime, ':') !== false) return explode(':', $ime)[0];
    }
    $ip = gethostbyname(gethostname());
    return ($ip && strpos($ip, '127.') !== 0) ? $ip : null;
}

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$port = $_SERVER['SERVER_PORT'] ?? 80;
if (preg_match('/^(localhost|127\.0\.0\.1)(:|$)/', $host) && ($ip = lokalnaIp())) {
    $host = $ip . ($port != 80 ? ':' . $port : '');
}
$adresa = 'http://' . $host;
$putanja = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');   // ako sajt nije u korijenu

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
    <p class="pomocni">Skeniraj QR kod telefonom (telefon mora biti na istoj Wi-Fi mrezi kao ovaj racunar).</p>
    <div id="qr" class="qr" data-kod="<?= h($dom['kod']) ?>" data-putanja="<?= h($putanja) ?>"></div>
    <p>Kod: <strong class="kod"><?= h($dom['kod']) ?></strong></p>
    <label>Adresa racunara <span class="pomocni">(promijeni ako QR kod ne radi na telefonu)</span>
      <input type="text" id="adresa" value="<?= h($adresa) ?>">
    </label>
    <p class="pomocni" id="link"></p>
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

<script src="js/qrcode.js"></script>
<script src="js/qr-kod.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
