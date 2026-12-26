<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Ndrysho temën vetëm nëpërmjet POST.
if (!$post) {
    stopPage(403);
}

// Ndrysho temën e kundërt nga ajo aktuale dhe ruaje si cookie për 30 ditë.
$newTheme = $theme === 'light' ? 'dark' : 'light';
setcookie('theme', $newTheme, time() + 2592000, BASE);

go('index.php');
