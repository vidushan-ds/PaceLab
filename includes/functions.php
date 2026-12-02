<?php

declare(strict_types=1);

// -----------------

// Sessions

function start_session()
{
    if(session_status() === PHP_SESSION_ACTIVE){
        return;
    }

    session_name('pacelab_session');

    session_set_cookie_params([
        'lifetime' => 86400,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'lax',
    ]);

    session_start();
}

// -----------------

// Output escaping

function e(mixed $value)
{
    if(!is_scalar($value) && $value !== null){
        return '';
    }

    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// -----------------

// Redirects

function redirect(string $path)
{
    if (preg_match('#^(?:[a-z][a-z0-9+.\-]*:)?//#i', $path)) {
        $path = 'index.php';
    }

    header('Location: ' . $path);
    exit;
}

// -----------------

// Flash messages (shown once, then gone)

function flash(string $type, string $message)
{
    start_session();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes()
{
    start_session();
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return $messages;
}

// -----------------

// Old form input

function old(string $key, mixed $default = ''): string
{
    $value = array_key_exists($key, $_POST) ? $_POST[$key] : $default;

    return e($value);
}

// -----------------