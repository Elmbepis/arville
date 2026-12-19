<?php
declare(strict_types=1);

// Place in the KPluz root beside login.php. The default connection matches
// the quiz page. Existing environment or connection-file settings can override it.
const REPORT_EASY_POINTS = 1;
const REPORT_HARD_POINTS = 2;

session_name('KPLUZ_SESSION');
session_start();
header('Cache-Control: private, no-store');
header('Content-Type: text/html; charset=UTF-8');

if (($_SESSION['logged_in'] ?? false) !== true) {
    header('Location: login.php');
    exit;
}

$studentId = (int) ($_SESSION['user_id'] ?? 0);
$username = trim((string) ($_SESSION['user_name'] ?? $_SESSION['username'] ?? ''));
$sessionGrade = $_SESSION['user_grade'] ?? $_SESSION['grade'] ?? null;
session_write_close();

$requestedSubject = $_GET['subject'] ?? null;
if (!is_string($requestedSubject) || !preg_match('/\A[a-z0-9][a-z0-9_-]*\z/i', $requestedSubject)) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Open the report card from a KPluz subject menu.');
}
$subject = strtolower($requestedSubject);

function reportEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function reportGrade($value): ?int
{
    $grade = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    return $grade === false ? null : $grade;
}

function reportSubjectLabel(string $subject): string
{
    $names = [
        'ap' => 'Araling Panlipunan',
        'esp' => 'Edukasyon sa Pagpapakatao',
        'epp' => 'Edukasyong Pantahanan at Pangkabuhayan',
        'mapeh' => 'MAPEH',
        'tle' => 'TLE',
        'ict' => 'ICT',
        'gmrc' => 'GMRC',
    ];
    return $names[$subject] ?? ucwords(str_replace(['-', '_'], ' ', $subject));
}

function reportModuleLabel(array $module): string
{
    foreach (['title', 'module_title', 'name', 'module_name', 'label'] as $field) {
        $label = trim((string) ($module[$field] ?? ''));
        if ($label !== '') {
            return $label;
        }
    }

    $key = trim((string) ($module['module_key'] ?? ''));
    if ($key === '') {
        $url = (string) ($module['url'] ?? '');
        parse_str((string) parse_url($url, PHP_URL_QUERY), $params);
        $path = $params['m'] ?? $params['mfile'] ?? parse_url($url, PHP_URL_PATH);
        $key = preg_replace('/\.php$/i', '', basename(is_string($path) ? $path : ''));
    }
    return $key !== '' ? ucwords(str_replace(['-', '_'], ' ', $key)) : 'Module ' . $module['id'];
}

function reportPercent(int $correct, int $answered): string
{
    if ($answered === 0) {
        return '—';
    }
    if ($correct > 0 && $correct < $answered) {
        $percentage = round(100 * $correct / $answered, 1);
        if ($percentage === 0.0) {
            return '<0.1%';
        }
        if ($percentage === 100.0) {
            return '>99.9%';
        }
    }
    return rtrim(rtrim(number_format(100 * $correct / $answered, 1), '0'), '.') . '%';
}

function reportBarImages(): array
{
    $images = [];
    foreach ([0, 20, 40, 60, 80, 100] as $level) {
        $filename = sprintf('score-%03dh.jpg', $level);
        foreach (['math/images/', 'images/', '../math/images/'] as $folder) {
            $path = $folder . $filename;
            if (is_file(__DIR__ . '/' . $path)) {
                $images[$level] = $path;
                break;
            }
        }
    }
    return $images;
}

function reportBarLevel(int $earned, int $possible): int
{
    $accuracy = $possible > 0 ? round(100 * $earned / $possible) : 0;
    // The legacy report fills the bar based on accuracy and weighted practice up to 35 points.
    $progress = $accuracy * min($possible / 35, 1);
    foreach ([0 => 0, 15 => 20, 30 => 40, 50 => 60] as $limit => $level) {
        if ($progress <= $limit) {
            return $level;
        }
    }
    return $progress < 75 ? 80 : 100;
}

