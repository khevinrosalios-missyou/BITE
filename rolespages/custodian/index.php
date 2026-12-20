<?php
// Resume the login session before allowing access to Custodian pages.
session_start();
// A session for another role must not open the Custodian portal.
if (!isset($_SESSION['user_id'], $_SESSION['role']) || $_SESSION['role'] !== 'custodian') {
    header('Location: ../../account/login.php');
    exit;
}

// Tell the shared layout which role configuration and page content to load.
$role = 'custodian';
require __DIR__ . '/../includes/layout.php';
