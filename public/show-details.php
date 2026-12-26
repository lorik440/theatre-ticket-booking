<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Ngarko pjesën; nëse nuk ekziston, shfaq 404.
$play = sql('SELECT * FROM pjeset WHERE id = ?', [$id])->fetch();
if (!$play) {
    stopPage(404);
}

// ── Vlerësimet — trajto POST ─────────────────────────────────────────────
if ($post) {
    requireUser();
    $return = "show-details.php?id=$id#reviews";

    if (field('action') === 'delete') {
        sql('DELETE FROM vleresimet WHERE pjesa_id = ? AND perdoruesi_id = ?', [$id, $user['id']]);
        go($return, tr('Vlerësimi u fshi.'));
    }

    $stars   = number(field('stars'), 5);
    $comment = field('comment');

    if (!$stars || mb_strlen($comment) > 1000) {
        go($return, tr('Zgjidh 1–5 yje dhe shkruaj deri në 1000 karaktere.'));
    }

    sql(
        'INSERT INTO vleresimet (pjesa_id, perdoruesi_id, yje, komenti)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE yje = VALUES(yje), komenti = VALUES(komenti)',
        [$id, $user['id'], $stars, $comment]
    );
    go($return, tr('Vlerësimi u ruajt.'));
}

// ── Ngarko vlerësimet ────────────────────────────────────────────────────
$reviews = rows(
    'SELECT v.*, p.emri_plote
     FROM vleresimet v
     JOIN perdoruesit p ON p.id = v.perdoruesi_id
     WHERE v.pjesa_id = ? AND v.publik = 1
     ORDER BY v.data_ndryshimit DESC',
    [$id]
);
$mine    = $user ? sql('SELECT * FROM vleresimet WHERE pjesa_id = ? AND perdoruesi_id = ?', [$id, $user['id']])->fetch() : null;
$count   = count($reviews);

// Mesatarja llogaritet nga DB-ja njëherë me pyetje të veçantë, jo nga PHP.
$avgRow  = sql(
    'SELECT ROUND(AVG(yje), 1) AS average FROM vleresimet WHERE pjesa_id = ? AND publik = 1',
    [$id]
)->fetch();
$average = $count ? $avgRow['average'] : null;

// ── Të dhëna të faqes ────────────────────────────────────────────────────
$title = tr($play['titulli']);

// Ruaj cookie me ID-në e pjesës së shikuar së fundmi (1 muaj).
$last = sql(
    'SELECT id, titulli FROM pjeset WHERE id = ? AND id <> ?',
    [number($_COOKIE['last'] ?? 0), $id]
)->fetch();
setcookie('last', (string) $id, time() + 2592000, BASE);

$times = rows(
    'SELECT * FROM programi_me_oferta WHERE pjesa_id = ? AND data_ora > NOW() ORDER BY data_ora',
    [$id]
);

require __DIR__ . '/../includes/header.php';
?>

<!-- ── Detajet e pjesës ──────────────────────────────────────────────────── -->
<section class="detail">
    <img src="<?= e(poster($play)) ?>" alt="">
    <div>
        <small><?= e(tr($play['zhanri'])) ?> · <?= $play['kohezgjatja_min'] ?> min</small>
        <h1><?= e($title) ?></h1>

        <a href="#reviews">
            <?php if ($count): ?>
                ★ <?= $average ?> / 5 · <?= $count ?>
                <?= $count === 1 ? tr('vlerësim') : tr('vlerësime') ?>
            <?php else: ?>
                <?= tr('Vlerëso këtë pjesë') ?>
            <?php endif ?>
        </a>

        <p><?= e(tr($play['pershkrimi'])) ?></p>

        <?php if ($title === 'Shkaba' && !$play['posteri']): ?>
        <p><?= tr('Foto ilustruese nga "The Play That Goes Wrong".') ?></p>
        <?php endif ?>

        <b><?= tr('Mosha e lejuar ·') ?> <?= e(ageLabel($play['mosha_min'])) ?></b>

        <h2><?= tr('Zgjidh orarin') ?></h2>

        <?php if (!$times): ?>
        <p><?= tr('Nuk ka orare të ardhshme.') ?></p>
        <?php endif ?>

        <?php foreach ($times as $show): ?>
        <article id="show-<?= $show['id'] ?>">
            <strong><?= schedule($show['data_ora'], $play['kohezgjatja_min']) ?></strong>
            <p><?= e(tr($show['salla'])) ?> · <?= $show['ulset_e_lira'] ?> <?= tr('vende të lira') ?></p>

            <?php if ($user && $user['datelindja'] && !oldEnough($user['datelindja'], $show + $play)): ?>
            <p>
                <?= tr('Rezervimi nuk lejohet. Në datën e shfaqjes duhet të kesh mbushur') ?>
                <?= $play['mosha_min'] ?> <?= tr('vjeç.') ?>
            </p>
            <?php elseif ($show['ulset_e_lira']): ?>
            <a class="btn" href="buy-ticket.php?id=<?= $show['id'] ?>">
                <?= tr('Bli bileta ·') ?> <?= priceLabel($show) ?>
            </a>
            <?php else: ?>
            <?= tr('Shitur') ?>
            <?php endif ?>
        </article>
        <?php endforeach ?>
    </div>
