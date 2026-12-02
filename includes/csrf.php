<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

const CSRF_FIELD = 'csrf_token';

// -----------------------------

// Create and Return CSRF token

function csrf_token()
{
    start_session();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// -----------------------------

// Return the hidden <input> to place inside a form

function csrf_field()
{
    return '<input type="hidden" name="' . CSRF_FIELD . '" value="' . e(csrf_token()) . '">';
}

// -----------------------------

// Checks the token sent with a POST request

function verify_csrf()
{
    start_session();

    $expected = $_SESSION['csrf_token'] ?? '';
    $sent     = $_POST[CSRF_FIELD] ?? '';

    if (!is_string($expected) || $expected === '' || !is_string($sent) || !hash_equals($expected, $sent)){
        http_response_code(403);
        exit('Invalid or expired form. Go back, Refresh the page and try again');
    }
}

// -----------------------------