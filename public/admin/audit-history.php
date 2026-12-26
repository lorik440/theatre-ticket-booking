<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

requireAdmin();

$title = tr('Historiku i rezervimeve');

require __DIR__ . '/../../includes/header.php';
?>

<h2><?= tr('Historiku i rezervimeve') ?></h2>

<?php
$actionLabels = [
    'INSERT' => tr('Krijim'),
    'UPDATE' => tr('Ndryshim'),
    'DELETE' => tr('Fshirje'),
];

foreach (rows('SELECT * FROM auditi_rezervimeve ORDER BY id DESC') as $row):
?>
<article>
    #<?= $row['rezervimi_id'] ?> ·
    <?= $actionLabels[$row['veprimi']] ?> ·
    <?= when($row['data_ndryshimit']) ?>
    <p>
        <?= tr('Statusi ·') ?>
        <?= e(tr($row['statusi_i_vjeter'] ?? '—')) ?> → <?= e(tr($row['statusi_i_ri'] ?? '—')) ?>
        <br>
        <?= tr('Sasia ·') ?> <?= $row['sasia_e_vjeter'] ?? '—' ?> → <?= $row['sasia_e_re'] ?? '—' ?>
    </p>
</article>
<?php endforeach ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