function reportScoreCells(array $scores, array $barImages = []): void
{
    [$easyCorrect, $easyAnswered, $hardCorrect, $hardAnswered] = $scores;
    $earned = REPORT_EASY_POINTS * $easyCorrect + REPORT_HARD_POINTS * $hardCorrect;
    $possible = REPORT_EASY_POINTS * $easyAnswered + REPORT_HARD_POINTS * $hardAnswered;
    foreach ([[$easyCorrect, $easyAnswered], [$hardCorrect, $hardAnswered]] as [$correct, $answered]) {
        if ($answered === 0) {
            echo '<td class="empty" aria-label="No attempts">—</td>';
            continue;
        }
        echo '<td><strong class="raw-score">' . number_format($correct) . ' / ' . number_format($answered) . '</strong>'
            . '<span class="accuracy">' . reportEscape(reportPercent($correct, $answered)) . '</span></td>';
    }
    echo '<td>';
    if ($possible === 0) {
        echo '<span class="empty" aria-label="No attempts">—</span>';
    } else {
        echo '<strong class="raw-score">' . number_format($earned) . ' / ' . number_format($possible) . '</strong>'
            . '<span class="accuracy">' . reportEscape(reportPercent($earned, $possible)) . '</span>';
    }
    echo '</td><td class="progress-cell">';
    $level = reportBarLevel($earned, $possible);
    $bar = $barImages[$level] ?? null;
    if ($bar !== null) {
        echo '<img class="score-bar" src="' . reportEscape($bar) . '" alt="Progress bar: ' . $level . '% filled">';
    }
    echo '</td>';
}

function reportDbConnection(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $configPath = getenv('KPLUZ_DB_CONFIG');
    $localConfig = __DIR__ . '/report-card-db.php';
    if ($configPath === false || $configPath === '') {
        $configPath = is_file($localConfig) ? $localConfig : '';
    }

    if ($configPath !== '') {
        if (!is_file($configPath) || !is_readable($configPath)) {
            throw new RuntimeException('The KPluz database connection file cannot be read.');
        }
        $connection = require $configPath;
        $connection = $connection instanceof mysqli ? $connection : ($conn ?? $db ?? null);
        if (!$connection instanceof mysqli) {
            throw new RuntimeException('The connection file must supply a mysqli connection.');
        }
        $connection->select_db('kpluz0');
        return $connection;
    }

    $dbUser = getenv('KPLUZ_DB_USER');
    if ($dbUser === false || $dbUser === '') {
        return new mysqli("localhost", "root", "AcadeV25!", "kpluz0");
    }
    return new mysqli(
        getenv('KPLUZ_DB_HOST') ?: 'localhost',
        $dbUser,
        (string) getenv('KPLUZ_DB_PASSWORD'),
        'kpluz0',
        (int) (getenv('KPLUZ_DB_PORT') ?: 3306)
    );
}

$grade = reportGrade($sessionGrade);
$modules = [];
$error = null;

try {
    if ($studentId < 1 && $username === '') {
        header('Location: login.php');
        exit;
    }

    $db = reportDbConnection();
    $db->set_charset('utf8mb4');

    if ($studentId > 0) {
        $student = $db->prepare('SELECT id, username, grade FROM users WHERE id = ?');
        $student->bind_param('i', $studentId);
    } else {
        $student = $db->prepare('SELECT id, username, grade FROM users WHERE username = ?');
        $student->bind_param('s', $username);
    }
    $student->execute();
    $student->bind_result($accountId, $accountUsername, $accountGrade);
    if ($student->fetch() !== true) {
        header('Location: login.php');
        exit;
    }
    $student->close();
    $studentId = (int) $accountId;
    $username = (string) $accountUsername;
    $grade = $grade ?? reportGrade($accountGrade);

    if ($grade === null) {
        $error = 'No grade level is set for this account.';
    } else {
        // Scorer resolves module IDs without a grade filter. A subject/module_key
        // can be registered under more than one ID across grades, so count its
        // saved results under the active listing for the selected grade.
        $statement = $db->prepare(<<<'SQL'
            SELECT m.*,
                   COALESCE(r.easy_correct, 0) AS report_easy_correct,
                   COALESCE(r.easy_answered, 0) AS report_easy_answered,
                   COALESCE(r.hard_correct, 0) AS report_hard_correct,
                   COALESCE(r.hard_answered, 0) AS report_hard_answered
            FROM modules AS m
            LEFT JOIN (
                SELECT listed.id,
                       SUM(t.easy_score) AS easy_correct,
                       SUM(t.easy_qnum) AS easy_answered,
                       SUM(t.hard_score) AS hard_correct,
                       SUM(t.hard_qnum) AS hard_answered
                FROM test_results AS t
                JOIN modules AS scored ON scored.id = t.module_id
                JOIN modules AS listed
                  ON listed.id = scored.id
                  OR (listed.subject = scored.subject
                      AND listed.module_key = scored.module_key
                      AND listed.module_key <> '')
                WHERE t.user_id = ? AND listed.grade = ? AND listed.subject = ? AND listed.is_active = 1
                GROUP BY listed.id
            ) AS r ON r.id = m.id
            WHERE m.grade = ? AND m.subject = ? AND m.is_active = 1
            ORDER BY m.section_order, m.module_order, m.id
            SQL
        );
        $statement->bind_param('iisis', $studentId, $grade, $subject, $grade, $subject);
        $statement->execute();
        $result = $statement->get_result();
        while ($module = $result->fetch_assoc()) {
            $key = strtolower(trim((string) $module['module_key']));
            $moduleKey = $key === '' ? 'id:' . $module['id'] : 'key:' . $key;
            if (isset($modules[$moduleKey])) {
                continue;
            }

            $modules[$moduleKey] = [
                'label' => reportModuleLabel($module),
                'scores' => [
                    (int) $module['report_easy_correct'],
                    (int) $module['report_easy_answered'],
                    (int) $module['report_hard_correct'],
                    (int) $module['report_hard_answered'],
                ],
            ];
        }
        $statement->close();
    }
    $db->close();
} catch (Throwable $exception) {
    error_log('KPluz report card: ' . $exception->getMessage());
    http_response_code(500);
    $error = 'The report card is temporarily unavailable. Please try again later.';
}

