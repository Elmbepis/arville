<?php
/**
 * School AI Virtual Teacher — standalone classroom.
 * Place in school_ai/teacher/classroom.php.
 * Discovers presentations by subject and grade range; original lessons remain untouched.
 * Local development prototype; add authentication before public deployment.
 */
declare(strict_types=1);

$schoolRoot = dirname(__DIR__);
$arvilleRoot = dirname($schoolRoot);
$universePath = $arvilleRoot . '/universe';
$universeUrl = '../../universe/';
// When deploying on a separate domain, expose the shared universe directory
// via an Nginx alias and change $universeUrl (e.g. '/universe/').
function vt_h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function vt_json_file(string $path): array {
    if (!is_readable($path)) return [];
    $data = json_decode((string) file_get_contents($path), true);
    return is_array($data) ? $data : [];
}
function vt_string_param(string $name, string $fallback): string {
    return isset($_GET[$name]) && is_string($_GET[$name]) ? $_GET[$name] : $fallback;
}
function vt_clean(string $s): string {
    $s = preg_replace('/\[\[[a-z0-9_]+\|([^\]]+)\]\]/i', '$1', $s) ?? $s;
    $s = str_replace(['**', '__', '`'], '', $s);
    return trim($s);
}
// Build short spoken segments from the existing Markdown-like text.
// Headings remain visible on the board; bullet markers are not narrated.
function vt_segments(string $raw, string $defaultTitle): array {
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
    $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    $title = $defaultTitle;
    $section = $title;
    $segments = [];
    $hasTitle = false;
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') continue;
        if (preg_match('/^#\s+(.+)$/', $line, $m) && !$hasTitle && !$segments) {
            $title = vt_clean($m[1]);
            $section = $title;
            $hasTitle = true;
            continue;
        }
        if (preg_match('/^#{1,6}\s+(.+)$/', $line, $m)) {
            $section = vt_clean($m[1]);
            continue;
        }
        $line = preg_replace('/^(?:[-*]\s+|\d+\.\s+)/', '', $line) ?? $line;
        $line = vt_clean($line);
        if ($line === '') continue;
        // Keep each utterance short; preserve punctuation and words.
        $sentences = preg_split('/(?<=[.!?])\s+(?=[\p{L}\p{N}“"\x27])/u', $line) ?: [$line];
        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            if ($sentence === '') continue;
            $words = preg_split('/\s+/u', $sentence) ?: [$sentence];
            foreach (array_chunk($words, 36) as $part) {
                $text = implode(' ', $part);
                $segments[] = ['heading' => $section, 'text' => $text];
            }
        }
    }
    if ($segments) {
        array_unshift($segments, ['heading' => $title, 'text' => 'Hello, class! Today we will learn about ' . rtrim($title, '.!?') . '.']);
    }
    return ['title' => $title, 'segments' => $segments];
}

