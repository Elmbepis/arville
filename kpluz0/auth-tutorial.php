<?php

/**
 * Require the modern KPluz session and return its grade for a tutorial page.
 */
function kpluzRequireTutorialSession(string $loginUrl): int
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name('KPLUZ_SESSION');
        session_start();
    }

    if (session_status() !== PHP_SESSION_ACTIVE ||
        session_name() !== 'KPLUZ_SESSION' ||
        ($_SESSION['logged_in'] ?? false) !== true) {
        header('Location: ' . $loginUrl);
        exit;
    }

    $grade = $_SESSION['user_grade'] ?? null;
    if ((!is_int($grade) && !is_string($grade)) ||
        !preg_match('/\A(?:[0-9]|10)\z/', (string) $grade)) {
        http_response_code(403);
        exit('This tutorial requires a Kinder through Grade 10 account.');
    }

    return (int) $grade;
}
