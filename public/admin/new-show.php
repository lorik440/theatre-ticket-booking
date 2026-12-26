<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/scheduling.php';
require_once __DIR__ . '/../../includes/file-tools.php';

requireAdmin();

$title = tr('Shto shfaqje');

if ($post) {
    $name        = field('name');
    $genre       = field('genre');
    $description = field('description');
    $age         = filter_var(
        field('age') ?: '0',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 18]]
    );
    $minutes  = number(field('minutes'), 65535);
    $hall     = field('hall');
    $size     = number(field('size'), 65535);
    $price    = str_replace(',', '.', field('price'));
    $discount = filter_var(
        field('discount') ?: '0',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 90]]
    );
    $date = futureDate(field('date'));

    // Validizo fushat e pjesës.
    if (!validText($name, 150) || !validText($genre, 50) || !validText($description, 5000) || !$minutes || $age === false) {
        $error = tr('Plotëso titullin, zhanrin, përshkrimin dhe kohëzgjatjen.');
    } elseif (!validText($hall, 80) || !$size) {
        $error = tr('Kontrollo sallën dhe numrin e ulëseve.');
    } elseif (!$date) {
        $error = tr('Zgjidh një datë dhe orë në të ardhmen.');
    } elseif (!preg_match('/^\d{1,6}(\.\d{1,2})?$/D', $price) || $price <= 0 || $discount === false || round($price * (100 - $discount) / 100, 2) <= 0) {
        $error = tr('Kontrollo çmimin dhe zbritjen. Çmimi përfundimtar duhet të jetë pozitiv.');
    } elseif (sql('SELECT id FROM pjeset WHERE titulli = ?', [$name])->fetch()) {
        $error = tr('Kjo pjesë ekziston. Për një datë tjetër përdor menunë Oraret.');
    } elseif (hallBusy($hall, $date, $minutes)) {
        $error = tr('Salla është e zënë në këtë orar.');
    } elseif (!($poster = uploadPoster($_FILES['poster'] ?? ['error' => UPLOAD_ERR_NO_FILE]))) {
        $error = tr('Zgjidh një foto JPG ose PNG deri në 2 MB.');
    } else {
        // Ruaj pjesën, orarin dhe ofertën në një transaksion.
        try {
            $pdo->beginTransaction();

            sql(
                'INSERT INTO pjeset (titulli, zhanri, pershkrimi, kohezgjatja_min, mosha_min, posteri)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$name, $genre, $description, $minutes, $age, $poster]
            );
            $playId = $pdo->lastInsertId();

            sql(
                'INSERT INTO shfaqjet (pjesa_id, salla, data_ora, cmimi, totali_ulseve, ulset_e_lira)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$playId, $hall, $date->format('Y-m-d H:i:s'), $price, $size, $size]
            );
            $showId = $pdo->lastInsertId();

            if ($discount) {
                sql('INSERT INTO ofertat (shfaqja_id, zbritja) VALUES (?, ?)', [$showId, $discount]);
            }

            $pdo->commit();
            go('show-details.php?id=' . $playId, tr('Shfaqja u publikua. Kjo është pamja për vizitorët.'));

        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            unlink(__DIR__ . '/../uploads/posters/' . $poster);
            error_log((string) $ex);
            $error = tr('Shfaqja nuk u ruajt. Kontrollo të dhënat dhe zgjidh përsëri foton.');
        }
    }
}

require __DIR__ . '/../../includes/header.php';
?>

<small><?= tr('Administrimi · Programi') ?></small>
<h2><?= tr('Shto shfaqje') ?></h2>
<p>
    <?= tr('Për një pjesë ekzistuese') ?>
    <a href="performances-manage.php"><?= tr('shto vetëm orarin') ?></a>.
</p>

<form class="publish" method="post" enctype="multipart/form-data">
    <?php token() ?>

    <section>
        <h3><?= tr('Informacioni i pjesës') ?></h3>

        <label>
            <?= tr('Titulli') ?>
            <input name="name" required maxlength="150" value="<?= e(field('name')) ?>">
        </label>

        <div class="pair">
            <label>
                <?= tr('Zhanri') ?>
                <input name="genre" list="genres" required maxlength="50"
                       placeholder="<?= tr('Zgjidh ose shkruaj') ?>"
                       value="<?= e(field('genre')) ?>">
                <datalist id="genres">
                    <?php foreach (rows('SELECT DISTINCT zhanri FROM pjeset ORDER BY zhanri') as $row): ?>
                    <option value="<?= e($row['zhanri']) ?>"></option>
                    <?php endforeach ?>
                </datalist>
            </label>
            <label>
                <?= tr('Mosha minimale (0 për të gjithë)') ?>
                <input type="number" name="age" required min="0" max="18"
                       value="<?= e(field('age') ?: '0') ?>">
            </label>
            <label>
                <?= tr('Kohëzgjatja (minuta)') ?>
                <input type="number" name="minutes" min="1" max="65535" required
                       value="<?= e(field('minutes')) ?>">
            </label>
        </div>

        <label>
            <?= tr('Përshkrimi') ?>
            <textarea name="description" required rows="5" maxlength="5000"><?= e(field('description')) ?></textarea>
        </label>

        <h3><?= tr('Orari dhe biletat') ?></h3>
        <div class="pair">
            <label>
                <?= tr('Data dhe ora') ?>
                <input type="datetime-local" name="date" required
                       min="<?= date('Y-m-d\TH:i', time() + 60) ?>"
                       value="<?= e(field('date')) ?>">
            </label>
            <label>
                <?= tr('Salla') ?>
                <input name="hall" required maxlength="80" list="halls"
                       value="<?= e(field('hall')) ?>">
                <datalist id="halls">
                    <?php foreach (rows('SELECT DISTINCT salla FROM shfaqjet ORDER BY salla') as $row): ?>
                    <option value="<?= e($row['salla']) ?>"></option>
                    <?php endforeach ?>
                </datalist>
            </label>
            <label>
                <?= tr('Numri i ulëseve') ?>
                <input type="number" name="size" min="1" max="65535" required
                       value="<?= e(field('size')) ?>">
            </label>
            <label>
                <?= tr('Çmimi për biletë (€)') ?>
                <input type="number" name="price" min="0.01" max="999999.99" step="0.01" required
                       value="<?= e(field('price')) ?>">
            </label>
            <label>
                <?= tr('Zbritja (%) · opsionale') ?>
                <input type="number" name="discount" min="0" max="90"
                       value="<?= e(field('discount') ?: '0') ?>">
            </label>
        </div>
    </section>

    <aside>
        <h3><?= tr('Fotoja e shfaqjes') ?></h3>
        <p><?= tr('JPG ose PNG deri në 2 MB. Për pamjen më të mirë përdor një foto horizontale 16:9.') ?></p>
        <input type="file" name="poster" accept="image/jpeg,image/png" required
               aria-label="<?= tr('Fotoja e shfaqjes') ?>">

        <!-- Pamje paraprake e kartës (ndryshon me JavaScript) -->
        <article class="card">
            <img id="preview" src="../assets/art/mask.svg" alt="<?= tr('Pamja paraprake') ?>">
            <small id="previewGenre"><?= tr('Zhanri') ?></small>
            <h3 id="previewName"><?= tr('Titulli i shfaqjes') ?></h3>
            <p id="previewTime"><?= tr('Data dhe salla') ?></p>
            <b id="previewPrice"><?= tr('Çmimi për biletë') ?></b>
        </article>

        <button><?= tr('Publiko shfaqjen →') ?></button>
    </aside>
</form>

<script src="../assets/js/preview.js"></script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
