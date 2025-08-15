<?php
$host = 'localhost';
$user = 'root'; // your DB username
$pass = '';     // your DB password
$db   = 'football_connect';

$conn = new mysqli($host, $user, $pass, $db);

// Set charset to avoid encoding attacks
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>
