<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$title = tr('Regjistrohu');

if ($post) {
    $name     = field('name');
    $username = field('username');
    $email    = field('email');
    $password = $_POST['password'] ?? '';
    $birth    = field('birth');

    // Validizo çdo fushë në radhë.
    if (!validBirth($birth)) {
        $error = tr('Shkruaj një datë lindjeje të vlefshme deri sot.');
    } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,32}$/D', $username)) {
        $error = tr('Emri i përdoruesit duhet të ketë 3–32 shkronja latine, numra ose shenjat . _ -');
    } elseif (!validText($name, 100) || !emailValid($email) || !validPassword($password)) {
        $error = tr('Kontrollo emrin, emailin dhe fjalëkalimin (8–72 bajte).');
    } else {
        try {
            sql(
                "INSERT INTO perdoruesit
                    (emri_plote, emri_perdoruesit, email, datelindja, fjalekalimi_hash, roli)
                 VALUES (?, ?, ?, ?, ?, 'perdorues')",
                [$name, $username, $email, $birth, password_hash($password, PASSWORD_DEFAULT)]
            );
            go('login.php', tr('Llogaria u krijua. Tani mund të hysh.'));
        } catch (PDOException $ex) {
            // Shkelim i kufizimit UNIQUE (email ose emri i përdoruesit ekziston).
            if ($ex->getCode() !== '23000') {
                throw $ex;
            }
            $error = tr('Ky email ose emër përdoruesi është në përdorim.');
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<form method="post" class="panel">
    <h2><?= e($title) ?></h2>
    <?php token() ?>

    <label>
        <?= tr('Emri i plotë') ?>
        <input name="name" value="<?= e(field('name')) ?>" required maxlength="100">
    </label>

    <label>
        <?= tr('Emri i përdoruesit') ?>
        <input name="username" autocomplete="username" required
               minlength="3" maxlength="32"
               placeholder="<?= tr('p.sh. arta_01') ?>"
               value="<?= e(field('username')) ?>">
    </label>

    <label>
        <?= tr('Data e lindjes') ?>
        <input type="date" name="birth" autocomplete="bday" required
               min="1000-01-01" max="<?= date('Y-m-d') ?>"
               value="<?= e(field('birth')) ?>">
    </label>

    <label>
        <?= tr('Email') ?>
        <input type="email" name="email" required value="<?= e(field('email')) ?>">
    </label>

    <label>
        <?= tr('Fjalëkalimi') ?>
        <input type="password" name="password" required
               minlength="8" placeholder="<?= tr('Të paktën 8 karaktere') ?>">
    </label>

    <button><?= e($title) ?></button>
    <a href="login.php"><?= tr('Kam llogari · Hyr') ?></a>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
