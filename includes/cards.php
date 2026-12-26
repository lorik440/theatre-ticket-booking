<?php if (!$shows): ?>
    <p>
        <?= tr('Nuk u gjet asnjë shfaqje.') ?>
        <a href="shows.php"><?= tr('Shiko programin') ?></a>
    </p>
<?php endif ?>

<div class="grid">
<?php foreach ($shows as $play): ?>
    <a class="card" href="show-details.php?id=<?= $play['pjesa_id'] ?>">

        <?php if ($play['zbritja'] && $play['ulset_e_lira']): ?>
            <span class="badge">−<?= $play['zbritja'] ?>%</span>
        <?php endif ?>

        <img src="<?= e(poster($play)) ?>" alt="">
        <small>
            <?= e(tr($play['zhanri'])) ?> · <?= $play['kohezgjatja_min'] ?> min
            · <?= e(ageLabel($play['mosha_min'])) ?>
        </small>
        <h3><?= e(tr($play['titulli'])) ?></h3>

        <?php if ($play['reviews']): ?>
            <b>★ <?= e($play['average']) ?> / 5 (<?= $play['reviews'] ?>)</b>
        <?php endif ?>

        <p><?= schedule($play['data_ora'], $play['kohezgjatja_min']) ?></p>
        <b><?= priceLabel($play) ?> &nbsp; →</b>
    </a>
<?php endforeach ?>
</div>
