<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$title = tr('Programi');
$q     = field('q', $_GET);
$genre = field('genre', $_GET);
$date  = field('date', $_GET);

// Grupo shfaqjet sipas muajit, duke zbatuar filtrat e kërkimit.
$groups = [];
foreach (upcoming() as $play) {
    // Filtro sipas zhanrit.
    if ($genre && $genre !== $play['zhanri']) {
        continue;
    }
    // Filtro sipas datës.
    if ($date && $date !== substr($play['data_ora'], 0, 10)) {
        continue;
    }
    // Filtro sipas titullit (kërkon në shqip dhe anglisht).
    if (mb_stripos($play['titulli'], $q) === false
            && mb_stripos(tr($play['titulli']), $q) === false) {
        continue;
    }

    $time = strtotime($play['data_ora']);
    $groups[monthName($time) . date(' Y', $time)][] = $play;
}

require __DIR__ . '/../includes/header.php';
?>

<h1><?= tr('Programi') ?></h1>

<?php require __DIR__ . '/../includes/search.php'; ?>

<?php if (!$groups) $groups[tr('Rezultatet')] = []; ?>

<?php foreach ($groups as $month => $shows): ?>
<h2><?= e($month) ?></h2>
<?php require __DIR__ . '/../includes/cards.php'; ?>
<?php endforeach ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
