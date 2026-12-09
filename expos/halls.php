<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$industryNames = [
    1 => 'Food and Beverage',
    2 => 'Real Estate',
    3 => 'Home Furnishings',
    4 => 'Hospitality',
    5 => 'Business Franchise',
    6 => 'Electric Vehicle',
    7 => 'Fashion and Apparel',
    8 => 'Beauty and Wellness',
    9 => 'Sports, Pets, and Hobbies',
];
$industryId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$heading = 'Trade Halls';
$message = '';
$halls = [];
if (!is_int($industryId) || !isset($industryNames[$industryId])) {
    http_response_code(404);
    $message = 'Industry not found. Choose an industry from the homepage.';
} else {
    $heading = $industryNames[$industryId] . ' Expos';
    try {
		$configPath = getenv('EXPOZ365_DB_CONFIG') ?: (
    PHP_OS_FAMILY === 'Windows'
        ? 'F:/xampp/expoz365-db.php'
        : '/var/www/expoz365-db.php'
);
        if (!is_readable($configPath)) {
            throw new RuntimeException('Directory database configuration is unavailable.');
        }
        $config = require $configPath;
        $pdo = new PDO($config['dsn'], $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        $statement = $pdo->prepare("
            SELECT id, title
            FROM worlds
            WHERE industry = :industry AND active = 1 AND world_type = 'hall'
            ORDER BY title, id
        ");
        $statement->bindValue(':industry', $industryId, PDO::PARAM_INT);
        $statement->execute();
        $halls = $statement->fetchAll();
        if (!$halls) {
            $message = 'There are no open trade halls in this industry yet.';
        }
    } catch (Throwable $error) {
        error_log('Expoz365 hall directory error: ' . $error->getMessage());
        http_response_code(503);
        $message = 'The hall directory is temporarily unavailable. Please try again later.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($heading) ?> | Expoz365</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #edf0f4; color: #10263d; font: 16px/1.5 Arial, sans-serif; }
        a { color: inherit; }
        a:focus-visible { outline: 3px solid #ad8038; outline-offset: 4px; }
        .wrap { width: min(1160px, 92%); margin-inline: auto; }
        header { padding: 22px 0 clamp(38px, 7vw, 76px); color: white; background: radial-gradient(ellipse at 85% 70%, #22547c, transparent 55%), #081e35; border-bottom: 2px solid #d9ae65; }
        nav { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .brand { font: bold clamp(25px, 5vw, 34px)/1 Arial, sans-serif; letter-spacing: -.04em; text-decoration: none; }
        .brand span { color: #e5bd79; }
        .back { color: #ffe2ac; text-underline-offset: .25em; }
        h1 { margin: clamp(36px, 7vw, 76px) 0 0; font: normal clamp(32px, 6vw, 62px)/1.12 Georgia, serif; text-wrap: balance; }
        main { padding-block: clamp(30px, 5vw, 55px); }
.grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px 100px;
    max-width: 980px;
    margin: 0 auto;
}

.hall {
    display: flex;
    flex-direction: column;
    max-width: 460px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #d9c49e;
    border-radius: 12px;
    text-decoration: none;
}
@media (max-width: 650px) {
    .grid {
        grid-template-columns: 1fr;
        max-width: 460px;
    }
}
        .hall img, .placeholder { width: 100%; aspect-ratio: 460 / 185; display: block; object-fit: contain; background: #08243b; }
        .placeholder { border-bottom: 2px solid #d9ae65; background: radial-gradient(ellipse at 85% 80%, #22547c, transparent 70%), #08243b; }
        .card-copy { display: flex; flex: 1; flex-direction: column; padding: 20px 24px; }
        h2 { margin: 0 0 16px; font: normal 27px/1.2 Georgia, serif; }
        .enter { display: flex; justify-content: space-between; gap: 12px; margin-top: auto; border-top: 1px solid #e6dfd3; padding-top: 14px; font-weight: bold; }
        .hall:hover .enter { color: #80541b; }
        .message { max-width: 58ch; margin: 0; padding: 20px 24px; border: 1px solid #d9c49e; border-radius: 12px; background: #fff; }
.hall h2,
.hall h3 {
    font-family: "Segoe UI", Tahoma, sans-serif;
    font-weight: 500;
    font-size: 24px;
}    </style>
</head>
<body>
    <header>
        <div class="wrap">
            <nav aria-label="Main navigation">
                <a class="brand" href="index.php">Expoz<span>365</span></a>
                <a class="back" href="index.php#halls">All industries</a>
            </nav>
            <h1><?= escape($heading) ?></h1>
        </div>
    </header>
    <main class="wrap">
        <?php if ($message !== ''): ?>
            <p class="message"><?= escape($message) ?></p>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($halls as $hall): ?>
                    <?php
                    $worldId = (int) $hall['id'];
                    $icon = "images/halls/hall-{$worldId}.png";
                    $hasIcon = is_file(__DIR__ . '/' . $icon);
                    ?>
                    <a class="hall" href="hall.htm?id=<?= $worldId ?>">
                        <?php if ($hasIcon): ?>
                            <img src="<?= escape($icon) ?>" alt="" width="460" height="185" loading="lazy">
                        <?php else: ?>
                            <div class="placeholder" aria-hidden="true"></div>
                        <?php endif; ?>
                        <div class="card-copy">
                            <h2><?= escape($hall['title']) ?></h2>
                            <div class="enter">Enter exhibition hall <span aria-hidden="true">→</span></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
