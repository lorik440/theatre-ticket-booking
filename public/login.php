<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$title = tr('Hyr');

if ($post) {
    // Lejo hyrjen me email ose emër përdoruesi.
    $login    = field('login') ?: field('email');
    $password = $_POST['password'] ?? null;

    if (loginBlocked()) {
        http_response_code(429);
        $error = tr('Shumë tentativa hyrjeje. Provo përsëri pas 15 minutash.');
    } else {
        $account = sql(
            'SELECT * FROM perdoruesit WHERE aktiv = 1 AND (email = ? OR emri_perdoruesit = ?)',
            [$login, $login]
        )->fetch();

        if ($account && is_string($password) && password_verify($password, $account['fjalekalimi_hash'])) {
            clearLoginFailures();
            $next = number($_SESSION['next'] ?? 0);
            session_regenerate_id(true);
            $_SESSION = ['user_id' => $account['id'], 'role' => $account['roli']];

            // Ridrejto te faqja ku përdoruesi donte të shkonte para kyçjes.
            $review = number($_GET['review'] ?? 0);
            if ($review) {
                go("show-details.php?id=$review#reviews");
            }
            go($next
                ? 'buy-ticket.php?id=' . $next
                : ($account['roli'] === 'admin' ? 'admin/dashboard.php' : 'index.php')
            );
        }

        recordLoginFailure();
        $error = tr('Kontrollo emrin e përdoruesit, emailin ose fjalëkalimin.');
    }
}

require __DIR__ . '/../includes/header.php';
?>

<form method="post" class="panel">
    <h2><?= e($title) ?></h2>
    <?php token() ?>

    <label>
        <?= tr('Emri i përdoruesit ose emaili') ?>
        <input name="login" autocomplete="username" required maxlength="150"
               value="<?= e(field('login')) ?>">
    </label>

    <label>
        <?= tr('Fjalëkalimi') ?>
        <input type="password" name="password" required>
    </label>

    <button><?= e($title) ?></button>
    <a href="register.php"><?= tr('Krijo llogari') ?></a>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
