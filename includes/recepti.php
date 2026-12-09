<?php
// Recepti i prepoznavanje sastojaka.
// Recepti su ubaceni rucno u ovaj fajl (jednostavna, uobicajena jela).
// Za dalji razvoj ovdje bi se umjesto toga pozivao AI ili neki API sa receptima.

// Sastojci: kljuc => naziv za prikaz + "korijeni" rijeci po kojima prepoznajemo namirnicu
// (npr. "jaj" prepoznaje "jaje", "jaja", "jajima")
const SASTOJCI = [
    'jaja'       => ['naziv' => 'Jaja',          'k' => ['jaj']],
    'mlijeko'    => ['naziv' => 'Mlijeko',       'k' => ['mlijek', 'mlek']],
    'sir'        => ['naziv' => 'Sir',           'k' => ['sir']],
    'brasno'     => ['naziv' => 'Brasno',        'k' => ['brasn']],
    'paradajz'   => ['naziv' => 'Paradajz',      'k' => ['paradajz']],
    'krastavac'  => ['naziv' => 'Krastavac',     'k' => ['krastav']],
    'masline'    => ['naziv' => 'Masline',       'k' => ['maslin']],
    'paprika'    => ['naziv' => 'Paprika',       'k' => ['paprik']],
    'luk'        => ['naziv' => 'Luk',           'k' => ['luk']],
    'sargarepa'  => ['naziv' => 'Sargarepa',     'k' => ['sargarep', 'mrkv']],
    'krompir'    => ['naziv' => 'Krompir',       'k' => ['krompir']],
    'piletina'   => ['naziv' => 'Piletina',      'k' => ['piletin', 'pilec']],
    'mljeveno'   => ['naziv' => 'Mljeveno meso', 'k' => ['mljeven', 'mleven']],
    'tjestenina' => ['naziv' => 'Tjestenina',    'k' => ['tjestenin', 'testenin', 'makaron', 'pasta', 'spaget']],
    'pirinac'    => ['naziv' => 'Pirinac',       'k' => ['pirinac', 'riza']],
    'hljeb'      => ['naziv' => 'Hljeb',         'k' => ['hljeb', 'hleb', 'kruh']],
    'sunka'      => ['naziv' => 'Sunka',         'k' => ['sunk', 'prsut']],
    'banana'     => ['naziv' => 'Banana',        'k' => ['banan']],
    'jabuka'     => ['naziv' => 'Jabuka',        'k' => ['jabuk']],
    'narandza'   => ['naziv' => 'Narandza',      'k' => ['narandz', 'pomorand']],
    'jagode'     => ['naziv' => 'Jagode',        'k' => ['jagod']],
    'jogurt'     => ['naziv' => 'Jogurt',        'k' => ['jogurt']],
    'riba'       => ['naziv' => 'Riba',          'k' => ['rib', 'losos', 'oslic', 'tuna']],
    'limun'      => ['naziv' => 'Limun',         'k' => ['limun']],
];

// Rijeci koje pocinju kao sastojak, a nisu to (npr. "sirup" nije "sir")
const IZUZECI = ['sirup', 'sirce'];

