<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

requireAdmin();

$title = tr('Paneli i administrimit');

// Statistika të shitjeve (vetëm rezervimet e konfirmuara).
$sales = sql(
    "SELECT COUNT(*) AS bookings,
            COALESCE(SUM(sasia), 0) AS tickets,
            COALESCE(SUM(totali), 0) AS revenue
     FROM rezervimet
     WHERE statusi = 'konfirmuar'"
)->fetch();

// Statistika të llogarive të përdoruesve (pa administratorët).
$accounts = sql(
    "SELECT COUNT(*) AS total,
            COUNT(CASE WHEN aktiv = 1 THEN 1 END) AS active
     FROM perdoruesit
     WHERE roli = 'perdorues'"
)->fetch();

// Statistika të vlerësimeve.
$ratings = sql(
    'SELECT COUNT(*) AS total,
            COUNT(CASE WHEN publik = 0 THEN 1 END) AS hidden
     FROM vleresimet'
)->fetch();

// Pesë pjesët me më shumë bileta të shitura.
$ranking = rows(
    "SELECT p.titulli, SUM(r.sasia) AS tickets, SUM(r.totali) AS revenue
     FROM rezervimet r
     JOIN shfaqjet s ON r.shfaqja_id = s.id
     JOIN pjeset   p ON p.id = s.pjesa_id
     WHERE r.statusi = 'konfirmuar'
     GROUP BY p.id, p.titulli
     ORDER BY tickets DESC, revenue DESC
     LIMIT 5"
);

require __DIR__ . '/../../includes/header.php';
?>

<small><?= tr('Administrimi ·') ?> <?= date('d.m.Y') ?></small>
<div class="line">
    <h2><?= tr('Pasqyra e teatrit') ?></h2>
    <a class="btn" href="new-show.php"><?= tr('+ Shto shfaqje') ?></a>
</div>
<p><?= tr('Gjithë periudha · Shitjet përfshijnë vetëm rezervimet e konfirmuara. Të hyrat janë vlera e biletave pas zbritjeve, pa pagesa bankare.') ?></p>

<div class="metrics">
    <a href="bookings-list.php">
        <?= tr('Bileta të shitura') ?>
        <strong><?= $sales['tickets'] ?></strong>
        <?= $sales['bookings'] ?> <?= tr('rezervime ↗') ?>
    </a>
    <a href="bookings-list.php">
        <?= tr('Të hyrat') ?>
        <strong><?= number_format($sales['revenue'], 2) ?> €</strong>
        <?= tr('Shiko rezervimet ↗') ?>
    </a>
    <a href="users.php">
        <?= tr('Përdorues pa administratorët') ?>
        <strong><?= $accounts['total'] ?></strong>
        <?= $accounts['active'] ?> <?= tr('aktivë ↗') ?>
    </a>
    <a href="reviews.php">
        <?= tr('Vlerësime') ?>
        <strong><?= $ratings['total'] ?></strong>
        <?= $ratings['hidden'] ?> <?= tr('të fshehura ↗') ?>
    </a>
</div>

<article>
    <h3><?= tr('Pjesët më të shitura') ?></h3>
    <?php if (!$ranking): ?>
    <p><?= tr('Ende nuk ka bileta të shitura. Këtu do të shfaqen pesë pjesët me më shumë bileta.') ?></p>
    <?php endif ?>

    <?php foreach ($ranking as $row): ?>
    <div class="line sales">
        <strong><?= e(tr($row['titulli'])) ?></strong>
        <meter aria-label="<?= tr('Bileta të shitura') ?>"
               min="0" max="<?= $ranking[0]['tickets'] ?>" value="<?= $row['tickets'] ?>">
        </meter>
        <span><?= $row['tickets'] ?> <?= tr('bileta ·') ?> <?= number_format($row['revenue'], 2) ?> €</span>
    </div>
    <?php endforeach ?>
</article>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
