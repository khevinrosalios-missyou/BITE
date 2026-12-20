<?php
// Resume the login session before allowing access to the Admin pages.
session_start();
// Send users without an Admin session back to login.
if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../account/login.php');
    exit;
}

// Tell the shared layout which role configuration and page content to load.
$role = 'admin';
require __DIR__ . '/../includes/layout.php';
