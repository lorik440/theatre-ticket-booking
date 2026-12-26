<!doctype html>
<html lang="<?= $lang ?>" class="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? tr('Programi i teatrit')) ?> · Skena</title>
    <link rel="stylesheet" href="<?= BASE ?>assets/css/style.css">
    <script defer src="<?= BASE ?>assets/js/main.js"></script>
</head>
<body>

<header>
    <nav>
        <a class="logo" href="<?= BASE ?>">◈ Skena</a>

        <div class="languages" aria-label="<?= $lang === 'sq' ? 'Gjuha' : 'Language' ?>">
            <?php foreach (['sq' => 'Shqip', 'en' => 'English'] as $code => $label): ?>
            <a href="<?= e(languageUrl($code)) ?>"
               lang="<?= $code ?>"
               <?= $lang === $code ? 'aria-current="true"' : '' ?>>
                <?= $label ?>
            </a>
            <?php endforeach ?>
        </div>

        <?php require __DIR__ . '/menu.php'; ?>
    </nav>
</header>

<main>

<?php if ($notice = $_SESSION['notice'] ?? ''): ?>
    <?php unset($_SESSION['notice']) ?>
    <p role="status"><?= e($notice) ?></p>
<?php endif ?>

<?php if (!empty($error)): ?>
    <p role="alert"><?= e($error) ?></p>
<?php endif ?>
