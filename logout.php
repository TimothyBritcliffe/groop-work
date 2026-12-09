<?php
// Log the user out (Lecture 7: clear the data, expire the cookie, destroy the session)
session_start();

// 1) Forget everything in the session
$_SESSION = [];

// 2) Expire the session cookie (PHPSESSID) in the browser
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// 3) Delete the session on the server
session_destroy();

// 4) Go back to the home page
header('Location: home.php');
exit;
