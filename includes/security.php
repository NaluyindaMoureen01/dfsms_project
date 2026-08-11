<?php

function start_secure_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf()
{
    $submitted = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
    if ($submitted === '' || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(403);
        exit('Your session token is invalid or expired. Please go back, refresh the page, and try again.');
    }
}

function decode_record_id($encoded)
{
    if (!is_string($encoded) || $encoded === '') {
        return 0;
    }

    $decoded = base64_decode($encoded, true);
    if ($decoded === false || strlen($decoded) <= 5) {
        return 0;
    }

    $id = substr($decoded, 0, -5);
    return ctype_digit($id) ? (int) $id : 0;
}

function valid_date_ymd($date)
{
    $parsed = DateTime::createFromFormat('Y-m-d', (string) $date);
    return $parsed && $parsed->format('Y-m-d') === $date;
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
