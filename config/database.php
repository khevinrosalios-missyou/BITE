<?php
// Database settings used whenever another PHP file includes this configuration.
$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "userdb";

// Make MySQL errors throw exceptions, so connection failures are not hidden.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$connection = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
// Use UTF-8 for text sent to and received from MySQL.
mysqli_set_charset($connection, "utf8mb4");

?>
