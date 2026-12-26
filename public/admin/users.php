<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

requireAdmin();

$title = tr('Përdoruesit');

if ($post) {
    $action = field('action');

    if (!in_array($action, ['enable', 'disable'], true)) {
        stopPage(403);
    }

    $changed = sql(
        "UPDATE perdoruesit SET aktiv = ? WHERE id = ? AND roli = 'perdorues'",
        [(int) ($action === 'enable'), number(field('account'))]
    )->rowCount();

    go('admin/users.php', $changed
        ? tr('Statusi i llogarisë u përditësua.')
        : tr('Nuk pati ndryshime.')
    );
}

$q    = field('q', $_GET);
$term = '%' . $q . '%';

$users = rows(
    'SELECT id, emri_plote, emri_perdoruesit, email, aktiv, roli, data_krijimit
     FROM perdoruesit
     WHERE emri_plote LIKE ? OR email LIKE ? OR emri_perdoruesit LIKE ?
     ORDER BY id DESC',
    [$term, $term, $term]
);

require __DIR__ . '/../../includes/header.php';
?>

<h2><?= tr('Përdoruesit') ?></h2>
<p><?= tr('Çaktivizimi bllokon hyrjen dhe ruan rezervimet, biletat dhe vlerësimet.') ?></p>

<form class="lookup">
    <input name="q"
           aria-label="<?= tr('Kërko përdorues') ?>"
           placeholder="<?= tr('Emri, përdoruesi ose emaili') ?>"
           value="<?= e($q) ?>">
    <button><?= tr('Kërko') ?></button>
</form>

<?php if (!$users): ?>
<p><?= tr('Nuk u gjet asnjë llogari.') ?></p>
<?php endif ?>

<?php foreach ($users as $account): ?>
<article class="line manage">
    <div>
        <small>
            <?= $account['roli'] === 'admin' ? tr('Administrator') : tr('Përdorues') ?>
            · <?= $account['aktiv'] ? tr('Aktiv') : tr('Joaktiv') ?>
        </small>
        <h3><?= e($account['emri_plote']) ?></h3>
        <?= e($account['emri_perdoruesit'] ?? '—') ?> · <?= e($account['email']) ?>
        <p><?= tr('Regjistruar më') ?> <?= when($account['data_krijimit']) ?></p>
    </div>

    <?php if ($account['roli'] === 'perdorues'): ?>
    <form method="post">
        <?php token() ?>
        <input type="hidden" name="account" value="<?= $account['id'] ?>">
        <button name="action" value="<?= $account['aktiv'] ? 'disable' : 'enable' ?>">
            <?= $account['aktiv'] ? tr('Çaktivizo') : tr('Aktivizo') ?>
        </button>
    </form>
    <?php endif ?>
</article>
<?php endforeach ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