// Read the authored slide deck without altering the original reading lesson.
// Missing or invalid decks are excluded from the available presentations.
function vt_presentation(string $folder, string $url, string $defaultTitle): ?array {
    $file = $folder . '/script.json';
    if (!is_file($file) || !is_readable($file)) return null;
    $raw = file_get_contents($file);
    if ($raw === false) return null;
    if (substr($raw, 0, 3) === "\xEF\xBB\xBF") $raw = substr($raw, 3);
    $data = json_decode($raw, true);
    if (!is_array($data) || !is_array($data['segments'] ?? null) || !$data['segments']) return null;

    $title = is_string($data['title'] ?? null) && trim($data['title']) !== ''
        ? trim($data['title']) : $defaultTitle;
    $segments = [];
    foreach ($data['segments'] as $slide) {
        // Reject a malformed deck rather than silently skipping part of the lesson.
        if (!is_array($slide) || !is_string($slide['text'] ?? null) || trim($slide['text']) === '') return null;
        $text = trim($slide['text']);
        $segment = [
            'heading' => is_string($slide['heading'] ?? null) && trim($slide['heading']) !== ''
                ? trim($slide['heading']) : $title,
            'text' => $text,
            'display' => is_string($slide['display'] ?? null) && trim($slide['display']) !== ''
                ? trim($slide['display']) : '',
        ];
        $image = $slide['image'] ?? null;
        if (is_string($image)) {
            $image = trim($image);
            // Local image in the lesson folder (recommended for offline use).
            if ($image !== '' && $image === basename($image)
                && strpos($image, '/') === false && strpos($image, chr(92)) === false
                && strpos($image, chr(0)) === false
                && preg_match('/\.(?:png|jpe?g|webp|gif|bmp)$/iD', $image)
                && is_file($folder . '/' . $image) && is_readable($folder . '/' . $image)) {
                $segment['image'] = $url . rawurlencode($image);
            } elseif (filter_var($image, FILTER_VALIDATE_URL) !== false) {
                // Direct remote image URLs. The browser, not PHP, loads them.
                $parts = parse_url($image);
                if (is_array($parts) && in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
                    && !empty($parts['host']) && !isset($parts['user']) && !isset($parts['pass'])) {
                    $segment['image'] = $image;
                }
            } elseif (substr($image, 0, 1) === '/' && substr($image, 0, 2) !== '//'
                && strpos($image, chr(92)) === false && !preg_match('/[\x00-\x20\x7F]/', $image)) {
                // A root-relative URL to an image in another folder on this site.
                $segment['image'] = $image;
            }
        }
        $segments[] = $segment;
    }
    return ['title' => $title, 'segments' => $segments];
}

// Subject and grade-range lesson library.
$subjects = [
    'science'     => 'Science',
    'mathematics' => 'Mathematics',
    'english'     => 'English',
    'filipino'    => 'Filipino',
    'ap'          => 'Araling Panlipunan',
    'mapeh'       => 'MAPEH',
    'tle'         => 'TLE'
];

$subject = strtolower(vt_string_param('subject', 'science'));
if ($subject === 'math') $subject = 'mathematics';
if (!isset($subjects[$subject])) $subject = 'science';

// Accept grade or the KPluz grd parameter. Default to Grade 3.
$gradeValue = vt_string_param('grade', vt_string_param('grd', '3'));
$grade = preg_match('/^(?:[1-9]|10)$/D', $gradeValue) ? (int)$gradeValue : null;

$gradeBand = '';
if ($grade !== null) {
    if ($grade <= 2) {
        $gradeBand = 'grade1_2';
    } elseif ($grade <= 4) {
        $gradeBand = 'grade3_4';
    } elseif ($grade <= 6) {
        $gradeBand = 'grade5_6';
    } else {
        $gradeBand = 'grade7_10';
    }
}

// Only discover valid presentation scripts in the selected subject and band.
// Legacy reading lessons and flat presentation folders are left untouched.
$topics = [];
if ($gradeBand !== '') {
    $root = __DIR__ . '/presentations/' . $subject . '/' . $gradeBand;
    $baseUrl = 'presentations/' . $subject . '/' . $gradeBand . '/';

    foreach (glob($root . '/*', GLOB_ONLYDIR) ?: [] as $folder) {
        $id = basename($folder);
        if (!preg_match('/^[a-z0-9_-]+$/D', $id)) continue;

        $label = ucwords(str_replace('_', ' ', $id));
        $presentation = vt_presentation(
            $folder,
            $baseUrl . rawurlencode($id) . '/',
            $label
        );
        if ($presentation === null) continue;

        $topics[$id] = [
            'label' => $presentation['title'],
            'domain' => $subjects[$subject],
            'presentation' => $presentation
        ];
    }
}

$topic = vt_string_param('topic', 'animal_adaptation');
if (!isset($topics[$topic])) {
    $topic = (string)(array_key_first($topics) ?? '');
}

