<?php
// Demo podaci za prezentaciju.
//   iz terminala:  php seed.php
//   iz browsera:   http://localhost:8000/seed.php?potvrdi=da
// UPOZORENJE: brise sve iz baze. Nalozi: omer@demo.com, kristian@demo.com, danilo@demo.com, daris@demo.com (lozinka: demo123)
require __DIR__ . '/includes/pomocne.php';

if (PHP_SAPI !== 'cli' && ($_GET['potvrdi'] ?? '') !== 'da') {
    exit('Ovo brise sve podatke u bazi. Ako to zelis, otvori seed.php?potvrdi=da');
}

$db = db();
$db->exec('DELETE FROM items; DELETE FROM users; DELETE FROM households;');
$db->exec("DELETE FROM sqlite_sequence WHERE name IN ('items','users','households')");

$hash = password_hash('demo123', PASSWORD_DEFAULT);
$db->prepare('INSERT INTO households (naziv, kod) VALUES (?, ?)')->execute(['Stan 12', 'DEMO42']);
$dom = (int)$db->lastInsertId();

$korisnik = [];
foreach (['omer' => 'Omer', 'kristian' => 'Kristian', 'danilo' => 'Danilo', 'daris' => 'Daris'] as $kljuc => $ime) {
    $db->prepare('INSERT INTO users (ime, email, lozinka_hash, household_id) VALUES (?, ?, ?, ?)')
       ->execute([$ime, "$kljuc@demo.com", $hash, $dom]);
    $korisnik[$kljuc] = (int)$db->lastInsertId();
}

$t = danas();
// [naziv, kategorija, kolicina, ko je dodao, prije koliko dana je dodato, rok u danima, ko je potrosio (ili null)]
$namirnice = [
    ['Mlijeko', 'Mlijecni proizvodi', '1 l', 'omer', 5, 7, null],           // istice za 2 dana
    ['Jogurt', 'Mlijecni proizvodi', '2 kom', 'kristian', 9, 7, null],        // isteklo
    ['Jaja', 'Jaja', '10 kom', 'danilo', 3, 21, null],
    ['Sir', 'Mlijecni proizvodi', '300 g', 'omer', 2, 10, null],
    ['Paradajz', 'Povrce', '1 kg', 'danilo', 4, 7, null],
    ['Krastavac', 'Povrce', '3 kom', 'kristian', 6, 7, null],                 // istice sutra
    ['Paprika', 'Povrce', '4 kom', 'omer', 1, 7, null],
    ['Luk', 'Povrce', '1 kg', 'daris', 10, 30, null],
    ['Krompir', 'Povrce', '2 kg', 'omer', 3, 21, null],
    ['Sargarepa', 'Povrce', '500 g', 'kristian', 2, 14, null],
    ['Piletina', 'Meso i riba', '500 g', 'kristian', 2, 3, null],             // istice sutra
    ['Sunka', 'Meso i riba', '200 g', 'daris', 1, 5, null],
    ['Banana', 'Voce', '6 kom', 'omer', 2, 7, null],
    ['Jagode', 'Voce', '250 g', 'omer', 1, 4, null],
    ['Hljeb', 'Ostalo', '1 kom', 'kristian', 1, 5, null],
    ['Sok od narandze', 'Pica', '1 l', 'danilo', 4, 14, 'kristian'],           // potroseno
    ['Pileci paprikas', 'Gotova jela', '1 porcija', 'omer', 2, 3, 'daris'],  // potroseno
    ['Cokoladno mlijeko', 'Mlijecni proizvodi', '0,5 l', 'kristian', 3, 7, 'danilo'],
    ['Jabuke', 'Voce', '1 kg', 'danilo', 5, 14, 'omer'],
];

$ubaci = $db->prepare(
    'INSERT INTO items (household_id, naziv, kategorija, kolicina, dodao_id, datum_dodavanja, datum_isteka,
                        potroseno, potrosio_id, datum_potrosnje)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
foreach ($namirnice as $i => [$naziv, $kat, $kol, $ko, $prije, $rok, $potrosio]) {
    $dodato = dodajDane($t, -$prije);
    $istice = dodajDane($dodato, $rok);
    $kada = $potrosio ? dodajDane($t, -($i % 3)) . ' 1' . ($i % 10) . ':' . ($i % 2 ? '15' : '40') : null;
    $ubaci->execute([$dom, $naziv, $kat, $kol, $korisnik[$ko], $dodato, $istice, $potrosio ? 1 : 0,
                     $potrosio ? $korisnik[$potrosio] : null, $kada]);
}

echo "Demo podaci su ubaceni.\n";
echo "Prijava: omer@demo.com / kristian@demo.com / danilo@demo.com / daris@demo.com (lozinka: demo123)\n";
