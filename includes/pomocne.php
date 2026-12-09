<?php
// Pomocne funkcije: sesija, prijava, datumi, kategorije i status roka trajanja.
date_default_timezone_set('Europe/Podgorica');

// Greske se prikazuju na stranici (da se vidi sta nedostaje), umjesto praznog "Internal Server Error".
ini_set('display_errors', '1');
error_reporting(E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR);

// Provjera da PHP ima sve sto treba
foreach (['pdo_sqlite', 'mbstring'] as $ekstenzija) {
    if (!extension_loaded($ekstenzija)) {
        http_response_code(500);
        exit("<h2>Greska: PHP ekstenzija <code>$ekstenzija</code> nije ukljucena.</h2>"
           . "<p>WAMP: klikni ikonicu u tray-u, pa PHP, pa PHP extensions i stavi kvacicu na <code>php_$ekstenzija</code>.</p>"
           . "<p>XAMPP: u php.ini otkomentarisi liniju <code>extension=$ekstenzija</code> i restartuj Apache.</p>");
    }
}

session_start();
require_once __DIR__ . '/baza.php';

// Kategorija => podrazumijevani rok trajanja u danima
const KATEGORIJE = [
    'Mlijecni proizvodi' => 7,
    'Meso i riba' => 3,
    'Povrce' => 7,
    'Voce' => 7,
    'Jaja' => 21,
    'Pica' => 14,
    'Gotova jela' => 3,
    'Ostalo' => 5,
];

// ---------- Opste ----------

function h($tekst): string {            // zastita ispisa (XSS)
    return htmlspecialchars((string)$tekst, ENT_QUOTES, 'UTF-8');
}

function preusmjeri(string $url): void {
    header('Location: ' . $url);
    exit;
}

function poruka(string $tip, string $tekst): void {   // tip: 'ok' ili 'greska'
    $_SESSION['poruka'] = ['tip' => $tip, 'tekst' => $tekst];
}

function uzmiPoruku(): ?array {
    $p = $_SESSION['poruka'] ?? null;
    unset($_SESSION['poruka']);
    return $p;
}

function jePost(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// ---------- Datumi ----------

function danas(): string {
    return date('Y-m-d');
}

function dodajDane(string $datum, int $n): string {
    $d = new DateTime($datum);
    $d->modify(($n >= 0 ? '+' : '') . $n . ' days');
    return $d->format('Y-m-d');
}

// Broj dana od datuma a do datuma b (b - a)
function razlikaDana(string $a, string $b): int {
    return (int)(new DateTime($a))->diff(new DateTime($b))->format('%r%a');
}

function sada(): string {
    return date('Y-m-d H:i');
}

// "2026-12-08" => "08.12.2026."   i   "2026-12-08 18:30" => "08.12.2026. 18:30"
function prikaziDatum(?string $s): string {
    if (!$s) return '';
    $dijelovi = explode(' ', $s);
    [$y, $m, $d] = explode('-', $dijelovi[0]);
    return "$d.$m.$y." . (isset($dijelovi[1]) ? ' ' . $dijelovi[1] : '');
}

// Status namirnice prema datumu isteka
function status(string $datumIsteka): array {
    $dana = razlikaDana(danas(), $datumIsteka);
    $rijec = fn(int $n) => $n === 1 ? 'dan' : 'dana';
    if ($dana < 0)   return ['dana' => $dana, 'klasa' => 'isteklo', 'tekst' => 'Isteklo prije ' . (-$dana) . ' ' . $rijec(-$dana)];
    if ($dana === 0) return ['dana' => $dana, 'klasa' => 'uskoro', 'tekst' => 'Istice danas'];
    if ($dana <= 2)  return ['dana' => $dana, 'klasa' => 'uskoro', 'tekst' => "Istice za $dana " . $rijec($dana)];
    return ['dana' => $dana, 'klasa' => 'svjeze', 'tekst' => "Jos $dana dana"];
}

// Mala slova bez kvacica (\u010D, \u0107, \u0161, \u017E, \u0111) - za pretragu i prepoznavanje sastojaka
function norm(string $s): string {
    return strtr(mb_strtolower($s, 'UTF-8'), ["\u{10D}" => 'c', "\u{107}" => 'c', "\u{161}" => 's', "\u{17E}" => 'z', "\u{111}" => 'd']);
}

// ---------- Prijava ----------

function trenutniKorisnik(): ?array {
    static $korisnik = false;
    if ($korisnik === false) {
        $korisnik = null;
        if (!empty($_SESSION['user_id'])) {
            $st = db()->prepare('SELECT id, ime, email, household_id FROM users WHERE id = ?');
            $st->execute([$_SESSION['user_id']]);
            $korisnik = $st->fetch() ?: null;
            if (!$korisnik) unset($_SESSION['user_id']);
        }
    }
    return $korisnik;
}

function trenutnoDomacinstvo(): ?array {
    $k = trenutniKorisnik();
    if (!$k || !$k['household_id']) return null;
    $st = db()->prepare('SELECT id, naziv, kod FROM households WHERE id = ?');
    $st->execute([$k['household_id']]);
    return $st->fetch() ?: null;
}

function trebaPrijavu(): void {
    if (!trenutniKorisnik()) {
        if (!jePost()) $_SESSION['povratak'] = basename($_SERVER['SCRIPT_NAME']) . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
        preusmjeri('prijava.php');
    }
}

function trebaDomacinstvo(): void {
    trebaPrijavu();
    if (!trenutnoDomacinstvo()) preusmjeri('lobi.php');
}

function prijaviKorisnika($id, string $podrazumijevano): void {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$id;
    $povratak = $_SESSION['povratak'] ?? $podrazumijevano;
    unset($_SESSION['povratak']);
    preusmjeri($povratak);
}

// ---------- Podaci o namirnicama ----------

function ucitajNamirnice(int $hid): array {
    $st = db()->prepare(
        'SELECT i.*, u.ime AS dodao FROM items i
         JOIN users u ON u.id = i.dodao_id
         WHERE i.household_id = ? AND i.potroseno = 0
         ORDER BY i.datum_isteka ASC, i.naziv ASC'
    );
    $st->execute([$hid]);
    $lista = $st->fetchAll();
    foreach ($lista as &$n) {
        $n['status'] = status($n['datum_isteka']);
    }
    unset($n);
    return $lista;
}

function ucitajPotrosene(int $hid, int $limit): array {
    $st = db()->prepare(
        'SELECT i.*, d.ime AS dodao, p.ime AS potrosio FROM items i
         JOIN users d ON d.id = i.dodao_id
         JOIN users p ON p.id = i.potrosio_id
         WHERE i.household_id = ? AND i.potroseno = 1
         ORDER BY i.datum_potrosnje DESC, i.id DESC LIMIT ' . (int)$limit
    );
    $st->execute([$hid]);
    return $st->fetchAll();
}
