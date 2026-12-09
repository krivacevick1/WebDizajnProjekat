<?php
require __DIR__ . '/includes/pomocne.php';
if (trenutniKorisnik()) preusmjeri('frizider.php');

$greska = null;
$email = '';

if (jePost()) {
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $lozinka = $_POST['lozinka'] ?? '';

    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([$email]);
    $korisnik = $st->fetch();

    if ($korisnik && password_verify($lozinka, $korisnik['lozinka_hash'])) {
        prijaviKorisnika($korisnik['id'], 'frizider.php');
    }
    $greska = 'Pogresan email ili lozinka.';
}

$naslov = 'Prijava';
$aktivno = 'prijava';
require __DIR__ . '/includes/header.php';
?>
<section class="forma-kartica">
  <h1>Prijava</h1>
  <?php if ($greska): ?><div class="poruka greska"><?= h($greska) ?></div><?php endif; ?>
  <form method="post" action="prijava.php">
    <label>Email
      <input type="email" name="email" value="<?= h($email) ?>" required autofocus>
    </label>
    <label>Lozinka
      <input type="password" name="lozinka" required>
    </label>
    <button class="dugme">Prijavi se</button>
  </form>
  <p class="pomocni">Nemas nalog? <a href="registracija.php">Registruj se</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
