<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/scheduling.php';
require_once __DIR__ . '/../../includes/file-tools.php';

requireAdmin();

// Ngarko pjesën nëse është dhënë ?id=N.
$play = $id ? sql('SELECT * FROM pjeset WHERE id = ?', [$id])->fetch() : [];
if ($id && !$play) {
    stopPage(404);
}

if ($post) {
    // Fshi pjesën (vetëm nëse nuk ka orare të lidhura).
    if (field('delete')) {
        $deleted = sql(
            'DELETE FROM pjeset WHERE id = ? AND NOT EXISTS (SELECT 1 FROM shfaqjet WHERE pjesa_id = ?)',
            [$id, $id]
        )->rowCount();
        go('admin/shows-manage.php', $deleted
            ? tr('Pjesa u fshi.')
            : tr('Hiq oraret e lidhura fillimisht.')
        );
    }

    // Validizo dhe ruaj pjesën.
    $name        = field('name');
    $genre       = field('genre');
    $description = field('description');
    $age         = filter_var(
        field('age') ?: '0',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 18]]
    );
    $minutes = number(field('minutes'), 65535);

    if (!$minutes || $age === false || !validText($genre, 50) || !validText($name, 150) || !validText($description, 5000)) {
        $error = tr('Kontrollo fushat.');
    } elseif (sql('SELECT id FROM pjeset WHERE titulli = ? AND id <> ?', [$name, $id])->fetch()) {
        $error = tr('Titulli ekziston.');
    } elseif ($id && $minutes > $play['kohezgjatja_min'] && durationConflict($id, $minutes)) {
        $error = tr('Salla është e zënë në këtë orar.');
    } elseif (($poster = uploadPoster($_FILES['poster'] ?? ['error' => UPLOAD_ERR_NO_FILE])) === false) {
        $error = tr('Lejohet vetëm JPG ose PNG deri në 2 MB.');
    } else {
        $values = [$name, $genre, $description, $minutes, $age, $poster ?? $play['posteri'] ?? null];
        if ($id) {
            sql(
                'UPDATE pjeset SET titulli = ?, zhanri = ?, pershkrimi = ?, kohezgjatja_min = ?, mosha_min = ?, posteri = ? WHERE id = ?',
                [...$values, $id]
            );
        } else {
            sql(
                'INSERT INTO pjeset (titulli, zhanri, pershkrimi, kohezgjatja_min, mosha_min, posteri) VALUES (?, ?, ?, ?, ?, ?)',
                $values
            );
        }
        go('admin/shows-manage.php', tr('Pjesa u ruajt.'));
    }
}

require __DIR__ . '/../../includes/header.php';
?>

<h2><?= tr('Pjesët ·') ?> <a href="new-show.php"><?= tr('Shto shfaqje') ?></a></h2>
<p>
    <?= tr('Zgjidh një pjesë për redaktim ose') ?>
    <a href="shows-manage.php"><?= tr('shto vetëm pjesën pa orar') ?></a>.
</p>

<?php foreach (rows('SELECT * FROM pjeset ORDER BY titulli') as $row): ?>
<a class="chip" href="?id=<?= $row['id'] ?>"><?= e($row['titulli']) ?> ↗</a>
<?php endforeach ?>

<form class="panel" method="post" enctype="multipart/form-data">
    <?php token() ?>

    <label>
        <?= tr('Titulli') ?>
        <input name="name" required value="<?= e($play['titulli'] ?? '') ?>">
    </label>
    <label>
        <?= tr('Zhanri') ?>
        <input name="genre" required value="<?= e($play['zhanri'] ?? '') ?>">
    </label>
    <label>
        <?= tr('Përshkrimi') ?>
        <textarea required name="description"><?= e($play['pershkrimi'] ?? '') ?></textarea>
    </label>
    <label>
        <?= tr('Mosha minimale (0 për të gjithë)') ?>
        <input type="number" name="age" required min="0" max="18"
               value="<?= e($play['mosha_min'] ?? 0) ?>">
    </label>
    <label>
        <?= tr('Minuta') ?>
        <input type="number" min="1" required name="minutes"
               value="<?= $play['kohezgjatja_min'] ?? '' ?>">
    </label>
    <label>
        <?= tr('Poster · JPG/PNG deri 2 MB') ?>
        <input type="file" name="poster" accept="image/jpeg,image/png">
    </label>

    <button><?= tr('Ruaj pjesën') ?></button>

    <?php if ($id): ?>
    <details>
        <summary><?= tr('Fshi pjesën') ?></summary>
        <button name="delete" value="1" formnovalidate><?= tr('Konfirmo fshirjen') ?></button>
    </details>
    <?php endif ?>
</form>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
