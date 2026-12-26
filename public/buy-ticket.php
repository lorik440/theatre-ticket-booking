<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/crypto.php';
require_once __DIR__ . '/../includes/file-tools.php';

// ── Funksionet e procesit të blerjes ────────────────────────────────────

// Ngarko shfaqjen me çmimin pas zbritjes; nëse ka kaluar, shfaq 404.
function performance(int $id): array
{
    $show = sql(
        'SELECT s.*, p.titulli, p.mosha_min, p.kohezgjatja_min
         FROM programi_me_oferta s
         JOIN pjeset p ON p.id = s.pjesa_id
         WHERE s.id = ? AND data_ora > NOW()',
        [$id]
    )->fetch();

    if (!$show) {
        stopPage(404);
    }
    return $show;
}

// Regjistro porosinë në sesion me çmimin aktual (mbron nga ndryshimi i çmimit ndërkohë).
// Ruhen vetëm 10 formularët e fundit aktiv.
function startOrder(array $show): string
{
    $key = bin2hex(random_bytes(16));

    $_SESSION['orders'][$key] = [
        'id'       => (int) $show['id'],
        'price'    => $show['cmimi'],
        'capacity' => $show['totali_ulseve'],
        'time'     => $show['data_ora'],
        'play'     => $show['pjesa_id'],
        'hall'     => $show['salla'],
    ];

    $_SESSION['orders'] = array_slice($_SESSION['orders'], -10, null, true);
    return $key;
}

// Merr çmimin e regjistruar dhe fshi porosinë nga sesioni.
// Kthe null nëse çelësi është i pavlefshëm ose shfaqja ka ndryshuar.
function takeOrder(string $key, array $show): ?string
{
    $order = $_SESSION['orders'][$key] ?? null;
    unset($_SESSION['orders'][$key]);

    if (!$order
        || $order['id']       !== (int) $show['id']
        || $order['capacity'] !== $show['totali_ulseve']
        || $order['time']     !== $show['data_ora']
        || $order['play']     !== $show['pjesa_id']
        || $order['hall']     !== $show['salla']
    ) {
        return null;
    }

    return $order['price'];
}

// Validizo dhe kthe listën e ulëseve të zgjedhura.
function selectedSeats(mixed $input): array
{
    if (!is_array($input) || !$input || count($input) > 10) {
        return [];
    }

    $seats = array_map(fn($n) => number($n, 65535), array_values($input));

    // Nuk duhet të ketë vlera 0 ose ulëse të dyfishta.
    if (in_array(0, $seats, true) || count(array_unique($seats)) !== count($seats)) {
        return [];
    }

    return $seats;
}

// Thirrja e procedurës sp_rezervo_uleset dhe kthe rezultatin OUT.
// Ulëset kalon si CSV (p.sh. "3,7,12") — MariaDB 10.4 nuk mbështet JSON_TABLE.
function reserveSeats(int $userId, int $showId, array $seats, string $price): array
{
    $code = encryptCode(strtoupper(bin2hex(random_bytes(8))));
    $csv  = implode(',', $seats);

    sql(
        'CALL sp_rezervo_uleset(?, ?, ?, ?, ?, @status, @total, @booking)',
        [$userId, $showId, $csv, $price, $code]
    )->closeCursor();

    return sql('SELECT @status AS result, @total AS total, @booking AS booking')->fetch();
}

// ── Logjika e faqes ──────────────────────────────────────────────────────

// Nëse mysafiri klikon "Bli bileta", kujto shfaqjen dhe ridrejto te login.
if (!$user) {
    $_SESSION['next'] = $id;
}
requireUser();

$show = performance($id);

// Kërko datëlindjen para blerjes (nevojitet për kontrollin e moshës).
if (!$user['datelindja']) {
    go('birth-date.php?id=' . $id);
}

// Kontrollo nëse mosha e përdoruesit lejon hyrjen në këtë shfaqje.
if (!oldEnough($user['datelindja'], $show)) {
    go(
        'show-details.php?id=' . $show['pjesa_id'],
        tr('Për këtë shfaqje duhet të kesh mbushur ') . $show['mosha_min'] . tr(' vjeç në datën e shfaqjes.')
    );
}

// Trajto dorëzimin e formularit.
if ($post) {
    $seats = selectedSeats($_POST['seats'] ?? []);
    $price = takeOrder(field('order'), $show);

    if (!$seats) {
        $error = tr('Zgjidh nga 1 deri në 10 bileta.');
    } elseif ($price === null) {
        $error = tr('Formulari ka skaduar. Kontrollo biletat para se të provosh përsëri.');
    } else {
        $out = reserveSeats($user['id'], $id, $seats, $price);

        if ($out['result'] === 'ok') {
            // Shkruaj dëftesën si skedar JSON.
            $prefix  = getenv('THEATRE_DB') === 'skena_qa_61217' ? 'qa-' : '';
            $saved   = appendRecord(
                'receipts/' . $prefix . $out['booking'] . '.txt',
                [$out['booking'], $id, count($seats), $out['total'], date('c'), array_map('seatLabel', $seats)]
            );
            $message = field('method') === 'demo'
                ? tr('Rezervimi u konfirmua. Pagesa u simulua pa tërhequr para.')
                : tr('Rezervimi u konfirmua.');
            go('my-tickets.php', $saved ? $message : tr('Rezervimi u konfirmua, por dëftesa nuk u ruajt.'));
        }

        $error = match ($out['result']) {
            'ulese_zene'                               => tr('Një nga ulëset sapo u rezervua. Zgjidh përsëri.'),
            'ulese_pavlefshme'                         => tr('Kontrollo numrat e ulëseve.'),
            'cmimi_ndryshoi'                           => tr('Çmimi ndryshoi. Kontrollo totalin e ri para konfirmimit.'),
            'nuk_ka_ulese'                             => tr('Nuk ka vende të mjaftueshme.'),
            'shfaqja_ka_kaluar', 'shfaqja_nuk_ekziston' => tr('Orari nuk është i disponueshëm.'),
            default                                    => tr('Rezervimi dështoi. Provo përsëri.'),
        };
    }

    // Ringarko shfaqjen pasi POST, sepse mund të kenë ndryshuar ulëset e lira.
    $show = performance($id);
}

// Ngarko të dhënat për hartën e ulëseve.
$orderKey = startOrder($show);
$free     = $show['ulset_e_lira'];
$busy     = array_flip(array_column(
    rows('SELECT numri FROM uleset_rezervuara WHERE shfaqja_id = ? AND aktive = 1', [$id]),
    'numri'
));
$map = array_chunk(range(1, $show['totali_ulseve']), 10);

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/seat-picker.php';
require __DIR__ . '/../includes/footer.php';