$lesson = ['title' => 'Virtual classroom', 'segments' => []];
if ($topic !== '') {
    $lesson = $topics[$topic]['presentation'];
}

// The default profile below comes directly from room6.js. Other discovered
// GLBs can be previewed, but the mouth overlay is off until calibrated.
$profiles = vt_json_file(__DIR__ . '/config/avatars.json');
$default = [
    'label' => 'Original girl (test avatar)', 'model' => 'girltalk2.glb',
    'scale' => 2, 'rotationY' => 5, 'offset' => [0, 0, 0],
    'idleAnimation' => 'root_idle_bot_remap',
    'voice' => 'Microsoft Zira', 'language' => 'en-US', 'pitch' => 1, 'rate' => 0.95,
    'mouth' => ['enabled' => true, 'bone' => 'headx', 'radius' => 0.35,
        'position' => [0, 0.2, 0.435], 'rotation' => [0, 0, 0], 'scale' => [0.4, 0.2, 0.2]]
];
$profiles['girltalk2'] = array_replace_recursive($default, is_array($profiles['girltalk2'] ?? null) ? $profiles['girltalk2'] : []);
$avatars = [];
$people = $universePath . '/models/people';
foreach ($profiles as $id => $p) {
    if (!is_string($id) || !preg_match('/^[a-z0-9_-]+$/iD', $id) || !is_array($p)) continue;
    $file = $p['model'] ?? '';
    if (!is_string($file) || $file !== basename($file) || !preg_match('/\.glb$/iD', $file)) continue;
    $p['url'] = $universeUrl . 'models/people/' . rawurlencode($file);
    $p['label'] = (string) ($p['label'] ?? $id);
    $p['available'] = is_file($people . '/' . $file);
    // Only configured profiles explicitly enable the painted mouth.
    $avatars[$id] = $p;
}
$known = array_column($avatars, 'model');
foreach (is_dir($people) ? (scandir($people) ?: []) : [] as $file) {
    if (!preg_match('/\.glb$/iD', $file) || !is_file($people . '/' . $file) || in_array($file, $known, true)) continue;
    $id = 'model_' . substr(hash('sha256', $file), 0, 16);
    $avatars[$id] = [
        'label' => pathinfo($file, PATHINFO_FILENAME) . ' (uncalibrated)',
        'model' => $file, 'url' => $universeUrl . 'models/people/' . rawurlencode($file),
        'available' => true, 'autoFit' => true, 'scale' => 1, 'rotationY' => 0,
        'language' => 'en-US', 'pitch' => 1, 'rate' => 0.95,
        'mouth' => ['enabled' => false]
    ];
}
$selected = vt_string_param('avatar', 'girltalk2');
if (!isset($avatars[$selected])) $selected = 'girltalk2';
$threeUrl = is_file($universePath . '/js/three.min.js')
    ? $universeUrl . 'js/three.min.js'
    : 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
