<?php
require __DIR__ . '/includes/pomocne.php';
if (trenutniKorisnik()) preusmjeri('frizider.php');

$greska = null;
$ime = '';
$email = '';

if (jePost()) {
    $ime = mb_substr(trim($_POST['ime'] ?? ''), 0, 40);
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $lozinka = $_POST['lozinka'] ?? '';

    if ($ime === '') {
        $greska = 'Unesi ime.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $greska = 'Unesi ispravan email.';
    } elseif (mb_strlen($lozinka) < 6) {
        $greska = 'Lozinka mora imati najmanje 6 znakova.';
    } else {
        $st = db()->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $greska = 'Korisnik sa tim emailom vec postoji.';
        } else {
            $st = db()->prepare('INSERT INTO users (ime, email, lozinka_hash) VALUES (?, ?, ?)');
            $st->execute([$ime, $email, password_hash($lozinka, PASSWORD_DEFAULT)]);
            prijaviKorisnika(db()->lastInsertId(), 'lobi.php');
        }
    }
}

$naslov = 'Registracija';
$aktivno = 'registracija';
require __DIR__ . '/includes/header.php';
?>
<section class="forma-kartica">
  <h1>Registracija</h1>
  <?php if ($greska): ?><div class="poruka greska"><?= h($greska) ?></div><?php endif; ?>
  <form method="post" action="registracija.php">
    <label>Ime
      <input type="text" name="ime" value="<?= h($ime) ?>" required maxlength="40" autofocus>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= h($email) ?>" required>
    </label>
    <label>Lozinka (najmanje 6 znakova)
      <input type="password" name="lozinka" required minlength="6">
    </label>
    <button class="dugme">Registruj se</button>
  </form>
  <p class="pomocni">Vec imas nalog? <a href="prijava.php">Prijavi se</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
