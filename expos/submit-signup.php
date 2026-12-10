<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

function signupDatabase(): PDO
{
    $configPath = getenv('EXPOZ365_DB_CONFIG') ?: (
        PHP_OS_FAMILY === 'Windows'
            ? 'F:/xampp/expoz365-db.php'
            : '/var/www/expoz365-db.php'
    );
    if (!is_readable($configPath)) {
        throw new RuntimeException('Sign-up database configuration is unavailable.');
    }
    $config = require $configPath;
    if (!is_array($config) || !isset($config['dsn'], $config['user'], $config['password'])) {
        throw new RuntimeException('Invalid sign-up database configuration.');
    }

    return new PDO($config['dsn'], $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function signupReceiptExists(string $receipt): bool
{
    // Keep existing receipts working for requests saved before the database switch.
    $legacyDirectory = getenv('EXPOZ365_SIGNUP_DIR') ?: (
        PHP_OS_FAMILY === 'Windows'
            ? 'F:/xampp/expoz365/booth-signups'
            : '/var/www/expoz365/booth-signups'
    );
    if (is_file($legacyDirectory . '/' . $receipt . '.json')) {
        return true;
    }

    $pdo = signupDatabase();
    $statement = $pdo->prepare('SELECT 1 FROM `worlds`.`signups` WHERE `reference` = :reference');
    $statement->execute(['reference' => $receipt]);
    return $statement->fetchColumn() !== false;
}

function signupResponse(int $status, string $title, string $message): void
{
    http_response_code($status);
    $title = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $message = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo <<<HTML
<!doctype html>
<html lang="en-PH">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$title} | Expoz365</title>
    <style>
        body { margin: 0; color: #10263d; background: #edf0f4; font: 16px/1.55 Arial, sans-serif; }
        header { padding: 20px 6%; background: #06192c; border-bottom: 2px solid #e5bd79; }
        header a { color: #fff; font-size: 1.9rem; font-weight: bold; text-decoration: none; }
        header span { color: #e5bd79; }
        main { max-width: 640px; margin: 36px auto; padding: 0 5%; }
        h1 { font: 400 clamp(1.9rem,6vw,2.7rem)/1.15 Georgia, serif; }
        main a { color: #123e5b; text-underline-offset: .2em; }
    </style>
</head>
<body>
<header><a href="index.php">Expoz<span>365</span></a></header>
<main>
    <h1>{$title}</h1>
    <p>{$message}</p>
    <a href="lease.htm">Back to booth leasing</a> · <a href="lease.htm?kind=hall">Back to hall leasing</a>
</main>
</body>
</html>
HTML;
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? '';
if ($method === 'GET') {
    $receipt = $_GET['receipt'] ?? '';
    if (is_string($receipt) && preg_match('/\A[a-f0-9]{32}\z/', $receipt)) {
        try {
            $receiptExists = signupReceiptExists($receipt);
        } catch (Throwable $error) {
            error_log('Expoz365 sign-up receipt lookup failed (' . get_class($error) . ', code ' . $error->getCode() . ')');
            signupResponse(503, 'Receipt temporarily unavailable', 'Please reload this page later to check your reference.');
        }
        if ($receiptExists) {
            signupResponse(200, 'Sign-up received',
                'Your lease request has been saved for review. Your reference for follow-up is ' . $receipt);
        }
    }
    header('Location: lease.htm', true, 303);
    exit;
}

if ($method !== 'POST') {
    header('Allow: GET, POST');
    signupResponse(405, 'Open the sign-up form', 'Submit your request from a leasing page.');
}

$fields = [
    'full_name' => ['Full Name', 120, true],
    'email' => ['Email Address', 254, true],
    'phone' => ['Phone Number', 40, true],
    'business_name' => ['Business Name', 160, true],
    'additional_information' => ['Additional Information', 2000, false],
];
$industryNames = [
    1 => 'Food and Beverage',
    2 => 'Real Estate',
    3 => 'Home Furnishings',
    4 => 'Hospitality',
    5 => 'Business Franchise',
    6 => 'Electric Vehicle',
    7 => 'Fashion and Apparel',
    8 => 'Beauty and Wellness',
    9 => 'Sports and Hobbies',
    10 => 'Pets',
];
$industry = $_POST['trade_hall'] ?? '';
if (!is_string($industry) || !isset($industryNames[$industry])) {
    signupResponse(422, 'Check your sign-up', 'Select a listed trade hall. Use your browser’s Back button to edit your request.');
}
$signup = [
    'industry_id' => (int) $industry,
    'trade_hall' => $industryNames[$industry],
];
foreach ($fields as $key => [$label, $limit, $required]) {
    $raw = $_POST[$key] ?? '';
    if (!is_string($raw) || strlen($raw) > $limit * 4
        || !preg_match('/\A.{0,' . $limit . '}\z/us', trim($raw))
        || ($required && trim($raw) === '')) {
        signupResponse(422, 'Check your sign-up', 'Check the ' . $label . ' field. Use your browser’s Back button to edit your request.');
    }
    $signup[$key] = trim($raw);
}

if (!filter_var($signup['email'], FILTER_VALIDATE_EMAIL)
    || !preg_match('/\A\+?[0-9(). -]+\z/', $signup['phone'])
    || strlen(preg_replace('/\D/', '', $signup['phone'])) < 7) {
    signupResponse(422, 'Check your contact details',
        'Enter a valid email address and a phone number with at least seven digits. Use your browser’s Back button to edit your request.');
}

$term = $_POST['term'] ?? '';
$payment = $_POST['payment'] ?? '';
$type = $_POST['signup_type'] ?? 'booth';
$package = $_POST['lease_package'] ?? 'deluxe';
if (!in_array($type, ['booth', 'hall'], true)) {
    signupResponse(422, 'Check your lease options', 'Invalid sign-up type.');
}
if (!in_array($package, ['deluxe', 'premium'], true)) {
    signupResponse(422, 'Check your lease options', 'Choose Deluxe or Premium.');
}
// Read the same editable pricing configuration used by lease.htm.
try {
    $page = file_get_contents(__DIR__ . '/lease.htm');
    if ($page === false || !preg_match('~<script type="application/json" id="lease-pricing">(.*?)</script>~s', $page, $match)) {
        throw new RuntimeException('Lease pricing configuration not found.');
    }
    $pricing = json_decode($match[1], true, 512, JSON_THROW_ON_ERROR);
    $rates = $pricing['basePrices'][$type];
    $industryMultiplier = $pricing['industryMultipliers'][$industry] ?? 1;
    $packageMultiplier = $pricing['packageMultipliers'][$package] ?? ($package === 'deluxe' ? 1 : null);
    if (!is_array($rates) || !is_numeric($industryMultiplier) || $industryMultiplier <= 0
        || !is_numeric($packageMultiplier) || $packageMultiplier <= 0) {
        throw new RuntimeException('Invalid lease pricing configuration.');
    }
} catch (Throwable $error) {
    error_log('Expoz365 pricing: ' . $error->getMessage());
    signupResponse(503, 'Pricing unavailable', 'Please try again later.');
}
if (!is_string($term) || !isset($rates[$term]) || !in_array($payment, ['Cash', 'X-deal'], true)) {
    signupResponse(422, 'Check your lease options',
        'Choose a listed lease term and payment method. Use your browser’s Back button to edit your request.');
}

try {
    $receipt = bin2hex(random_bytes(16));
    $signup += [
        'reference' => $receipt,
        'submitted_at_utc' => gmdate('Y-m-d H:i:s'),
        'lease_months' => (int) $term,
        'payment_preference' => $payment,
        'signup_type' => $type,
        'lease_package' => $package,
        'currency' => 'USD',
        'base_price_usd' => $rates[$term],
        'industry_multiplier' => $industryMultiplier,
        'package_multiplier' => $packageMultiplier,
        'listed_total_usd' => round($rates[$term] * $industryMultiplier * $packageMultiplier, 2),
    ];

    $pdo = signupDatabase();
    $statement = $pdo->prepare('INSERT INTO `worlds`.`signups` (
        `reference`, `submitted_at_utc`, `full_name`, `email`, `phone`,
        `business_name`, `additional_information`, `signup_type`, `lease_package`,
        `industry_id`, `trade_hall`, `lease_months`, `payment_preference`,
        `currency`, `base_price_usd`, `industry_multiplier`, `package_multiplier`, `listed_total_usd`
    ) VALUES (
        :reference, :submitted_at_utc, :full_name, :email, :phone,
        :business_name, :additional_information, :signup_type, :lease_package,
        :industry_id, :trade_hall, :lease_months, :payment_preference,
        :currency, :base_price_usd, :industry_multiplier, :package_multiplier, :listed_total_usd
    )');
    $statement->execute($signup);
} catch (Throwable $error) {
    error_log('Expoz365 sign-up insert failed (' . get_class($error) . ', code ' . $error->getCode() . ')');
    signupResponse(503, 'Sign-up could not be saved',
        'Please try again later. Use your browser’s Back button to return to the form.');
}

header('Location: submit-signup.php?receipt=' . $receipt, true, 303);
exit;
