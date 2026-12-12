<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');

header('Location: tutorials' . $grd . '.php');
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
