<?php
// Ndërto lidhjet e menusë sipas rolit: mysafir, përdorues ose admin.

$links = [
    'index.php'          => tr('Ballina'),
    'shows.php'          => tr('Shfaqjet'),
    'index.php#ofertat'  => tr('Ofertat'),
    'about.php'          => tr('Rreth nesh'),
    'contact.php'        => tr('Kontakt'),
];

if ($user) {
    $links['my-tickets.php'] = tr('Biletat e mia');
    $links['profile.php']    = tr('Profili im');
}

if (!$user) {
    $links['login.php']    = tr('Hyr');
    $links['register.php'] = tr('Regjistrohu');
}

foreach ($links as $url => $label): ?>
<a href="<?= BASE . e($url) ?>"><?= e($label) ?></a>
<?php endforeach ?>

<?php if ($user): ?>
<form action="<?= BASE ?>logout.php" method="post">
    <?php token() ?>
    <button><?= tr('Dil') ?></button>
</form>
<?php endif ?>

<?php if ($admin): ?>
</nav>
<nav class="admin-nav">
    <a href="<?= BASE ?>admin/dashboard.php"><?= tr('Paneli') ?></a>
    <a href="<?= BASE ?>admin/new-show.php"><?= tr('+ Shto shfaqje') ?></a>
    <a href="<?= BASE ?>admin/users.php"><?= tr('Përdoruesit') ?></a>
    <a href="<?= BASE ?>admin/reviews.php"><?= tr('Vlerësimet') ?></a>
    <a href="<?= BASE ?>admin/shows-manage.php"><?= tr('Pjesët') ?></a>
    <a href="<?= BASE ?>admin/performances-manage.php"><?= tr('Oraret') ?></a>
    <a href="<?= BASE ?>admin/offers.php"><?= tr('Zbritjet') ?></a>
    <a href="<?= BASE ?>admin/bookings-list.php"><?= tr('Rezervimet') ?></a>
    <a href="<?= BASE ?>admin/audit-history.php"><?= tr('Historiku') ?></a>
<?php endif ?>
