<?php
// Start session if needed
session_start();

// Database connection
$host = 'localhost';
$user = 'root'; // DB username
$pass = '';     // DB password
$db   = 'football_connect';

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get POST data from the form
$product_id = (int)($_POST['product_id'] ?? 0);
$name       = trim($_POST['name'] ?? '');
$rating     = (int)($_POST['rating'] ?? 0);
$review    = trim($_POST['review'] ?? '');

// Validate data
if ($product_id <= 0 || $rating < 1 || $rating > 5 || empty($name) || empty($review)) {
    exit('Invalid review data.');
}

// Prepare and execute the insert query
$stmt = $conn->prepare("INSERT INTO reviews (product_id, name, rating, review) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isis", $product_id, $name, $rating, $review);

if ($stmt->execute()) {
    // Redirect to view reviews page
    header("Location: view_reviews.php?product_id=" . $product_id);
    exit;
} else {
    echo "Error saving review: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();
?>
