<?php
// mapeh/modules/tempo-terms.php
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
$moduleTitle = 'Musical Terms for Tempo and Dynamics';
$moduleId = basename(__FILE__);
$sessionKey = 'mod_' . md5($moduleId);
$grd = (int)($_SESSION['user_grade'] ?? 0);
if ($grd < 0 || $grd > 10) $grd = 0;
$lvl = 'Easy';
$_SESSION['level'] = $lvl;
function tt_h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$banks = [
    4 => [
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast1.mp3', ['moderato', 'largo', 'presto', 'prestissimo']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast4.mp3', ['moderato', 'largo', 'presto', 'prestissimo']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast5.mp3', ['moderato', 'largo', 'presto', 'allegro']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast15.mp3', ['moderato', 'largo', 'presto', 'grave']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast19.mp3', ['moderato', 'largo', 'presto', 'vivace']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast20.mp3', ['moderato', 'largo', 'presto', 'lento']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast9.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast10.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast11.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast12.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast13.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast14.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast22.mp3', ['largo', 'moderato', 'presto', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast23.mp3', ['largo', 'moderato', 'allegro', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast24.mp3', ['largo', 'vivace', 'allegro', 'presto']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast25.mp3', ['largo', 'moderato', 'presto', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast26.mp3', ['largo', 'moderato', 'allegro', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast27.mp3', ['largo', 'vivace', 'allegro', 'presto']],
        ['Which of the following tempo terms applies to a slow song?', 'largo', '', ['largo', 'presto', 'allegro', 'vivace']],
        ['Which of the following tempo terms applies to a fast song?', 'presto', '', ['presto', 'adagio', 'largo', 'lento']],
        ['Which of the following tempo terms applies to a song with an intermediate tempo?', 'moderato', '', ['moderato', 'presto', 'largo', 'lento']],
        ['Which of the following tempo terms applies to a song with an intermediate tempo that is at \'a walking pace\'?', 'andante', '', ['andante', 'presto', 'largo', 'vivace']],
    ],
    5 => [
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast1.mp3', ['moderato', 'largo', 'presto', 'prestissimo']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast4.mp3', ['moderato', 'largo', 'presto', 'prestissimo']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast5.mp3', ['moderato', 'largo', 'presto', 'allegro']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast15.mp3', ['moderato', 'largo', 'presto', 'grave']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast19.mp3', ['moderato', 'largo', 'presto', 'vivace']],
        ['Which of the following tempo terms best applies to the given song?', 'moderato', 'qsounds/slowmodfast20.mp3', ['moderato', 'largo', 'presto', 'lento']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast9.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast10.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast11.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast12.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast13.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'presto', 'qsounds/slowmodfast14.mp3', ['presto', 'moderato', 'largo', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'andante', 'qsounds/slowmodfast2.mp3', ['andante', 'lento', 'vivace', 'presto']],
        ['Which of the following tempo terms best applies to the given song?', 'adagio', 'qsounds/slowmodfast7.mp3', ['adagio', 'presto', 'vivace', 'allegro']],
        ['Which of the following tempo terms best applies to the given song?', 'allegro', 'qsounds/slowmodfast15.mp3', ['allegro', 'moderato', 'largo', 'presto']],
        ['Which of the following tempo terms best applies to the given song?', 'allegro', 'qsounds/slowmodfast16.mp3', ['allegro', 'moderato', 'largo', 'presto']],
        ['Which of the following tempo terms best applies to the given song?', 'allegro', 'qsounds/slowmodfast19.mp3', ['allegro', 'andante', 'largo', 'presto']],
        ['Which of the following tempo terms best applies to the given song?', 'allegro', 'qsounds/slowmodfast20.mp3', ['allegro', 'andante', 'largo', 'presto']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast22.mp3', ['largo', 'moderato', 'presto', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast23.mp3', ['largo', 'moderato', 'allegro', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast24.mp3', ['largo', 'vivace', 'allegro', 'presto']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast25.mp3', ['largo', 'moderato', 'presto', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast26.mp3', ['largo', 'moderato', 'allegro', 'andante']],
        ['Which of the following tempo terms best applies to the given song?', 'largo', 'qsounds/slowmodfast27.mp3', ['largo', 'vivace', 'allegro', 'presto']],
        ['Which of the following tempo terms applies to a slow song?', 'largo', '', ['largo', 'presto', 'allegro', 'vivace']],
        ['Which of the following tempo terms applies to a fast song?', 'presto', '', ['presto', 'adagio', 'largo', 'lento']],
        ['Which of the following tempo terms applies to a song with an intermediate tempo?', 'moderato', '', ['moderato', 'presto', 'largo', 'lento']],
        ['Which of the following tempo terms applies to a song with an intermediate tempo that is at \'a walking pace\'?', 'andante', '', ['andante', 'presto', 'largo', 'vivace']],
        ['Which of the following pairs of tempo terms does not apply to slow songs?', 'presto and vivace', '', ['presto and vivace', 'vivace and lento', 'presto and largo', 'adagio and largo']],
        ['Which of the following musical terms pertains to a gradual decrease in the speed or tempo of a piece of music?', 'ritardando', '', ['ritardando', 'accelerando', 'crescendo', 'decrescendo']],
        ['Which of the following musical terms pertains to a gradual increase in the speed or tempo of a piece of music?', 'accelerando', '', ['accelerando', 'ritardando', 'crescendo', 'decrescendo']],
        ['Which of the following musical terms pertains to a gradual decrease in the loudness of a piece of music?', 'decrescendo', '', ['decrescendo', 'accelerando', 'ritardando', 'crescendo']],
        ['Which of the following musical terms pertains to a gradual increase in the loudness of a piece of music?', 'crescendo', '', ['crescendo', 'accelerando', 'ritardando', 'decrescendo']],
        ['Which of the following terms means quiet?', 'piano', '', ['piano', 'mezzo piano', 'forte', 'mezzo forte']],
        ['Which of the following terms means strong or loud?', 'forte', '', ['forte', 'mezzo piano', 'piano', 'mezzo forte']],
        ['Which of the following terms means moderately quiet?', 'mezzo piano', '', ['mezzo piano', 'piano', 'forte', 'mezzo forte']],
        ['Which of the following terms means moderately loud?', 'mezzo forte', '', ['mezzo forte', 'piano', 'forte', 'mezzo piano']],
    ],
];
// Preserve the two legacy grade banks; use the nearest bank outside their range.
$tier = $grd <= 4 ? 4 : 5;
$questions = $banks[$tier];
$result = null;
$scorer = null;
if (isset($_GET['ansclick'], $_GET['qid'], $_SESSION[$sessionKey]['current'])
    && !isset($_POST['Submit2']) && is_string($_GET['ansclick']) && is_string($_GET['qid'])
    && $_GET['qid'] === ($_SESSION[$sessionKey]['current']['qid'] ?? null)
    && ($_SESSION[$sessionKey]['current']['tier'] ?? null) === $tier
    && in_array($_GET['ansclick'], ($_SESSION[$sessionKey]['current']['choices'] ?? []), true)) {
    $cur = $_SESSION[$sessionKey]['current'];
    $clicked = $_GET['ansclick'];
    $scorer = new Scorer($conn, $moduleId);
    $isCorrect = $scorer->processAnswer($clicked, $cur['correct'], $cur['lvl']);
    $result = ['correct' => $isCorrect, 'clicked' => $clicked, 'cur' => $cur];
    unset($_SESSION[$sessionKey]['current']);
}
if ($result === null && (isset($_POST['Submit2']) || !isset($_SESSION[$sessionKey]['current']) || ($_SESSION[$sessionKey]['current']['tier'] ?? null) !== $tier)) {
    $used = $_SESSION[$sessionKey]['used'][$tier] ?? [];
    $available = array_values(array_diff(array_keys($questions), $used));
    if (!$available) { $used = []; $available = array_keys($questions); }
    $i = $available[array_rand($available)];
    $used[] = $i;
    $_SESSION[$sessionKey]['used'][$tier] = $used;
    [$question, $correct, $audio, $choices] = $questions[$i];
    shuffle($choices);
    $_SESSION[$sessionKey]['current'] = ['question'=>$question, 'correct'=>$correct, 'audio'=>$audio, 'choices'=>$choices, 'lvl'=>$lvl, 'tier'=>$tier, 'qid'=>bin2hex(random_bytes(16))];
}
$cur = $result !== null ? $result['cur'] : $_SESSION[$sessionKey]['current'];
$theme = [];
render_header($moduleTitle, $moduleTitle, $theme);
?>
<div style="padding:0 10px;text-align:center;font-family:Arial,sans-serif;">
<form method="post" action="<?php echo tt_h($_SERVER['PHP_SELF']); ?>">
<?php if ($result !== null): ?>
<p style="font-size:14pt;color:#666;margin:20px auto 10px;max-width:450px;">Your answer is <strong style="color:#0000CC;">'<?php echo tt_h($result['clicked']); ?>'</strong>.</p>
<p style="font-size:16pt;font-weight:700;color:<?php echo $result['correct'] ? '#006600' : '#CC0000'; ?>;margin:10px auto;">
<?php echo $result['correct'] ? '&#9989; That is correct!' : '&#10060; That is incorrect.'; ?></p>
<?php endif; ?>
<?php if ($cur['audio'] !== ''): ?>
<div style="margin:30px auto 20px;max-width:450px;">
<audio controls preload="auto" style="width:100%;max-width:320px;">
<source src="<?php echo tt_h(str_replace(' ', '%20', $cur['audio'])); ?>" type="audio/mpeg">
Your browser does not support audio playback.
</audio>
</div>
<?php endif; ?>
<?php if ($result === null): ?>
<p style="font-size:15pt;color:#800080;font-weight:600;line-height:1.3;text-wrap:balance;margin:40px auto;max-width:450px;"><?php echo $cur['audio'] !== '' ? 'Play the audio, then click on your answer below.' : 'Click on your answer below.'; ?></p>
<?php endif; ?>
<div style="text-align:center;margin:20px auto;">
<span style="display:inline-block !important;width:auto !important;min-width:0 !important;max-width:450px;padding:24px 30px;background:#FCFBE6;border:2px solid #DDD;border-radius:10px;box-sizing:border-box;font-size:17pt;font-weight:700;color:#800080;line-height:1.5;text-wrap:balance;overflow-wrap:anywhere;">
<?php echo tt_h($cur['question']); ?>
</span></div>
<?php if ($result !== null): ?>
<div style="text-align:center;max-width:450px;margin:20px auto;color:#800080;font-size:16pt;"><strong>Answer:<?php if (strlen($cur['correct']) >= 12): ?><br><?php else: ?> <?php endif; ?><span style="color:#CC0066;"><?php echo tt_h(ucfirst($cur['correct'])); ?></span></strong></div>
<?php else: ?>
<div style="display:grid;grid-template-columns:repeat(<?php echo max(array_map('strlen', $cur['choices'])) <= 10 ? 2 : 1; ?>,minmax(0,1fr));gap:16px;width:max-content;max-width:100%;margin:40px auto 0;">
<?php foreach ($cur['choices'] as $choice): ?>
<a href="?ansclick=<?php echo urlencode($choice); ?>&amp;qid=<?php echo tt_h($cur['qid']); ?>" style="display:flex;align-items:center;justify-content:center;min-width:0;min-height:54px;padding:12px 18px;border:2px solid #888888;border-radius:8px;background:#fff;text-decoration:none;color:#0000CC;font-family:Arial,sans-serif;font-size:16pt;font-weight:700;text-align:center;overflow-wrap:anywhere;box-sizing:border-box;line-height:1.3;"><?php echo tt_h($choice); ?></a>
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