$data = ['avatars' => $avatars, 'selectedAvatar' => $selected, 'lesson' => $lesson, 'universeUrl' => $universeUrl];
$json = json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE);
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>School AI | Virtual Teacher</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#e9eef2;color:#183340;min-height:100vh;display:flex;flex-direction:column}
header{background:#154b58;color:#fff;padding:12px 22px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
header h1{font-size:20px;margin:0}header span{font-weight:normal;color:#d8efeb;font-size:14px}
.settings{display:flex;flex-wrap:wrap;gap:12px;align-items:end;background:#fff;padding:10px 20px;border-bottom:1px solid #cbd5db}
.field{display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:bold;color:#415868;flex:1;min-width:135px}
select,button{font:inherit;border-radius:6px;padding:9px 12px;border:1px solid #a9bcc3;background:white;color:#173a45}
select{width:100%;font-size:14px}button{cursor:pointer;font-weight:bold}button.primary{background:#176c71;border-color:#176c71;color:white}button:disabled{opacity:.46;cursor:default}button:focus-visible,select:focus-visible{outline:3px solid #e9ad44;outline-offset:1px}
main{flex:1;display:flex;flex-direction:column;justify-content:center;align-items:center;min-height:0;padding:12px 18px}
#stage{position:relative;width:min(100%,1328px);aspect-ratio:16/9;max-height:76vh;background:#dce6e9;overflow:hidden;border-radius:10px;box-shadow:0 3px 16px #1b3a491c}
#stage canvas{display:block;width:100%;height:100%}#stage-status{position:absolute;top:12px;left:12px;right:12px;color:#173a45;background:#fffE;padding:9px 12px;border-radius:6px;font-size:14px}
#stage-status:empty{display:none}
.controls{width:min(100%,1328px);display:flex;gap:8px;align-items:center;justify-content:center;flex-wrap:wrap;padding:10px 0}
#progress{color:#3c5865;font-size:13px;min-width:84px;text-align:center}#notice{width:min(100%,1328px);color:#546674;font-size:13px;text-align:center;min-height:18px}
@media(max-width:600px){header{padding:9px 12px}.settings{padding:9px 12px}.field{min-width:115px}main{padding:8px}#stage{max-height:none}.controls button{padding:8px}}
</style>
</head>
<body>
<header><h1>School AI <span> | Virtual Teacher</span></h1><span><?= vt_h($subjects[$subject]) ?></span></header>
<form class="settings" method="get" action="classroom.php" id="lesson-form">
  <label class="field">Subject
    <select name="subject" onchange="this.form.requestSubmit()">
      <?php foreach ($subjects as $key => $name): ?>
        <option value="<?= vt_h($key) ?>"<?= $key === $subject ? ' selected' : '' ?>><?= vt_h($name) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="field">Grade
    <select name="grade" onchange="this.form.requestSubmit()">
      <option value="">Select grade</option>
      <?php for ($g=1; $g<=10; $g++): ?>
        <option value="<?= $g ?>"<?= $grade === $g ? ' selected' : '' ?>>Grade <?= $g ?></option>
      <?php endfor; ?>
    </select>
  </label>
  <label class="field">Lesson
    <select name="topic" id="topic-select"<?= !$topics ? ' disabled' : '' ?>>
      <?php if (!$topics): ?><option>No prepared lessons yet</option><?php endif; ?>
      <?php foreach ($topics as $id => $entry): ?>
        <option value="<?= vt_h($id) ?>"<?= $id === $topic ? ' selected' : '' ?>><?= vt_h($entry['label']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button type="submit">Load lesson</button>
  <label class="field">Avatar
    <select name="avatar" id="avatar-select">
      <?php foreach ($avatars as $id => $p): ?>
        <option value="<?= vt_h($id) ?>"<?= $id === $selected ? ' selected' : '' ?>><?= vt_h($p['label'] . (!$p['available'] ? ' (file missing)' : '')) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
</form>
<main>
<div id="stage" aria-label="3D classroom"><div id="stage-status" role="status">Loading classroom…</div></div>
<div class="controls">
  <button type="button" id="previous" disabled>◀ Previous</button>
  <button type="button" id="play" class="primary" disabled>Start lesson</button>
  <button type="button" id="next" disabled>Next ▶</button>
  <button type="button" id="restart" disabled>Restart</button>
  <button type="button" id="fullscreen">Fullscreen</button>
  <span id="progress">0 / <?= count($lesson['segments']) ?></span>
</div>
<div id="notice" role="status"></div>
</main>
<script id="classroom-data" type="application/json"><?= $json === false ? '{}' : $json ?></script>
<script src="<?= vt_h($threeUrl) ?>"></script>
<script src="<?= vt_h($universeUrl . 'js/GLTFLoader.js') ?>"></script>
<script src="js/classroom.js?v=<?= (int) @filemtime(__DIR__ . '/js/classroom.js') ?>"></script>
</body>
</html>
