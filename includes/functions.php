<?php
// Funksione ndihmëse të përdorura në të gjitha faqet.

// Ekzekuto një pyetje SQL me parametra të lidhur dhe kthe PDOStatement-in.
function sql(string $query, array $params = []): PDOStatement
{
    global $pdo;
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt;
}

// Ekzekuto pyetjen dhe kthe të gjitha rreshtat si array.
function rows(string $query, array $params = []): array
{
    $stmt = sql($query, $params);
    $rows = $stmt->fetchAll();
    $stmt->closeCursor();
    return $rows;
}

// Shpëto karakteret HTML para printimit (mbron nga XSS).
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Ridrejto te një faqe tjetër me mesazh opsional (Post/Redirect/Get).
function go(string $path, string $notice = ''): never
{
    $_SESSION['notice'] = $notice;
    header('Location: ' . BASE . $path, true, 303);
    exit;
}

// Shfaq faqen e gabimit (403 ose 404) dhe ndalo ekzekutimin.
function stopPage(int $status): never
{
    http_response_code($status);
    require __DIR__ . "/../public/$status.php";
    exit;
}

// Kthe emrin e muajit në shqip (ose anglisht nëse gjuha është 'en').
function monthName(int $time): string
{
    $months = [
        tr('Janar'), tr('Shkurt'), tr('Mars'),    tr('Prill'),
        tr('Maj'),   tr('Qershor'), tr('Korrik'), tr('Gusht'),
        tr('Shtator'), tr('Tetor'), tr('Nëntor'), tr('Dhjetor'),
    ];
    return $months[date('n', $time) - 1];
}

// Formato datë-orën si "15 Dhjetor 2026 · 19:30".
function when(string $date): string
{
    $time = strtotime($date);
    return date('j ', $time) . monthName($time) . date(' Y · H:i', $time);
}

// Kthe URL-në e posterit të pjesës; nëse nuk ka foto, përdor artin zëvendësues.
function poster(array $play): string
{
    if ($play['posteri']) {
        return BASE . 'uploads/posters/' . rawurlencode(basename($play['posteri']));
    }

    // Harta e titujve te skedarët e artit zëvendësues.
    // Vlerat janë emrat e skedarëve pa shtesë; shtesa varet nga formati i disponueshëm.
    $art = [
        'Hamleti'              => 'crown',
        'Shkaba'               => 'bird',
        'Liqeni i Mjellmave'   => 'swan',
        'Rigoleto'             => 'mask',
        'Matilda'              => 'matilda',
        'Mamma Mia!'           => 'mamma',
        'The Lion King'        => 'lion',
        'Wicked'               => 'wicked',
        'Les Misérables'       => 'les',
        'Kurthi i miut'        => 'mouse',
        'Dëshmitari i akuzës'  => 'witness',
    ];

    // Skedarët që ekzistojnë si PNG (jo JPEG).
    $isPng = ['bird', 'les'];

    // Skedarët që ekzistojnë vetëm si SVG (nuk ka JPEG/PNG).
    $svgOnly = ['crown', 'swan', 'mask'];

    $key = $art[$play['titulli']] ?? null;

    if (!$key) {
        return BASE . 'assets/art/mask.svg';
    }

    if (in_array($key, $svgOnly, true)) {
        return BASE . 'assets/art/' . $key . '.svg';
    }

    $ext = in_array($key, $isPng, true) ? '.png' : '.jpeg';
    return BASE . 'assets/art/' . $key . $ext;
}

// Kthe etiketën e ulëses, p.sh. 1 → "A1", 11 → "B1".
function seatLabel(int $n): string
{
    $row  = intdiv($n - 1, 10) + 1;
    $name = '';
    while ($row > 0) {
        $row--;
        $name = chr(65 + $row % 26) . $name;
        $row  = intdiv($row, 26);
    }
    return $name . (($n - 1) % 10 + 1);
}

// Kthe etiketën e moshës minimale, p.sh. 14 → "14+", 0 → "Të gjitha moshat".
function ageLabel(?int $age): string
{
    if ($age === null) {
        return tr('Mosha e papërcaktuar');
    }
    return $age ? $age . '+' : tr('Të gjitha moshat');
}

// Formato orarin si "15 Dhjetor · 19:30–21:30".
function schedule(string $date, int $minutes): string
{
    $start = new DateTimeImmutable($date);
    $end   = $start->modify('+' . $minutes . ' minutes');
    $endStr = $start->format('Ymd') === $end->format('Ymd')
        ? $end->format('H:i')
        : when($end->format('Y-m-d H:i:s'));
    return when($date) . '–' . $endStr;
}

// Kthe të gjitha shfaqjet e ardhshme me të dhënat e pjesës dhe vlerësimet.
function upcoming(): array
{
    return rows(
        'SELECT s.*, p.titulli, p.pershkrimi, p.zhanri, p.posteri,
                p.kohezgjatja_min, p.mosha_min,
                r.average, r.reviews
         FROM programi_me_oferta s
         JOIN pjeset p ON p.id = s.pjesa_id
         LEFT JOIN (
             SELECT pjesa_id,
                    ROUND(AVG(yje), 1) AS average,
                    COUNT(*) AS reviews
             FROM vleresimet
             WHERE publik = 1
             GROUP BY pjesa_id
         ) r ON r.pjesa_id = p.id
         WHERE s.data_ora > NOW()
         ORDER BY s.data_ora'
    );
}

// Ndërto etiketën e çmimit me çmimin e vjetër të fshirë nëse ka zbritje.
function priceLabel(array $show): string
{
    if (!$show['ulset_e_lira']) {
        return tr('Shitur');
    }
    $old = $show['zbritja']
        ? '<del>' . e($show['cmimi_baze']) . ' €</del> '
        : '';
    return $old . e($show['cmimi']) . ' €';
}
