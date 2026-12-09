<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

$directory = getenv('EXPOZ365_SIGNUP_DIR') ?: (
    PHP_OS_FAMILY === 'Windows'
        ? 'F:/xampp/expoz365/booth-signups'
        : '/var/www/expoz365/booth-signups'
);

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
    <a href="lease-booth.php">Back to booth leasing</a> · <a href="lease-hall.php">Back to hall leasing</a>
</main>
</body>
</html>
HTML;
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? '';
if ($method === 'GET') {
    $receipt = $_GET['receipt'] ?? '';
    if (is_string($receipt) && preg_match('/\A[a-f0-9]{32}\z/', $receipt)
        && is_file($directory . '/' . $receipt . '.json')) {
        signupResponse(200, 'Sign-up received',
            'Your lease request has been saved for review. Your reference for follow-up is ' . $receipt);
    }
    header('Location: lease-booth.php', true, 303);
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
    9 => 'Sports, Pets, and Hobbies',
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
if (!in_array($type, ['booth', 'hall'], true)) {
    signupResponse(422, 'Check your lease options', 'Invalid sign-up type.');
}
$rates = $type === 'hall' ? [12 => 12000, 6 => 7200, 3 => 4500] : [12 => 12000, 6 => 7200, 2 => 3000];
if (!is_string($term) || !isset($rates[$term]) || !in_array($payment, ['Cash', 'X-deal'], true)) {
    signupResponse(422, 'Check your lease options',
        'Choose a listed lease term and payment method. Use your browser’s Back button to edit your request.');
}

$tempFile = null;
$previousMask = umask(0077);
try {
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Cannot create the sign-up directory.');
    }

    $receipt = bin2hex(random_bytes(16));
    $signup += [
        'reference' => $receipt,
        'submitted_at_utc' => gmdate('c'),
        'lease_months' => (int) $term,
        'payment_preference' => $payment,
        'signup_type' => $type,
        ($type === 'hall' ? 'listed_rate_php_per_hall_per_month' : 'listed_rate_php_per_booth') => $rates[$term],
        'listed_total_php' => $type === 'hall' ? $rates[$term] * (int) $term : $rates[$term],
    ];

    $record = json_encode($signup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n";
    $tempFile = $directory . '/' . $receipt . '.tmp';
    if (@file_put_contents($tempFile, $record, LOCK_EX) !== strlen($record)
        || !@rename($tempFile, $directory . '/' . $receipt . '.json')) {
        throw new RuntimeException('Cannot write the sign-up record.');
    }
} catch (Throwable $error) {
    if ($tempFile !== null && is_file($tempFile)) {
        @unlink($tempFile);
    }
    error_log('Expoz365 sign-up: ' . $error->getMessage());
    signupResponse(503, 'Sign-up could not be saved',
        'Please try again later. Use your browser’s Back button to return to the form.');
} finally {
    umask($previousMask);
}

header('Location: submit-signup.php?receipt=' . $receipt, true, 303);
exit;
