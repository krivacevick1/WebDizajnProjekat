<?php
// Ovdje vodi QR kod: pridruzi.php?kod=ABC123
require __DIR__ . '/includes/pomocne.php';

if (!trenutniKorisnik()) {
    $_SESSION['povratak'] = 'pridruzi.php?kod=' . urlencode($_GET['kod'] ?? '');
    poruka('ok', 'Prijavi se ili napravi nalog da bi usao/la u domacinstvo.');
    preusmjeri('prijava.php');
}

$st = db()->prepare('SELECT * FROM households WHERE kod = ?');
$st->execute([strtoupper(trim($_GET['kod'] ?? ''))]);
$dom = $st->fetch();
$moje = trenutnoDomacinstvo();

if (!$dom) {
    poruka('greska', 'Taj QR kod ili link nije ispravan.');
    preusmjeri('lobi.php');
}
if ($moje && $moje['id'] !== $dom['id']) {
    poruka('greska', 'Vec si u drugom domacinstvu. Prvo ga napusti.');
    preusmjeri('domacinstvo.php');
}
if (!$moje) {
    db()->prepare('UPDATE users SET household_id = ? WHERE id = ?')->execute([$dom['id'], trenutniKorisnik()['id']]);
    poruka('ok', 'Dobrodosao/la u "' . $dom['naziv'] . '"!');
}
preusmjeri('frizider.php');
