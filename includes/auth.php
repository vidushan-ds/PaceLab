<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// -----------------------------------

// Find the information about current login user and return it

function current_user()
{
    static $cache = null;

    start_session();

    $id = $_SESSION['user_id'] ?? null;
    if(!is_int($id)){
        return null;
    }

    if($cache !== null && $cache['id'] === $id){
        return $cache['user'];
    }

    $stmt = db()->prepare('SELECT id, email, user_name FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if($user === false){
        unset($_SESSION['user_id']);
        return null;
    }

    $cache = [
        'id' => $id,
        'user' => $user
    ];

    return $user;
}

// -----------------------------------

// Guests sent into the login page

function require_login()
{
    if(current_user() === null){
        flash('error', 'Please log in to continue');
        redirect('login.php');
    }
}

// -----------------------------------

// Log in users sent into the dashboard

function require_guest()
{
    if(current_user() !== null){
        redirect('index.php');
    }
}
// -----------------------------------

// -----------------------------------
// -----------------------------------
// -----------------------------------
// -----------------------------------
// -----------------------------------