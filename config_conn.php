<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli = mysqli_connect("localhost", "root", "", "contact_book");

if (!$mysqli) {
    die("Connection failed: " . mysqli_connect_error());
}

$mysqli->set_charset('utf8mb4');
?>


