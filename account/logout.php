<?php
// Start the current session so its login data can be removed.
session_start();
$_SESSION = [];

// Expire the browser's session cookie when PHP is configured to use cookies.
if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookie['path'],
        $cookie['domain'],
        $cookie['secure'],
        $cookie['httponly']
    );
}

// Destroy the server-side session and return the user to the login page.
session_destroy();
header('Location: login.php');
exit;
