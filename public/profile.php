<?php
require_once __DIR__ . '/../includes/bootstrap.php';

requireUser();
header('Cache-Control: no-store');

$title   = tr('Profili im');
$account = sql(
    'SELECT emri_perdoruesit, email, data_krijimit, fjalekalimi_hash
     FROM perdoruesit
     WHERE id = ?',
    [$user['id']]
)->fetch();

$name  = $user['emri_plote'];
$email = $account['email'];

// ── Trajto ndryshimet e profilit (POST) ──────────────────────────────────
if ($post) {
    $current  = $_POST['current'] ?? '';
    $verified = is_string($current) && password_verify($current, $account['fjalekalimi_hash']);

    $action = field('action');

    if ($action === 'details') {
        $name  = field('name');
        $email = field('email');

        if (!validText($name, 100) || !emailValid($email)) {
            $error = tr('Kontrollo emrin dhe adresën e emailit.');
        } elseif ($email !== $account['email'] && !$verified) {
            $error = tr('Për të ndryshuar emailin, shkruaj saktë fjalëkalimin aktual.');
        } else {
            try {
                sql(
                    'UPDATE perdoruesit SET emri_plote = ?, email = ? WHERE id = ?',
                    [$name, $email, $user['id']]
                );
                go('profile.php', tr('Të dhënat u ruajtën.'));
            } catch (PDOException $ex) {
                if (($ex->errorInfo[1] ?? 0) !== 1062) {
                    throw $ex;
                }
                $error = tr('Ky email është në përdorim.');
            }
        }

    } elseif ($action === 'password') {
        $new = $_POST['new_password'] ?? '';

        if (!$verified) {
            $error = tr('Fjalëkalimi aktual është i pasaktë.');
        } elseif (!validPassword($new)) {
            $error = tr('Përdor të paktën 8 karaktere dhe jo më shumë se 72 bajte.');
        } elseif ($new !== ($_POST['repeat_password'] ?? '')) {
            $error = tr('Fjalëkalimet e reja nuk përputhen.');
        } elseif ($new === $current) {
            $error = tr('Zgjidh një fjalëkalim të ndryshëm nga ai aktual.');
        } else {
            sql(
                'UPDATE perdoruesit SET fjalekalimi_hash = ? WHERE id = ?',
                [password_hash($new, PASSWORD_DEFAULT), $user['id']]
            );
            session_regenerate_id(true);
            $_SESSION['token'] = bin2hex(random_bytes(32));
            go('profile.php', tr('Fjalëkalimi u ndryshua.'));
        }

    } else {
        stopPage(403);
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="line">
    <h1><?= tr('Profili im') ?></h1>
    <a href="my-tickets.php"><?= tr('Biletat e mia →') ?></a>
</div>

<article class="line profile-summary">
    <div>
        <small><?= $admin ? tr('Administrator') : tr('Përdorues') ?></small>
        <h3><?= e($user['emri_plote']) ?></h3>
        <?= e($account['email']) ?>
    </div>
    <div>
        <?= tr('Emri i përdoruesit') ?><br>
        <b><?= e($account['emri_perdoruesit'] ?? '—') ?></b>
    </div>
    <div>
        <?= tr('Data e lindjes') ?><br>
        <?php if ($user['datelindja']): ?>
            <b><?= date('d.m.Y', strtotime($user['datelindja'])) ?></b>
        <?php else: ?>
            <a href="birth-date.php"><?= tr('Plotëso datëlindjen →') ?></a>
        <?php endif ?>
    </div>
    <div>
        <?= tr('Regjistruar më') ?><br>
        <b><?= date('d.m.Y', strtotime($account['data_krijimit'])) ?></b>
    </div>
</article>

<div class="profile-forms">

    <!-- Forma: ndrysho të dhënat personale -->
    <form method="post" class="panel">
        <?php token() ?>
        <input type="hidden" name="action" value="details">
        <h3><?= tr('Të dhënat personale') ?></h3>

        <label>
            <?= tr('Emri i plotë') ?>
            <input name="name" autocomplete="name" required maxlength="100"
                   value="<?= e($name) ?>">
        </label>
        <label>
            <?= tr('Email') ?>
            <input type="email" name="email" required autocomplete="email"
                   maxlength="150" value="<?= e($email) ?>">
        </label>
        <label>
            <?= tr('Fjalëkalimi aktual') ?>
            <span><?= tr('(vetëm kur ndryshon emailin)') ?></span>
            <input type="password" name="current" autocomplete="current-password">
        </label>

        <button><?= tr('Ruaj ndryshimet') ?></button>
    </form>

    <!-- Forma: ndrysho fjalëkalimin -->
    <form method="post" class="panel">
        <?php token() ?>
        <input type="hidden" name="action" value="password">
        <h3><?= tr('Ndrysho fjalëkalimin') ?></h3>

        <label>
            <?= tr('Fjalëkalimi aktual') ?>
            <input type="password" name="current" autocomplete="current-password" required>
        </label>
        <label>
            <?= tr('Fjalëkalimi i ri') ?>
            <input type="password" name="new_password" autocomplete="new-password"
                   minlength="8" placeholder="<?= tr('Të paktën 8 karaktere') ?>" required>
        </label>
        <label>
            <?= tr('Përsërit fjalëkalimin e ri') ?>
            <input type="password" name="repeat_password" autocomplete="new-password" required>
        </label>

        <button><?= tr('Ndrysho fjalëkalimin') ?></button>
    </form>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