const RECEPTI = [
    ['id' => 'omlet-sa-sirom', 'naziv' => 'Omlet sa sirom', 'vrijeme' => '10 min',
     'sastojci' => ['jaja', 'sir', 'mlijeko'],
     'koraci' => ['Razmuti 3 jaja sa malo mlijeka i soli.', 'Sipaj u zagrijanu tavu sa malo ulja.', 'Kad se smuti, posipaj sirom, preklopi i sluzi toplo.']],
    ['id' => 'palacinke', 'naziv' => 'Palacinke', 'vrijeme' => '25 min',
     'sastojci' => ['jaja', 'mlijeko', 'brasno'],
     'koraci' => ['Pomijesaj 2 jaja, 2 dl mlijeka i 150 g brasna dok smjesa ne bude glatka.', 'Peci tanke palacinke na tavi sa malo ulja.', 'Sluzi sa dzemom, sirom ili vocem.']],
    ['id' => 'grcka-salata', 'naziv' => 'Grcka salata', 'vrijeme' => '10 min',
     'sastojci' => ['paradajz', 'krastavac', 'sir', 'masline'],
     'koraci' => ['Iseci paradajz i krastavac na vece komade.', 'Dodaj masline i kocke sira.', 'Zacini uljem, solju i origanom.']],
    ['id' => 'saksuka', 'naziv' => 'Saksuka (jaja u paradajzu)', 'vrijeme' => '25 min',
     'sastojci' => ['jaja', 'paradajz', 'paprika', 'luk'],
     'koraci' => ['Propirjaj luk i papriku na ulju.', 'Dodaj isjeckan paradajz i krckaj 10 minuta.', 'Napravi udubljenja, razbij jaja u njih i poklopi dok se ne stegnu.']],
    ['id' => 'testenina-sa-paradajz-sosom', 'naziv' => 'Tjestenina sa paradajz sosom', 'vrijeme' => '20 min',
     'sastojci' => ['tjestenina', 'paradajz', 'luk'],
     'koraci' => ['Skuvaj tjesteninu po uputstvu na pakovanju.', 'Propirjaj luk, dodaj isjeckan paradajz i krckaj 10 minuta.', 'Pomijesaj sos sa tjesteninom.']],
    ['id' => 'pilece-sa-povrcem', 'naziv' => 'Piletina sa povrcem', 'vrijeme' => '30 min',
     'sastojci' => ['piletina', 'paprika', 'luk', 'sargarepa'],
     'koraci' => ['Iseci piletinu na kocke i ispeci na tavi.', 'Dodaj luk, papriku i sargarepu.', 'Dinstaj 15 minuta, zacini po ukusu.']],
    ['id' => 'musaka-od-krompira', 'naziv' => 'Musaka od krompira', 'vrijeme' => '70 min',
     'sastojci' => ['krompir', 'mljeveno', 'luk', 'jaja', 'mlijeko'],
     'koraci' => ['Iseci krompir na kolutove, a mljeveno meso propirjaj sa lukom.', 'Slazi slojeve krompira i mesa u posudu.', 'Prelij mjesavinom jaja i mlijeka i peci oko 45 minuta na 200 C.']],
    ['id' => 'sendvic-sa-sunkom', 'naziv' => 'Sendvic sa sunkom i sirom', 'vrijeme' => '5 min',
     'sastojci' => ['hljeb', 'sunka', 'sir', 'paradajz'],
     'koraci' => ['Preseci hljeb.', 'Slozi sunku, sir i kriske paradajza.', 'Po zelji prepeci na tosteru.']],
    ['id' => 'povrtna-corba', 'naziv' => 'Povrtna corba', 'vrijeme' => '35 min',
     'sastojci' => ['krompir', 'sargarepa', 'luk', 'paprika'],
     'koraci' => ['Iseci svo povrce na kockice.', 'Prokuvaj u litar vode oko 25 minuta.', 'Zacini solju i biberom.']],
    ['id' => 'pirinac-sa-povrcem', 'naziv' => 'Pirinac sa povrcem', 'vrijeme' => '30 min',
     'sastojci' => ['pirinac', 'sargarepa', 'paprika', 'luk'],
     'koraci' => ['Propirjaj luk, sargarepu i papriku.', 'Dodaj pirinac i duplo vise vode.', 'Kuvaj poklopljeno oko 15 minuta.']],
    ['id' => 'vocna-salata', 'naziv' => 'Vocna salata sa jogurtom', 'vrijeme' => '10 min',
     'sastojci' => ['jabuka', 'banana', 'narandza', 'jogurt'],
     'koraci' => ['Iseci voce na komade.', 'Pomijesaj u ciniji.', 'Prelij jogurtom.']],
    ['id' => 'smoothie', 'naziv' => 'Smoothie od banane i jagoda', 'vrijeme' => '5 min',
     'sastojci' => ['banana', 'jagode', 'jogurt'],
     'koraci' => ['Stavi bananu, jagode i jogurt u blender.', 'Izblendaj do glatke teksture.', 'Sluzi hladno.']],
    ['id' => 'riba-sa-krompirom', 'naziv' => 'Riba sa krompirom', 'vrijeme' => '40 min',
     'sastojci' => ['riba', 'krompir', 'limun'],
     'koraci' => ['Skuvaj ili ispeci krompir.', 'Ribu zacini solju i limunom, pa je ispeci u rerni ili na tavi.', 'Sluzi uz krompir i kriske limuna.']],
    ['id' => 'tost-sa-jajima', 'naziv' => 'Tost sa jajima i sirom', 'vrijeme' => '10 min',
     'sastojci' => ['hljeb', 'jaja', 'sir'],
     'koraci' => ['Prepeci hljeb.', 'Ispeci jaja na tavi.', 'Stavi jaja i sir na tost.']],
];

