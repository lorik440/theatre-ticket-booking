<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/scheduling.php';

requireAdmin();

// Ngarko orarin nëse është dhënë ?id=N.
$show = $id ? sql('SELECT * FROM shfaqjet WHERE id = ?', [$id])->fetch() : [];
if ($id && !$show) {
    stopPage(404);
}

if ($post) {
    // Oraret me rezervime nuk mund të fshihen (ruhen për historik).
    $guard = ' WHERE id = ? AND NOT EXISTS (SELECT 1 FROM rezervimet WHERE shfaqja_id = ?)';

    // Fshi orarin (vetëm nëse nuk ka rezervime).
    if (field('delete')) {
        $deleted = sql('DELETE FROM shfaqjet' . $guard, [$id, $id])->rowCount();
        go('admin/performances-manage.php', $deleted
            ? tr('Orari u fshi.')
            : tr('Orari ka rezervime.')
        );
    }

    $play     = number(field('play'));
    $hall     = field('hall');
    $date     = futureDate(field('date'));
    $price    = str_replace(',', '.', field('price'));
    $minutes  = sql('SELECT kohezgjatja_min FROM pjeset WHERE id = ?', [$play])->fetchColumn();
    $discount = sql('SELECT zbritja FROM ofertat WHERE shfaqja_id = ?', [$id])->fetchColumn() ?: 0;
    $size     = number(field('size'), 65535);

    if (!$size || !validText($hall, 80) || !$date
        || !preg_match('/^\d{1,6}(\.\d{1,2})?$/D', $price)
        || $price <= 0
        || !$minutes
        || round($price * (100 - $discount) / 100, 2) <= 0
    ) {
        $error = tr('Kontrollo pjesën, sallën, datën e ardhshme, çmimin dhe kapacitetin.');
    } elseif (hallBusy($hall, $date, $minutes, $id)) {
        $error = tr('Salla është e zënë në këtë orar.');
    } else {
        $args = [$play, $hall, $date->format('Y-m-d H:i:s'), $price, $size];

        if ($id) {
            // Gjatë redaktimit, ulëset e lira = kapaciteti i ri - biletat tashmë të shitura.
            // Kjo mbron nga rikthimi i vendeve të rezervuara si të lira.
            $sold = (int) sql(
                "SELECT COALESCE(SUM(sasia), 0) FROM rezervimet WHERE shfaqja_id = ? AND statusi = 'konfirmuar'",
                [$id]
            )->fetchColumn();
            $free = max(0, $size - $sold);

            $changed = sql(
                'UPDATE shfaqjet
                 SET pjesa_id = ?, salla = ?, data_ora = ?, cmimi = ?, totali_ulseve = ?, ulset_e_lira = ?' . $guard,
                [...$args, $free, $id, $id]
            )->rowCount();
        } else {
            // Krijim i ri: të gjitha vendet janë të lira.
            $changed = sql(
                'INSERT INTO shfaqjet (pjesa_id, salla, data_ora, cmimi, totali_ulseve, ulset_e_lira)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [...$args, $size]
            )->rowCount();
        }

        go('admin/performances-manage.php', $changed
            ? tr('Orari u ruajt.')
            : tr('Pa ndryshime. Oraret me rezervime janë të mbrojtura.')
        );
    }
}

require __DIR__ . '/../../includes/header.php';
?>

<h2><?= tr('Oraret ·') ?> <a href="performances-manage.php"><?= tr('Shto orar') ?></a></h2>

<?php foreach (rows('SELECT s.*, p.titulli FROM shfaqjet s JOIN pjeset p ON p.id = s.pjesa_id ORDER BY data_ora DESC') as $row): ?>
<a class="chip" href="?id=<?= $row['id'] ?>">
    <?= e(tr($row['titulli'])) ?> · <?= when($row['data_ora']) ?>
</a>
<?php endforeach ?>

<form class="panel" method="post">
    <?php token() ?>

    <label>
        <?= tr('Pjesa') ?>
        <select name="play">
            <?php foreach (rows('SELECT * FROM pjeset') as $row): ?>
            <option value="<?= $row['id'] ?>"
                <?= ($show['pjesa_id'] ?? 0) == $row['id'] ? 'selected' : '' ?>>
                <?= e(tr($row['titulli'])) ?>
            </option>
            <?php endforeach ?>
        </select>
    </label>
    <label>
        <?= tr('Salla') ?>
        <input name="hall" required value="<?= e($show['salla'] ?? '') ?>">
    </label>
    <label>
        <?= tr('Data') ?>
        <input name="date" type="datetime-local" required
               value="<?= $id ? date('Y-m-d\TH:i', strtotime($show['data_ora'])) : '' ?>">
    </label>
    <label>
        <?= tr('Çmimi (€)') ?>
        <input type="number" step=".01" min=".01" name="price" required
               value="<?= $show['cmimi'] ?? '' ?>">
    </label>
    <label>
        <?= tr('Kapaciteti') ?>
        <input type="number" min="1" name="size" required
               value="<?= $show['totali_ulseve'] ?? '' ?>">
    </label>

    <button><?= tr('Ruaj orarin') ?></button>

    <?php if ($id): ?>
    <details>
        <summary><?= tr('Fshi orarin') ?></summary>
        <button name="delete" value="1" formnovalidate><?= tr('Konfirmo fshirjen') ?></button>
    </details>
    <?php endif ?>
</form>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
