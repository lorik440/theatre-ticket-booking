<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/file-tools.php';

if ($post) {
    $email   = field('email');
    $message = field('message');

    if (!emailValid($email) || !validText($message, 2000)) {
        $error = tr('Kontrollo emailin dhe mesazhin.');
    } elseif (appendRecord('messages.txt', [date('c'), $email, $message])) {
        go('contact.php', tr('Mesazhi u ruajt. Faleminderit!'));
    } else {
        $error = tr('Mesazhi nuk u ruajt.');
    }
}

require __DIR__ . '/../includes/header.php';
?>

<form class="panel" method="post">
    <?php token() ?>
    <h2><?= tr('Na shkruaj') ?></h2>

    <label>
        <?= tr('Email') ?>
        <input type="email" name="email" required>
    </label>

    <label>
        <?= tr('Mesazhi') ?>
        <textarea name="message" rows="6" maxlength="2000" required></textarea>
    </label>

    <button><?= tr('Dërgo') ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
