<?php
// Harta e ulëseve dhe formulari i rezervimit.

// Dy rreshtat e fundit janë VIP me çmim +50%.
$vipRow   = max(0, count($map) - 2);
$vipPrice = number_format(round((float) $show['cmimi'] * 1.5, 2), 2, '.', '');
?>

<form id="picker" method="post"
      data-empty="<?= tr('Asnjë ulëse e zgjedhur') ?>"
      data-demo="<?= tr('Simulo pagesën · ') ?>"
      data-submit="<?= tr('Konfirmo rezervimin') ?>">

    <?php token() ?>
    <input type="hidden" name="order" value="<?= $orderKey ?>">

    <section>
        <small>
            <?= e(tr($show['salla'])) ?> ·
            <?= schedule($show['data_ora'], $show['kohezgjatja_min']) ?> ·
            <?= e(ageLabel($show['mosha_min'])) ?>
        </small>
        <h2><?= e(tr($show['titulli'])) ?></h2>

        <div class="legend">
            <span><?= tr('E lirë') ?></span>
            <span><?= tr('E zgjedhur') ?></span>
            <span class="vip-key"><?= tr('VIP +50%') ?></span>
            <span><?= tr('E zënë') ?></span>
        </div>

        <div class="stage"><?= tr('SKENA') ?></div>

        <div class="seats">
        <?php foreach ($map as $index => $row):
            $vip   = $index >= $vipRow;
            $price = $vip ? $vipPrice : $show['cmimi'];
        ?>
            <?php if ($index === $vipRow): ?>
            <div class="vip-heading">★ VIP · <?= $vipPrice ?> <?= tr('€ për ulëse') ?></div>
            <?php endif ?>

            <div class="seat-row <?= $vip ? 'vip-row' : '' ?>">
            <?php foreach ($row as $n):
                $label = seatLabel($n);
            ?>
                <label title="<?= $label ?> · <?= $vip ? 'VIP' : 'Standard' ?> · <?= $price ?> €">
                    <input
                        type="checkbox"
                        data-price="<?= $price ?>"
                        name="seats[]"
                        value="<?= $n ?>"
                        data-seat="<?= $label ?><?= $vip ? ' VIP' : '' ?>"
                        <?= $vip ? 'aria-label="' . $label . ' VIP"' : '' ?>
                        <?= isset($busy[$n]) ? 'disabled' : '' ?>>
                    <span><?= $label ?></span>
                </label>
            <?php endforeach ?>
            </div>
        <?php endforeach ?>
        </div>
    </section>

    <article>
        <small><?= $free ?> <?= tr('nga') ?> <?= $show['totali_ulseve'] ?> <?= tr('vende të lira') ?></small>
        <h3><?= tr('Rezervimi yt') ?></h3>
        <p><?= tr('Zgjidh deri në 10 ulëse në hartë. Kliko sërish për ta hequr zgjedhjen.') ?></p>

        <?php if ($vipRow): ?>
        <div>Standard · <?= priceLabel($show) ?></div>
        <?php endif ?>
        <div><b>★ VIP · <?= $vipPrice ?> €</b> (+50%)</div>

        <?php if ($free): ?>

        <div aria-live="polite">
            <h3><?= tr('Bileta ·') ?> <output id="qty">0</output></h3>
            <p id="selected"><?= tr('Asnjë ulëse e zgjedhur') ?></p>
            <b><?= tr('Totali ·') ?> <output id="total">0.00</output> €</b>
        </div>

        <!-- Zgjedhja e mënyrës së pagesës (simulim demonstrues) -->
        <fieldset class="payment">
            <legend><?= tr('Mënyra e pagesës') ?></legend>
            <label>
                <input type="radio" name="method" value="reserve" checked>
                <?= tr('Vetëm rezervim') ?>
            </label>
            <label>
                <input type="radio" name="method" value="demo">
                <?= tr('Kartelë · Simulim') ?>
            </label>
            <div class="card-demo">
                <p><?= tr('Vetëm demonstrim. Të dhënat janë fiktive dhe nuk tërhiqen para.') ?></p>
                <div class="bank-card" aria-hidden="true">
                    <strong>◈ Skena</strong> <span>DEMO</span>
                    <i></i>
                    <div>•••• &nbsp;•••• &nbsp;•••• &nbsp;0000</div>
                    <span>12/30</span> ARTA DEMO
                </div>
                <div><?= tr('Numri i kartelës') ?><output>0000 0000 0000 0000</output></div>
                <div><?= tr('Emri në kartelë') ?><output>ARTA DEMO</output></div>
                <div class="card-dates">
                    <div><?= tr('Skadimi') ?><output>12 / 30</output></div>
                    <div>CVV<output>•••</output></div>
                </div>
            </div>
        </fieldset>

        <button type="submit"><?= tr('Konfirmo rezervimin') ?></button>
        <noscript><?= tr('Sasia dhe totali llogariten në konfirmim.') ?></noscript>
        <p><?= tr('Rezervim demonstrues, pa pagesë bankare.') ?></p>

        <?php else: ?>
        <p><?= tr('Biletat janë shitur.') ?></p>
        <?php endif ?>
    </article>

</form>
