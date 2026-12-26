<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

requireAdmin();

if ($post) {
    $percent = filter_var(
        field('discount'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 90]]
    );
    $price = sql('SELECT cmimi FROM shfaqjet WHERE id = ? AND data_ora > NOW()', [$id])->fetchColumn();

    if ($percent === false || !$price || round($price * (100 - $percent) / 100, 2) <= 0) {
        $error = tr('Zgjidh një orar të ardhshëm dhe zbritje nga 0 deri në 90%.');
    } else {
        if ($percent) {
            sql(
                'INSERT INTO ofertat (shfaqja_id, zbritja) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE zbritja = VALUES(zbritja)',
                [$id, $percent]
            );
        } else {
            // Zbritje 0 → fshi ofertën.
            sql('DELETE FROM ofertat WHERE shfaqja_id = ?', [$id]);
        }
        go('admin/offers.php', tr('Oferta u përditësua.'));
    }
}

require __DIR__ . '/../../includes/header.php';
?>

<h1><?= tr('Ofertat') ?></h1>
<p><?= tr('Vendos 0 për ta hequr zbritjen. Oferta vlen për orarin e zgjedhur deri në fillimin e shfaqjes.') ?></p>

<?php foreach (upcoming() as $show): ?>
<form method="post" action="?id=<?= $show['id'] ?>" class="search">
    <?php token() ?>
    <strong><?= e(tr($show['titulli'])) ?> · <?= when($show['data_ora']) ?></strong>
    <span><?= priceLabel($show) ?></span>
    <input aria-label="<?= tr('Zbritja në përqindje') ?>"
           name="discount" type="number" min="0" max="90"
           value="<?= $show['zbritja'] ?>" required>
    <button><?= tr('Ruaj %') ?></button>
</form>
<?php endforeach ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
