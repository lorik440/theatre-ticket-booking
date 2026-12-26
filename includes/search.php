<form class="search" action="shows.php">
    <input
        aria-label="<?= tr('Titulli') ?>"
        placeholder="<?= tr('Kërko një shfaqje…') ?>"
        name="q"
        maxlength="150"
        value="<?= e($q ?? '') ?>">

    <select name="genre" aria-label="<?= tr('Zhanri') ?>">
        <option value=""><?= tr('Të gjitha zhanret') ?></option>
        <?php foreach (rows('SELECT DISTINCT zhanri FROM pjeset ORDER BY zhanri') as $item): ?>
        <option value="<?= e($item['zhanri']) ?>"
            <?= ($genre ?? '') === $item['zhanri'] ? 'selected' : '' ?>>
            <?= e(tr($item['zhanri'])) ?>
        </option>
        <?php endforeach ?>
    </select>

    <input
        aria-label="<?= tr('Data') ?>"
        type="date"
        name="date"
        value="<?= e($date ?? '') ?>">

    <button><?= tr('Kërko') ?></button>
</form>
