<?php
session_start();
require 'db.php';

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Trim and sanitize
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

// Allowed roles & table mapping
$role_tables = [
    'player' => 'users',   // existing table for players
    'agent'  => 'agents',
    'club'   => 'clubs',
    'scout'  => 'scouts'
];

// Validate inputs
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Invalid email address.');
}

if (strlen($password) < 8) {
    exit('Password must be at least 8 characters.');
}

if (!isset($role_tables[$role])) {
    exit('Invalid role.');
}

$table = $role_tables[$role];

// Check if email exists in this role's table
$stmt = $conn->prepare("SELECT id FROM $table WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    exit('Account already exists.');
}
$stmt->close();

// Hash password securely
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert into correct table
$stmt = $conn->prepare("INSERT INTO $table (email, password) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $hash);

if ($stmt->execute()) {
    echo "Registration successful as " . htmlspecialchars($role) . ". <a href='login.html'>Login</a>";
} else {
    echo "Error occurred. Please try again.";
}
$stmt->close();
?>
