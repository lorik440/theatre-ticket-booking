<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

requireAdmin();

// $all i tregon includes/bookings.php të shfaqë të gjitha rezervimet (pamja e adminit).
$all   = true;
$title = tr('Të gjitha rezervimet');

require __DIR__ . '/../../includes/bookings.php';
