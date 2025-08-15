<?php
session_start();
require 'db.php';

// Configure session cookie securely (before session_start in real use)
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => true,   // only over HTTPS
    'httponly' => true, // prevent JS access
    'samesite' => 'Strict'
]);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

$role_tables = [
    'player' => 'users',
    'agent'  => 'agents',
    'club'   => 'clubs',
    'scout'  => 'scouts'
];

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !isset($role_tables[$role])) {
    exit('Invalid email or password.'); // generic
}

$table = $role_tables[$role];

// Prepare query
$stmt = $conn->prepare("SELECT id, password FROM $table WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $hashed_password);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        session_regenerate_id(true); // prevent fixation

        $_SESSION['user_id'] = $id;
        $_SESSION['role'] = $role;

        echo "Login successful as " . htmlspecialchars($role);
        // header("Location: dashboard.php"); exit;
    } else {
        exit('Invalid email or password.');
    }
} else {
    exit('Invalid email or password.');
}

$stmt->close();
?>
