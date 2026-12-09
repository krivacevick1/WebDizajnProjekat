<?php
// Baza podataka (SQLite preko PDO). Fajl data/fridge.sqlite se pravi sam pri prvom pokretanju.

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dir = __DIR__ . '/../data';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        if (!is_writable($dir)) {
            http_response_code(500);
            exit('<h2>Greska: folder <code>data</code> nije upisiv.</h2><p>Putanja: ' . htmlspecialchars(realpath($dir)) . '</p>'
               . '<p>Desni klik na folder, Properties, Security, i dozvoli upisivanje (Write) za Users.</p>');
        }
        $pdo = new PDO('sqlite:' . $dir . '/fridge.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS households (
              id INTEGER PRIMARY KEY AUTOINCREMENT,
              naziv TEXT NOT NULL,
              kod TEXT NOT NULL UNIQUE            -- kod za pridruzivanje (ide u QR kod)
            );
            CREATE TABLE IF NOT EXISTS users (
              id INTEGER PRIMARY KEY AUTOINCREMENT,
              ime TEXT NOT NULL,
              email TEXT NOT NULL UNIQUE,
              lozinka_hash TEXT NOT NULL,
              household_id INTEGER REFERENCES households(id)
            );
            CREATE TABLE IF NOT EXISTS items (
              id INTEGER PRIMARY KEY AUTOINCREMENT,
              household_id INTEGER NOT NULL REFERENCES households(id),
              naziv TEXT NOT NULL,
              kategorija TEXT NOT NULL,
              kolicina TEXT,
              dodao_id INTEGER NOT NULL REFERENCES users(id),
              datum_dodavanja TEXT NOT NULL,      -- YYYY-MM-DD
              datum_isteka TEXT NOT NULL,         -- YYYY-MM-DD
              potroseno INTEGER NOT NULL DEFAULT 0,
              potrosio_id INTEGER REFERENCES users(id),
              datum_potrosnje TEXT                -- YYYY-MM-DD HH:MM
            );
        ");
    }
    return $pdo;
}