</section>

<!-- ── Vlerësimet ───────────────────────────────────────────────────────── -->
<section id="reviews">
    <h2><?= tr('Vlerësimet e publikut') ?></h2>

    <?php if ($count): ?>
    <b>★ <?= $average ?> / 5</b> · <?= $count ?>
    <?= $count === 1 ? tr('vlerësim') : tr('vlerësime') ?>
    <?php else: ?>
    <p><?= tr('Ende nuk ka vlerësime. Jep mendimin e parë për këtë pjesë.') ?></p>
    <?php endif ?>

    <?php if (!$user): ?>
    <a class="btn" href="login.php?review=<?= $id ?>"><?= tr('Hyr për të vlerësuar') ?></a>
    <?php else: ?>
    <form class="review-form" method="post" action="show-details.php?id=<?= $id ?>#reviews">
        <?php token() ?>

        <fieldset>
            <legend>
                <?= $mine ? tr('Ndrysho vlerësimin tënd') : tr('Si të është dukur shfaqja?') ?>
            </legend>
            <div class="stars">
            <?php for ($n = 1; $n <= 5; $n++): ?>
                <label>
                    <input
                        type="radio"
                        name="stars"
                        value="<?= $n ?>"
                        aria-label="<?= $n ?> <?= $n === 1 ? tr('yll') : tr('yje') ?>"
                        required
                        <?= ($mine['yje'] ?? 0) == $n ? 'checked' : '' ?>>
                    <span aria-hidden="true">★</span>
                </label>
            <?php endfor ?>
            </div>
        </fieldset>

        <label>
            <?= tr('Koment (opsional)') ?>
            <textarea name="comment" maxlength="1000" rows="3"
                      placeholder="<?= tr('Çfarë të mbeti në mendje?') ?>"><?= e($mine['komenti'] ?? '') ?></textarea>
        </label>

        <p>
            <?= $mine && !$mine['publik']
                ? tr('Ky vlerësim është fshehur nga administratori. Ndryshimet mbeten private.')
                : tr('Vlerësimi shfaqet publikisht me emrin tënd.') ?>
        </p>

        <button><?= $mine ? tr('Ruaj ndryshimet') : tr('Publiko vlerësimin') ?></button>

        <?php if ($mine): ?>
        <details>
            <summary><?= tr('Fshi vlerësimin tim') ?></summary>
            <button formnovalidate name="action" value="delete">
                <?= tr('Konfirmo fshirjen') ?>
            </button>
        </details>
        <?php endif ?>
    </form>
    <?php endif ?>

    <?php foreach ($reviews as $review): ?>
    <article>
        <strong><?= e($review['emri_plote']) ?></strong> · <?= when($review['data_ndryshimit']) ?>
        <div>
            <b aria-label="<?= $review['yje'] ?> <?= tr('nga 5') ?>">
                <?= str_repeat('★', $review['yje']) . str_repeat('☆', 5 - $review['yje']) ?>
            </b>
        </div>
        <?php if ($review['komenti'] !== ''): ?>
        <p><?= nl2br(e($review['komenti'])) ?></p>
        <?php endif ?>
    </article>
    <?php endforeach ?>
</section>

<?php if ($last): ?>
<a href="?id=<?= $last['id'] ?>">
    <?= tr('Shikuar së fundmi ·') ?> <?= e(tr($last['titulli'])) ?>
</a>
<?php endif ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