$gradeLabel = $grade === 0 ? 'Kindergarten' : 'Grade ' . $grade;
$subjectLabel = reportSubjectLabel($subject);
$reportTitle = 'My ' . $subjectLabel . ' Report Card';
$navLinks = [
    [133, 'how-to-use-kpluz.php', 'How to Use KPluz'],
    [133, 'bluebars_student.php', 'Blue Bars'],
    [133, 'programs.php', 'Programs'],
    [134, 'community.php', 'Community'],
    [134, 'contact.php', 'Contact'],
    [134, 'logout.php', 'Log Out'],
];
$barImages = reportBarImages();
// Subject-specific legacy header; shared Math middle and bottom frame.
$topFolders = [
    'math' => 'math/images/',
    'english' => 'English/images/',
    'science' => 'science/images/',
    'filipino' => 'Filipino/images/',
    'ap' => 'AP/images/',
    'araling-panlipunan' => 'AP/images/',
    'mapeh' => 'mapeh/images/',
    'tle' => 'tle/images/',
    'epp' => 'tle/images/',
    'gmrc' => 'gmrc/images/',
];
$frameFolder = 'math/images/';
$topFolder = $topFolders[$subject] ?? '';
$frameTop = $topFolder . 'report-card-top-' . $grade . '.jpg';
$frameMiddle = $frameFolder . 'report-card-middle.jpg';
$frameBottom = $frameFolder . 'report-card-bottom.jpg';
$hasFrame = $topFolder !== '' && $grade !== null && $grade >= 0 && $grade <= 12
    && is_file(__DIR__ . '/' . $frameTop)
    && is_file(__DIR__ . '/' . $frameMiddle)
    && is_file(__DIR__ . '/' . $frameBottom);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= reportEscape($reportTitle) ?> | KPluz</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; padding-top: 20px; background: #fff url('images/bluetop-bg.jpg') repeat-x top left;
            color: #333333; font: 11pt/1.4 Arial, sans-serif;
        }
        .site-header, .report-viewport { overflow-x: auto; }
        .site-header { margin-bottom: 20px; }
        .site-nav table { width: 900px; margin: 0 auto; border-collapse: collapse; }
        .site-nav td { padding: 0; vertical-align: top; line-height: 0; }
        .site-nav img { display: block; width: auto; height: auto; border: 0; }
        .site-nav a:hover .nav-art, .site-nav a:focus-visible .nav-art { content: var(--hover-art); }
        .site-nav a:active .nav-art { content: var(--active-art); }
        main { width: 800px; margin: 0 auto 36px; background: #fff; }
        .frame-cap { display: block; width: 800px; height: auto; border: 0; }
        .frame-middle { width: 800px; background: #fff; }
        .has-frame .frame-middle {
            background: #fff url('math/images/report-card-middle.jpg') repeat-y top center;
            background-size: 800px auto;
        }
        .report-header { padding: 20px 15px 20px; text-align: center; }
        .report-body { padding: 20px 0 32px; }
        .report-footer { background: #0086CE; color: white; text-align: center; padding: 5px 0; font-size: 10pt; }
        .report-footer a { color: inherit; font-weight: bold; }
        h1, p { margin: 0; }
        h1 { font: 700 18pt/1.2 Arial, sans-serif; color: #000080; }
        .message { padding: 18px; text-align: center; }
        .score-table {
            width: 84%; border-collapse: collapse; font-size: 11pt;
            font-variant-numeric: tabular-nums; margin: 0 auto; table-layout: fixed;
        }
        .score-table thead th { color: #000080; font-weight: 700; padding-bottom: 18px; }
        .score-table th, .score-table td {
            padding: 6px; text-align: center; vertical-align: middle;
        }
        .score-table th:first-child { text-align: left; overflow-wrap: anywhere; }
        .score-table tbody th { color: #333333; font-weight: 600; }
        .raw-score { display: block; font-size: 11pt; font-weight: 600; line-height: 1.25; color: #800080; overflow-wrap: anywhere; }
        .accuracy { display: block; font-size: 11pt; font-weight: 600; color: #CC0066; }
        .score-bar { display: block; max-width: 100%; height: auto; margin-left: auto; }
        .empty { color: #444444; font-weight: 600; }
        @media print {
            body, main { background: #fff; }
            .report-viewport { overflow: visible; }
            .site-header, .frame-cap { display: none; }
            .has-frame .frame-middle { background: #fff; }
            .score-table tr { break-inside: avoid; }
            .score-table thead { display: table-header-group; }
        }
    </style>
</head>
<body>
<header class="site-header">
    <nav class="site-nav" aria-label="KPluz navigation">
        <table role="presentation" cellspacing="0" cellpadding="0">
            <tr>
                <td width="193">
                    <a href="app/menu.php"><img src="images/header-logo.jpg" alt="KPluz Logo"></a>
                </td>
                <?php foreach ($navLinks as $index => [$width, $href, $label]): ?>
                    <?php $image = 'images/header' . ($index + 1); ?>
                    <td width="<?= $width ?>">
                        <a href="<?= reportEscape($href) ?>" style="--hover-art:url('<?= $image ?>b.jpg');--active-art:url('<?= $image ?>c.jpg')">
                            <img class="nav-art" src="<?= $image ?>a.jpg" alt="<?= reportEscape($label) ?>">
                        </a>
                    </td>
                <?php endforeach; ?>
            </tr>
        </table>
    </nav>
</header>
<div class="report-viewport">
    <main<?= $hasFrame ? ' class="has-frame"' : '' ?>>
        <?php if ($hasFrame): ?>
            <img class="frame-cap" src="<?= reportEscape($frameTop) ?>" alt="">
        <?php endif; ?>
        <div class="frame-middle">
        <?php if (!$hasFrame): ?>
        <header class="report-header">
            <h1><?= reportEscape($reportTitle) ?></h1>
        </header>
        <?php endif; ?>
        <div class="report-body">
            <?php if ($error !== null): ?>
                <p class="message"><?= reportEscape($error) ?></p>
            <?php elseif (!$modules): ?>
                <p class="message">No active modules are listed for <?= reportEscape($gradeLabel . ' ' . $subjectLabel) ?>.</p>
            <?php else: ?>
                <div class="subject">
                    <table class="score-table" aria-label="<?= reportEscape($subjectLabel . ' scores') ?>">
                        <colgroup>
                            <col style="width: 33%">
                            <col style="width: 14%">
                            <col style="width: 14%">
                            <col style="width: 16%">
                            <col style="width: 23%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th scope="col">Topic</th>
                                <th scope="col">Easy</th>
                                <th scope="col">Hard</th>
                                <th scope="col">Weighted</th>
                                <th scope="col">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modules as $module): ?>
                                <tr>
                                    <th scope="row"><?= reportEscape($module['label']) ?></th>
                                    <?php reportScoreCells($module['scores'], $barImages); ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        </div>
        <?php if ($hasFrame): ?>
            <img class="frame-cap" src="<?= reportEscape($frameBottom) ?>" alt="">
        <?php endif; ?>
        <footer class="report-footer">
            Copyright 2010 <a href="home-subj.php?subj=<?= rawurlencode($subject) ?>">KPluz.com</a>. All Rights Reserved.
        </footer>
    </main>
</div>
</body>
</html>
