<?php
require_once __DIR__ . '/../../auth-tutorial.php';

$grd = kpluzRequireTutorialSession('../../login.php');

$tutorials = [
    0  => 'tutorials0.php',
    1  => 'tutorials0.php',
    2  => 'tutorials1.php',
    3  => 'tutorials2.php',
    4  => 'tutorials2.php',
    5  => 'tutorials3.php',
    6  => 'tutorials3.php',
    7  => 'tutorials4.php',
    8  => 'tutorials4.php',
    9  => 'tutorials5.php',
    10 => 'tutorials5.php'
];

header('Location: ' . $tutorials[$grd]);
exit;