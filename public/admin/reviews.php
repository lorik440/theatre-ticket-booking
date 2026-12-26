<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

requireAdmin();

$title = tr('Vlerësimet');

if ($post) {
    $keys   = [number(field('play')), number(field('author'))];
    $action = field('action');

    if ($action === 'delete') {
        sql('DELETE FROM vleresimet WHERE pjesa_id = ? AND perdoruesi_id = ?', $keys);
    } elseif (in_array($action, ['hide', 'publish'], true)) {
        // data_ndryshimit = data_ndryshimit e mbron nga ndryshimi i timestamps gjatë moderimit.
        sql(
            'UPDATE vleresimet
             SET publik = ?, data_ndryshimit = data_ndryshimit
             WHERE pjesa_id = ? AND perdoruesi_id = ?',
            [(int) ($action === 'publish'), ...$keys]
        );
    } else {
        stopPage(403);
    }

    go('admin/reviews.php', tr('Lista e vlerësimeve u përditësua.'));
}

$filter  = field('status', $_GET);
$reviews = rows(
    "SELECT v.*, p.titulli, u.emri_plote
     FROM vleresimet v
     JOIN pjeset      p ON p.id = v.pjesa_id
     JOIN perdoruesit u ON u.id = v.perdoruesi_id
     WHERE ? = '' OR v.publik = ?
     ORDER BY v.data_ndryshimit DESC",
    [$filter, $filter]
);

require __DIR__ . '/../../includes/header.php';
?>

<h2><?= tr('Vlerësimet e publikut') ?></h2>
<p><?= tr('Vlerësimet e fshehura përjashtohen nga mesatarja publike.') ?></p>

<!-- Filtrat e shpejtë -->
<?php foreach (['' => tr('Të gjitha'), 1 => tr('Publike'), 0 => tr('Të fshehura')] as $value => $label): ?>
<a class="chip" href="?status=<?= $value ?>"><?= $label ?></a>
<?php endforeach ?>

<?php if (!$reviews): ?>
<p><?= tr('Nuk ka vlerësime në këtë listë.') ?></p>
<?php endif ?>

<?php foreach ($reviews as $item): ?>
<article class="manage">
    <small><?= $item['publik'] ? tr('Publik') : tr('I fshehur') ?> · <?= when($item['data_ndryshimit']) ?></small>
    <h3><?= e(tr($item['titulli'])) ?></h3>
    <b><?= str_repeat('★', $item['yje']) ?></b> · <?= e($item['emri_plote']) ?>
    <p><?= nl2br(e($item['komenti'])) ?></p>

    <form method="post">
        <?php token() ?>
        <input type="hidden" name="author" value="<?= $item['perdoruesi_id'] ?>">
        <input type="hidden" name="play"   value="<?= $item['pjesa_id'] ?>">

        <button name="action" value="<?= $item['publik'] ? 'hide' : 'publish' ?>">
            <?= $item['publik'] ? tr('Fshih') : tr('Publiko sërish') ?>
        </button>

        <details>
            <summary><?= tr('Fshi përgjithmonë') ?></summary>
            <button name="action" value="delete"><?= tr('Konfirmo fshirjen') ?></button>
        </details>
    </form>
</article>
<?php endforeach ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
