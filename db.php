<?php
$host = 'localhost';
$db   = 'library_system';
$user = 'root';
$pass = ''; // change if you use a password

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
