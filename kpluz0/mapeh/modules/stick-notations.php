<?php
// mapeh/modules/stick-notations.php
// Audio-based listening comprehension.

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
$moduleTitle = 'Matching Stick Notations<br/>with Rhythmic Patterns';
$moduleId = basename(__FILE__);
$sessionKey = 'mod_' . md5($moduleId);
$grd = (int)($_SESSION['user_grade'] ?? 0);
if ($grd < 0 || $grd > 10) $grd = 0;
$lvl = 'Easy';
$_SESSION['level'] = $lvl;
function sn_h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$questions = ['sn1111', 'sn111', 'sn11', 'sn1112', 'sn1122', 'sn1222', 'sn112', 'sn122', 'sn12', 'sn1212', 'sn2222', 'sn222', 'sn22', 'sn2121', 'sn2221', 'sn2211', 'sn2111', 'sn221', 'sn211', 'sn21'];
function sn_label(string $code): string { return implode(" ", array_map(static function ($digit) { return $digit === "1" ? "❙" : "Π"; }, str_split(substr($code, 2)))); }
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
    $correct = $questions[$i];
    $question = 'Play the audio then click on its corresponding stick notation.';
    $audio = 'qsounds/' . $correct . '.mp3';
    $wrong = array_values(array_diff($questions, [$correct]));
    shuffle($wrong);
    $choices = array_merge([$correct], array_slice($wrong, 0, 3));
    shuffle($choices);
    $_SESSION[$sessionKey]['current'] = ['question'=>$question, 'correct'=>$correct, 'audio'=>$audio, 'choices'=>$choices, 'lvl'=>$lvl, 'qid'=>bin2hex(random_bytes(16))];
}
$cur = $result !== null ? $result['cur'] : $_SESSION[$sessionKey]['current'];
$theme = [];
render_header($moduleTitle, $moduleTitle, $theme);
?>
<div style="padding:0 10px;text-align:center;font-family:Arial,sans-serif;">
<form method="post" action="<?php echo sn_h($_SERVER['PHP_SELF']); ?>">
<?php if ($result !== null): ?>
<p style="font-size:14pt;color:#666;margin:20px auto 10px;max-width:450px;">Your answer is <strong style="color:#0000CC;">'<?php echo sn_h(sn_label($result['clicked'])); ?>'</strong>.</p>
<p style="font-size:16pt;font-weight:700;color:<?php echo $result['correct'] ? '#006600' : '#CC0000'; ?>;margin:10px auto;">
<?php echo $result['correct'] ? '&#9989; That is correct!' : '&#10060; That is incorrect.'; ?></p>
<?php endif; ?>
<div style="margin:30px auto 20px;max-width:450px;">
<audio controls preload="auto" style="width:100%;max-width:320px;">
<source src="<?php echo sn_h(str_replace(' ', '%20', $cur['audio'])); ?>" type="audio/mpeg">
<source src="<?php echo sn_h('qsounds/' . $cur['correct'] . '.wav'); ?>" type="audio/wav">
Your browser does not support audio playback.
</audio>
</div>
<?php if ($result === null): ?>
<p style="font-size:15pt;color:#800080;font-weight:600;line-height:1.3;text-wrap:balance;margin:40px auto;max-width:450px;">Play the audio then click on its corresponding stick notation.</p>
<?php endif; ?>
<?php if ($result !== null): ?>
<div style="text-align:center;max-width:450px;margin:20px auto;color:#800080;font-size:16pt;"><strong>Stick Notation:</strong> <span style="color:#CC0066;"><?php echo sn_h(sn_label($cur['correct'])); ?></span></div>
<?php else: ?>
<div style="display:grid;grid-template-columns:repeat(<?php echo max(array_map('strlen', $cur['choices'])) <= 10 ? 2 : 1; ?>,minmax(0,1fr));gap:16px;width:max-content;max-width:100%;margin:20px auto 0;">
<?php foreach ($cur['choices'] as $choice): ?>
<a href="?ansclick=<?php echo urlencode($choice); ?>&amp;qid=<?php echo sn_h($cur['qid']); ?>" style="display:flex;align-items:center;justify-content:center;min-width:0;min-height:54px;padding:12px 18px;border:2px solid #888888;border-radius:8px;background:#fff;text-decoration:none;color:#0000CC;font-family:Arial,sans-serif;font-size:22pt;font-weight:500;text-align:center;white-space:nowrap;box-sizing:border-box;line-height:1.3;"><?php echo sn_h(sn_label($choice)); ?></a>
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
