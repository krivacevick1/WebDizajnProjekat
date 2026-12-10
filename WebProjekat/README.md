# Sta ima u frizideru

Sajt za dijeljenje frizidera izmedju cimera, porodice i partnera. Studentski projekat (web).
Napisan samo u **PHP, JavaScript, HTML i CSS**. Baza je SQLite (jedan fajl, nista se ne instalira posebno).

## Pokretanje

Potreban je PHP 8 sa ukljucenim `pdo_sqlite` (u XAMPP-u je ukljucen odmah).

**Opcija 1 - PHP ugradjeni server (najbrze):** u terminalu, u folderu projekta:

```
php seed.php                  # demo podaci (nije obavezno)
php -S localhost:8000
```

Otvori http://localhost:8000

**Opcija 2 - XAMPP:** kopiraj folder u `htdocs`, pokreni Apache i otvori http://localhost/frizider-php/
Demo podatke ubacis otvaranjem http://localhost/frizider-php/seed.php?potvrdi=da

Demo nalozi: omer@demo.com, kristian@demo.com, danilo@demo.com, daris@demo.com, lozinka `demo123` (domacinstvo "Stan 12", kod DEMO42).
Pokreni seed na dan odbrane, jer se datumi racunaju od dana kad ga pokrenes.
Folder `data/` mora biti upisiv (tu se pravi `fridge.sqlite`).

## Sta aplikacija radi

- Registracija i prijava (lozinke se cuvaju sa `password_hash`)
- Lobi: napravi domacinstvo ili se pridruzi kodom
- Frizider: dodavanje namirnica, datum dodavanja, do kad se mogu koristiti, status (isteklo / uskoro istice / svjeze)
- Rok trajanja se uzima iz kategorije (ili se upise rucno)
- Dugme "Potroseno" skida namirnicu s liste i pamti ko je potrosio
- Pretraga po nazivu i filter po kategoriji
- Uz svaku namirnicu pise sta se od nje moze napraviti, a ispod liste su prijedlozi jela
- Istorija: ko je sta potrosio

## Fajlovi

| Fajl | Cemu sluzi |
|---|---|
| `index.php` | Pocetna |
| `registracija.php`, `prijava.php`, `odjava.php` | Nalog |
| `lobi.php` | Pravljenje ili pridruzivanje domacinstvu |
| `frizider.php` | Glavna stranica (lista, dodavanje, pretraga, "Potroseno") |
| `recepti.php` | Svi recepti sa sastojcima koje imas |
| `istorija.php` | Ko je sta potrosio |
| `domacinstvo.php` | Kod domacinstva i clanovi |
| `includes/baza.php` | Tabele i konekcija na SQLite |
| `includes/pomocne.php` | Sesija, prijava, datumi, kategorije, status roka |
| `includes/recepti.php` | Recepti i prepoznavanje sastojaka |
| `includes/header.php`, `footer.php` | Zajednicki dio stranica |
| `js/app.js` | Potvrda prije brisanja, automatski filter, poruke |
| `css/style.css` | Izgled |
| `seed.php` | Demo podaci |

## Recepti i dalji razvoj

Recepti su rucno upisani u `includes/recepti.php` (14 jednostavnih jela). Dalji razvoj: AI prijedlozi recepata,
skeniranje barkoda, obavjestenja prije isteka roka, zajednicka lista za kupovinu.
## Font

Koristi se Open Sans (SIL Open Font License), fajlovi su u `css/fonts/` pa radi i bez interneta.
