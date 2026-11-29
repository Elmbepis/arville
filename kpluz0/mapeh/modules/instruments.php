<?php
// mapeh/modules/instruments.php
// Audio and picture-based instrument identification.

session_name('KPLUZ_SESSION');
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: /arville/kpluz0/login.php');
    exit();
}
require_once __DIR__ . '/../../container.php';
require_once __DIR__ . '/../../scorer.php';

$conn = new mysqli('localhost', 'root', 'AcadeV25!', 'kpluz0');
if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);
$base = rtrim(dirname(dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');
$moduleTitle = 'Identifying Musical Instruments';
$moduleId = basename(__FILE__);
$sessionKey = 'mod_' . md5($moduleId);
$grd = (int)($_SESSION['user_grade'] ?? 0);
if ($grd < 0 || $grd > 10) $grd = 0;
$lvl = 'Easy';
$_SESSION['level'] = $lvl;
function ins_h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$questions = [
    ['Which musical instrument makes this sound?', 'cello', 'qsounds/cello.mp3', '', ['cello', 'tuba', 'trumpet', 'flute']],
    ['Which musical instrument makes this sound?', 'clarinet', 'qsounds/clarinet.mp3', '', ['clarinet', 'harmonica', 'trumpet', 'violin']],
    ['Which musical instrument makes this sound?', 'drum', 'qsounds/drum.mp3', '', ['drum', 'harmonica', 'trumpet', 'violin']],
    ['Which musical instrument makes this sound?', 'flute', 'qsounds/flute.mp3', '', ['flute', 'harmonica', 'trumpet', 'tuba']],
    ['Which musical instrument makes this sound?', 'harmonica', 'qsounds/harmonica.mp3', '', ['harmonica', 'harp', 'tuba', 'violin']],
    ['Which musical instrument makes this sound?', 'harp', 'qsounds/harp.mp3', '', ['harp', 'harmonica', 'trumpet', 'violin']],
    ['Which musical instrument makes this sound?', 'guitar', 'qsounds/guitar.mp3', '', ['guitar', 'piano', 'harp', 'clarinet']],
    ['Which musical instrument makes this sound?', 'piano', 'qsounds/piano.mp3', '', ['piano', 'guitar', 'flute', 'xylophone']],
    ['Which musical instrument makes this sound?', 'saxophone', 'qsounds/saxophone.mp3', '', ['saxophone', 'harmonica', 'tuba', 'ukulele']],
    ['Which musical instrument makes this sound?', 'trumpet', 'qsounds/trumpet.mp3', '', ['trumpet', 'harmonica', 'flute', 'tuba']],
    ['Which musical instrument makes this sound?', 'tuba', 'qsounds/tuba.mp3', '', ['tuba', 'harp', 'trumpet', 'clarinet']],
    ['Which musical instrument makes this sound?', 'ukulele', 'qsounds/ukulele.mp3', '', ['ukulele', 'harmonica', 'flute', 'clarinet']],
    ['Which musical instrument makes this sound?', 'violin', 'qsounds/violin.mp3', '', ['violin', 'cello', 'trumpet', 'saxophone']],
    ['Which musical instrument makes this sound?', 'xylophone', 'qsounds/xylophone.mp3', '', ['xylophone', 'piano', 'harp', 'harmonica']],
    ['The musical instrument labelled as \'A\' in the picture is called what?', 'harp', '', 'qimages/music/instruments.jpg', ['harp', 'harmonica', 'trumpet', 'violin']],
    ['The musical instrument labelled as \'B\' in the picture is called what?', 'trumpet', '', 'qimages/music/instruments.jpg', ['trumpet', 'harmonica', 'flute', 'tuba']],
    ['The musical instrument labelled as \'C\' in the picture is called what?', 'tuba', '', 'qimages/music/instruments.jpg', ['tuba', 'harp', 'trumpet', 'clarinet']],
    ['The musical instrument labelled as \'D\' in the picture is called what?', 'harmonica', '', 'qimages/music/instruments.jpg', ['harmonica', 'harp', 'tuba', 'violin']],
    ['The musical instrument labelled as \'E\' in the picture is called what?', 'violin', '', 'qimages/music/instruments.jpg', ['violin', 'cello', 'trumpet', 'saxophone']],
    ['The musical instrument labelled as \'F\' in the picture is called what?', 'drum', '', 'qimages/music/instruments.jpg', ['drum', 'harmonica', 'trumpet', 'violin']],
    ['The musical instrument labelled as \'G\' in the picture is called what?', 'xylophone', '', 'qimages/music/instruments.jpg', ['xylophone', 'piano', 'harp', 'harmonica']],
    ['The musical instrument labelled as \'H\' in the picture is called what?', 'flute', '', 'qimages/music/instruments.jpg', ['flute', 'harmonica', 'trumpet', 'violin']],
    ['The musical instrument labelled as \'I\' in the picture is called what?', 'clarinet', '', 'qimages/music/instruments.jpg', ['clarinet', 'harmonica', 'trumpet', 'violin']],
    ['The musical instrument labelled as \'J\' in the picture is called what?', 'saxophone', '', 'qimages/music/instruments.jpg', ['saxophone', 'harmonica', 'violin', 'flute']],
    ['The musical instrument labelled as \'K\' in the picture is called what?', 'cello', '', 'qimages/music/instruments.jpg', ['cello', 'tuba', 'saxophone', 'clarinet']],
];
$tier = 'all';
$result = null;
$scorer = null;
if (isset($_GET['ansclick'], $_GET['qid'], $_SESSION[$sessionKey]['current'])
    && !isset($_POST['Submit2']) && is_string($_GET['ansclick']) && is_string($_GET['qid'])
    && $_GET['qid'] === ($_SESSION[$sessionKey]['current']['qid'] ?? null)
    && in_array($_GET['ansclick'], ($_SESSION[$sessionKey]['current']['choices'] ?? []), true)) {
    $cur = $_SESSION[$sessionKey]['current'];
    $clicked = $_GET['ansclick'];
    $scorer = new Scorer($conn, $moduleId);
    $isCorrect = $scorer->processAnswer($clicked, $cur['correct'], $cur['lvl']);
    $result = ['correct' => $isCorrect, 'clicked' => $clicked, 'cur' => $cur];
    unset($_SESSION[$sessionKey]['current']);
}
if ($result === null && (isset($_POST['Submit2']) || !isset($_SESSION[$sessionKey]['current']))) {
    $used = $_SESSION[$sessionKey]['used'][$tier] ?? [];
    $available = array_values(array_diff(array_keys($questions), $used));
    if (!$available) { $used = []; $available = array_keys($questions); }
    $i = $available[array_rand($available)];
    $used[] = $i;
    $_SESSION[$sessionKey]['used'][$tier] = $used;
    [$question, $correct, $audio, $image, $choices] = $questions[$i];
    shuffle($choices);
    $_SESSION[$sessionKey]['current'] = ['question'=>$question, 'correct'=>$correct, 'audio'=>$audio, 'image'=>$image, 'choices'=>$choices, 'lvl'=>$lvl, 'qid'=>bin2hex(random_bytes(16))];
}
$cur = $result !== null ? $result['cur'] : $_SESSION[$sessionKey]['current'];
$theme = [];
render_header($moduleTitle, $moduleTitle, $theme);
?>
<div style="padding:0 10px;text-align:center;font-family:Arial,sans-serif;">
<form method="post" action="<?php echo ins_h($_SERVER['PHP_SELF']); ?>">
<?php if ($result !== null): ?>
<p style="font-size:14pt;color:#666;margin:20px auto 10px;max-width:450px;">Your answer is <strong style="color:#0000CC;">'<?php echo ins_h($result['clicked']); ?>'</strong>.</p>
<p style="font-size:16pt;font-weight:700;color:<?php echo $result['correct'] ? '#006600' : '#CC0000'; ?>;margin:10px auto;">
<?php echo $result['correct'] ? '&#9989; That is correct!' : '&#10060; That is incorrect.'; ?></p>
<?php endif; ?>
<?php if ($cur['audio'] !== ''): ?>
<div style="margin:30px auto 20px;max-width:450px;">
<audio controls preload="auto" style="width:100%;max-width:320px;">
<source src="<?php echo ins_h(str_replace(' ', '%20', $cur['audio'])); ?>" type="audio/mpeg">
Your browser does not support audio playback.
</audio>
</div>
<?php else: ?>
<div style="margin:30px auto 20px;max-width:450px;">
<img src="<?php echo ins_h($cur['image']); ?>" alt="Musical instruments labelled A to K" style="max-width:100%;height:auto;border:1px solid #DDD;">
</div>
<?php endif; ?>
<?php if ($result === null): ?>
<p style="font-size:15pt;color:#800080;font-weight:600;line-height:1.3;text-wrap:balance;margin:40px auto;max-width:450px;"><?php echo $cur['audio'] !== '' ? 'Play the audio, then click on your answer below.' : 'Look at the picture, then click on your answer below.'; ?></p>
<?php endif; ?>
<div style="text-align:center;margin:20px auto;">
<span style="display:inline-block !important;width:auto !important;min-width:0 !important;max-width:450px;padding:24px 30px;background:#FCFBE6;border:2px solid #DDD;border-radius:10px;box-sizing:border-box;font-size:17pt;font-weight:700;color:#800080;line-height:1.5;text-wrap:balance;overflow-wrap:anywhere;">
<?php echo ins_h($cur['question']); ?>
</span></div>
<?php if ($result !== null): ?>
<div style="text-align:center;max-width:450px;margin:20px auto;color:#800080;font-size:16pt;"><strong>Answer: <span style="color:#CC0066;"><?php echo ins_h($cur['correct']); ?></span></strong></div>
<?php else: ?>
<div style="display:grid;grid-template-columns:repeat(<?php echo max(array_map('strlen', $cur['choices'])) <= 10 ? 2 : 1; ?>,minmax(0,1fr));gap:16px;width:max-content;max-width:100%;margin:40px auto 0;">
<?php foreach ($cur['choices'] as $choice): ?>
<a href="?ansclick=<?php echo urlencode($choice); ?>&amp;qid=<?php echo ins_h($cur['qid']); ?>" style="display:flex;align-items:center;justify-content:center;min-width:0;min-height:54px;padding:12px 18px;border:2px solid #888888;border-radius:8px;background:#fff;text-decoration:none;color:#0000CC;font-family:Arial,sans-serif;font-size:16pt;font-weight:700;text-align:center;overflow-wrap:anywhere;box-sizing:border-box;line-height:1.3;"><?php echo ins_h($choice); ?></a>
<?php endforeach; ?>
</div>
<?php endif; ?>
<input type="submit" name="Submit2" value=" New Question " style="margin:40px 0 20px;font-family:Arial,sans-serif;">
</form><br>
<?php render_score_box(); ?>
</div>
<?php
if ($scorer !== null) $scorer->outputConsoleDebug();
$conn->close();
render_footer();
