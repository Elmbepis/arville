<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');

$tutorialsByGrade = [
    0 => 'ftutorials1.php',
    1 => 'ftutorials1.php',
    2 => 'ftutorials2.php',
    3 => 'ftutorials.php',
    4 => 'ftutorials.php',
    5 => 'ftutorials.php',
    6 => 'ftutorials.php',
    7 => 'ftutorials-hs.php',
    8 => 'ftutorials-hs.php',
    9 => 'ftutorials-hs.php',
    10 => 'ftutorials-hs.php',
];
header('Location: ' . $tutorialsByGrade[$grd]);
exit;
?> 

<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Back to Tutorials</title>
</head>

<body>

</body>

</html>
