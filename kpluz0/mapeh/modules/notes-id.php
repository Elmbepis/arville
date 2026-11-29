<?php
// mapeh/modules/notes-id.php
// Procedural four-image musical notes and rests.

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
$moduleTitle = 'Identifying Musical Notes and Rests';
$moduleId = basename(__FILE__);
$sessionKey = 'mod_' . md5($moduleId);
$grd = (int)($_SESSION['user_grade'] ?? 0);
if ($grd < 0 || $grd > 10) $grd = 0;
$lvl = 'Easy';
$_SESSION['level'] = $lvl;
function ni_h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$tier = 'all';
function ni_generate(int $grd): array {
    $symbols = ['notee'=>'eighth note', 'noteq'=>'quarter note', 'noteh'=>'half note', 'notew'=>'whole note', 'reste'=>'eighth rest', 'restq'=>'quarter rest', 'resth'=>'half rest', 'restw'=>'whole rest'];
    $images = [];
    $labels = [];
    for ($i = 0; $i < 4; $i++) {
        $symbol = array_rand($symbols);
        $images[] = 'qimages/music/' . $symbol . '.jpg';
        $labels[] = $symbols[$symbol];
    }
    $correct = implode(', ', $labels);
    $choices = [$correct];
    // Preserve the legacy distractor positions, excluding the correct symbol.
    for ($i = 1; $i < 4; $i++) {
        $wrong = $labels;
        $alternatives = array_values(array_diff(array_values($symbols), [$labels[$i]]));
        $wrong[$i] = $alternatives[array_rand($alternatives)];
        $choices[] = implode(', ', $wrong);
    }
    shuffle($choices);
    return ['images'=>$images, 'correct'=>$correct, 'choices'=>$choices];
}
$result = null;
$scorer = null;
if (isset($_GET['ansclick'], $_GET['qid'], $_SESSION[$sessionKey]['current']) && !isset($_POST['Submit2'])
    && is_string($_GET['ansclick']) && is_string($_GET['qid'])
    && $_GET['qid'] === ($_SESSION[$sessionKey]['current']['qid'] ?? null)
    && ($_SESSION[$sessionKey]['current']['tier'] ?? null) === $tier
    && in_array($_GET['ansclick'], $_SESSION[$sessionKey]['current']['choices'], true)) {
    $cur = $_SESSION[$sessionKey]['current'];
    $clicked = $_GET['ansclick'];
    $scorer = new Scorer($conn, $moduleId);
    $isCorrect = $scorer->processAnswer($clicked, $cur['correct'], $cur['lvl']);
    $result = ['correct'=>$isCorrect, 'clicked'=>$clicked, 'cur'=>$cur];
    unset($_SESSION[$sessionKey]['current']);
}
if ($result === null && (isset($_POST['Submit2']) || !isset($_SESSION[$sessionKey]['current']) || $_SESSION[$sessionKey]['current']['tier'] !== $tier)) {
    $used = $_SESSION[$sessionKey]['used'][$tier] ?? [];
    // Avoid repeating an identical image sequence; bounded retries for small pools.
    for ($attempt = 0; $attempt < 100; $attempt++) {
        $entry = ni_generate($grd);
        $key = implode('|', $entry['images']);
        if (!in_array($key, $used, true)) break;
    }
    if ($attempt === 100) $used = [];
    $used[] = $key;
    if (count($used) > 500) $used = array_slice($used, -300);
    $_SESSION[$sessionKey]['used'][$tier] = $used;
    $_SESSION[$sessionKey]['current'] = $entry + ['tier'=>$tier, 'lvl'=>$lvl, 'qid'=>bin2hex(random_bytes(16))];
}
$cur = $result !== null ? $result['cur'] : $_SESSION[$sessionKey]['current'];
$theme = [];
render_header($moduleTitle, $moduleTitle, $theme);
?>
<div style="padding:0 10px;text-align:center;font-family:Arial,sans-serif;">
<form method="post" action="<?php echo ni_h($_SERVER['PHP_SELF']); ?>">
<?php if ($result !== null): ?>
<p style="font-size:14pt;color:#666;margin:20px auto 10px;max-width:450px;">Your answer is: <strong style="color:#0000CC;"><?php echo ni_h($result['clicked']); ?></strong>.</p>
<p style="font-size:16pt;font-weight:700;color:<?php echo $result['correct'] ? '#006600' : '#CC0000'; ?>;margin:10px auto;"><?php echo $result['correct'] ? '&#9989; That is correct!' : '&#10060; That is incorrect.'; ?></p>
<?php endif; ?>
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:3px;max-width:450px;margin:30px auto 20px;align-items:center;">
<?php foreach ($cur['images'] as $i => $img): ?>
<img src="<?php echo ni_h($img); ?>" alt="Pattern image <?php echo $i+1; ?>" style="display:block;width:100%;height:auto;box-sizing:border-box;border:1px solid #888;">
<?php endforeach; ?>
</div>
<?php if ($result !== null): ?>
<div style="max-width:450px;margin:20px auto;font-size:16pt;color:#800080;line-height:1.5;"><strong>Answer:</strong><br><strong style="color:#CC0066;"><?php echo ni_h($cur['correct']); ?></strong>.</div>
<?php else: ?>
<p style="font-size:15pt;color:#800080;font-weight:600;line-height:1.3;text-wrap:balance;margin:40px auto;max-width:450px;">Identify the series of notes shown above.</p>
<div style="display:grid;grid-template-columns:minmax(0,1fr);gap:16px;width:max-content;max-width:100%;margin:40px auto 0;">
<?php foreach ($cur['choices'] as $choice): ?>
<a href="?ansclick=<?php echo urlencode($choice); ?>&amp;qid=<?php echo $cur['qid']; ?>" style="display:flex;align-items:center;justify-content:center;min-width:0;max-width:450px;min-height:54px;padding:12px 18px;border:2px solid #888888;border-radius:8px;background:#fff;text-decoration:none;color:#0000CC;font-family:Arial,sans-serif;font-size:16pt;font-weight:500;text-align:center;overflow-wrap:anywhere;box-sizing:border-box;line-height:1.3;"><?php echo ni_h($choice); ?></a>
<?php endforeach; ?>
</div>
<?php endif; ?>
<input type="submit" name="Submit2" value="New Question" style="margin:40px 0 20px;font-family:Arial,sans-serif;">
</form><br>
<?php render_score_box(); ?>
</div>
<?php
if ($scorer !== null) $scorer->outputConsoleDebug();
$conn->close();
render_footer();
