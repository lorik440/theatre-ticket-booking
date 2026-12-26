<?php
// Gjuha aktive: 'sq' (shqip, parazgjedhje) ose 'en' (anglisht).
// Ruhet si cookie për 1 vit; mund të ndryshohet me ?lang=en ose ?lang=sq.

$lang = ($_COOKIE['skena_lang'] ?? '') === 'en' ? 'en' : 'sq';

if (isset($_GET['lang']) && in_array($_GET['lang'], ['sq', 'en'], true)) {
    $lang = $_GET['lang'];
    setcookie('skena_lang', $lang, [
        'expires'  => time() + 31536000,
        'path'     => defined('BASE') ? BASE : '/',
        'samesite' => 'Lax',
        'httponly' => true,
    ]);
}

// Kthe përkthimin anglisht; nëse mungon, kthe tekstin shqip origjinal.
function tr(string $text): string
{
    global $lang;
    static $translations;

    if ($lang !== 'en') {
        return $text;
    }

    $translations ??= require __DIR__ . '/en.php';
    return $translations[$text] ?? $text;
}

// Ndërto URL-në e ndryshimit të gjuhës duke ruajtur parametrat ekzistues.
function languageUrl(string $code): string
{
    return '?' . http_build_query(['lang' => $code] + $_GET);
}
