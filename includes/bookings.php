<?php
// Shfaq listën e rezervimeve dhe trajton anulimin.
// Ndrysho variablin $all para include-it për të shfaqur të gjitha rezervimet (admin).

require_once __DIR__ . '/crypto.php';

// Trajto anulimin e rezervimit (POST).
if ($post) {
    $bookingId = number(field('booking'));
    if (!$bookingId) {
        stopPage(404);
    }

    // Nëse jemi në pamjen e adminit ($all është e vendosur), kalon user_id = 0.
    // PHP duhet të ketë verifikuar rolin e adminit para include-it.
    $userId = isset($all) ? 0 : $user['id'];

    sql('CALL sp_anulo_rezervimin(?, ?, @status)', [$bookingId, $userId])->closeCursor();
    $status = sql('SELECT @status')->fetchColumn();

    $message = match ($status) {
        'ok'                     => tr('Rezervimi u anulua.'),
        'tashme_anuluar'         => tr('Rezervimi është anuluar më parë.'),
        'shfaqja_ka_kaluar'      => tr('Shfaqja ka kaluar.'),
        'nuk_lejohet'            => tr('Nuk ke leje për anulim.'),
        'rezervimi_nuk_ekziston' => tr('Rezervimi nuk u gjet.'),
        default                  => tr('Anulimi dështoi.'),
    };

    go(isset($all) ? 'admin/bookings-list.php' : 'my-tickets.php', $message);
}

// Ngarko listën e rezervimeve.
if (isset($all)) {
    // Administratori sheh të gjitha rezervimet.
    $list = rows(
        'SELECT r.*, u.email, s.data_ora, s.salla, p.titulli
         FROM rezervimet r
         JOIN perdoruesit u ON u.id = r.perdoruesi_id
         JOIN shfaqjet    s ON s.id = r.shfaqja_id
         JOIN pjeset      p ON p.id = s.pjesa_id
         ORDER BY r.id DESC'
    );
} else {
    // Përdoruesi sheh vetëm rezervimet e tij.
    $list = rows('CALL sp_rezervimet_e_perdoruesit(?)', [$user['id']]);
}

// Ngarko ulëset e rezervuara për të gjitha biletat me një pyetje të vetme.
$placesByBooking = [];
if ($list) {
    $query  = 'SELECT u.rezervimi_id, u.numri, u.vip
               FROM uleset_rezervuara u
               JOIN rezervimet r ON r.id = u.rezervimi_id';
    $params = [];

    if (!isset($all)) {
        $query   .= ' WHERE r.perdoruesi_id = ?';
        $params[] = $user['id'];
    }

    $query .= ' ORDER BY u.rezervimi_id, u.numri';

    foreach (rows($query, $params) as $seat) {
        $label = seatLabel($seat['numri']) . ($seat['vip'] ? ' VIP' : '');
        $placesByBooking[$seat['rezervimi_id']][] = $label;
    }
}

require __DIR__ . '/header.php';
?>
<h1><?= e($title) ?></h1>

<?php if (!$list): ?>
    <p><?= tr('Nuk ka rezervime.') ?></p>
<?php endif ?>

<?php foreach ($list as $item): ?>
<article class="ticket">
    <div>
        <small>#<?= $item['id'] ?> · <?= e(tr($item['statusi'])) ?></small>
        <h3><?= e(tr($item['titulli'])) ?></h3>
        <p><?= when($item['data_ora']) ?> · <?= e(tr($item['salla'])) ?></p>

        <?php $places = $placesByBooking[$item['id']] ?? [] ?>
        <?php if ($places): ?>
            <p><?= tr('Ulëset ·') ?> <?= e(implode(', ', $places)) ?></p>
        <?php endif ?>

        <p>
            <?= tr('Sasia ·') ?> <?= $item['sasia'] ?>
            &nbsp; <?= tr('Totali ·') ?> <?= $item['totali'] ?> €
        </p>

        <!-- Admini sheh emailin; përdoruesi sheh kodin e deshifruar të biletës. -->
        <b><?= e(array_key_exists('email', $item) ? $item['email'] : decryptCode($item['kodi_biletes'])) ?></b>

        <?php if ($item['statusi'] === 'konfirmuar' && strtotime($item['data_ora']) > time()): ?>
        <details>
            <summary><?= tr('Anulo rezervimin') ?></summary>
            <form method="post">
                <?php token() ?>
                <button name="booking" value="<?= $item['id'] ?>">
                    <?= tr('Konfirmo anulimin') ?>
                </button>
            </form>
        </details>
        <?php endif ?>
    </div>

    <?php if (!isset($all) && $item['statusi'] === 'konfirmuar'): ?>
    <figure class="ticket-qr">
        <img src="<?= BASE ?>assets/art/ticket-demo.svg" width="140" height="140" alt="">
        <figcaption><?= tr('QR demonstrues · Nuk skanohet') ?></figcaption>
    </figure>
    <?php endif ?>
</article>
<?php endforeach ?>

<?php require __DIR__ . '/footer.php'; ?>
