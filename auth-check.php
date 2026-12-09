<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if (time() - ($_SESSION['last'] ?? time()) > 30 * 60) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
$_SESSION['last'] = time();
?>