// Da li naziv namirnice odgovara nekom od korijena sastojka
function podudara(string $nazivNamirnice, array $korijeni): bool {
    $rijeci = preg_split('/[^a-z0-9]+/', norm($nazivNamirnice), -1, PREG_SPLIT_NO_EMPTY);
    foreach ($korijeni as $k) {
        foreach ($rijeci as $r) {
            if (strpos($r, $k) === 0 && strlen($r) - strlen($k) <= 3 && !in_array($r, IZUZECI, true)) {
                return true;
            }
        }
    }
    return false;
}

// Za svaki recept izracuna sta imamo u frizideru (samo namirnice kojima nije istekao rok)
function izracunaj(array $dostupne): array {
    $rezultat = [];
    foreach (RECEPTI as $r) {
        $sast = [];
        $imaBroj = 0;
        $uskoroBroj = 0;
        foreach ($r['sastojci'] as $kljuc) {
            $s = SASTOJCI[$kljuc];
            $ima = false;
            $uskoro = false;
            foreach ($dostupne as $n) {
                if (podudara($n['naziv'], $s['k'])) {
                    $ima = true;
                    if ($n['status']['dana'] <= 2) $uskoro = true;   // koristi nesto sto uskoro istice
                }
            }
            $sast[] = ['kljuc' => $kljuc, 'naziv' => $s['naziv'], 'ima' => $ima, 'uskoro' => $uskoro];
            if ($ima) $imaBroj++;
            if ($ima && $uskoro) $uskoroBroj++;
        }
        $ukupno = count($sast);
        $r['sast'] = $sast;
        $r['imaBroj'] = $imaBroj;
        $r['ukupno'] = $ukupno;
        $r['uskoroBroj'] = $uskoroBroj;
        $r['mozeOdmah'] = $imaBroj === $ukupno;
        $r['bodovi'] = ($imaBroj / $ukupno) * 10 + $uskoroBroj * 3;
        $rezultat[] = $r;
    }
    usort($rezultat, fn($a, $b) => $b['bodovi'] <=> $a['bodovi']);
    return $rezultat;
}

// Recepti u kojima se koristi odredjena namirnica (max 3, oni koje je najlakse napraviti prvi)
function receptiZaNamirnicu(array $izracunati, string $nazivNamirnice): array {
    $lista = array_filter($izracunati, function ($r) use ($nazivNamirnice) {
        foreach ($r['sastojci'] as $kljuc) {
            if (podudara($nazivNamirnice, SASTOJCI[$kljuc]['k'])) return true;
        }
        return false;
    });
    usort($lista, fn($a, $b) => ($b['imaBroj'] / $b['ukupno']) <=> ($a['imaBroj'] / $a['ukupno']));
    return array_slice($lista, 0, 3);
}
