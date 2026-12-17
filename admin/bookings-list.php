<?php
require_once __DIR__.'/../includes/bootstrap.php';
requireAdmin();
$all=true;
$title=tr('Të gjitha rezervimet');
require __DIR__.'/../includes/bookings.php';
