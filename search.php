<?php
session_start();
require 'db.php';

// --- Optional: enforce login ---
// Uncomment these lines if you want ONLY logged-in users to search
/*
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Access denied');
}
*/

// Whitelist tables by role
$role_tables = [
    'player' => 'users',
    'agent'  => 'agents',
    'club'   => 'clubs',
    'scout'  => 'scouts'
];

$role = $_GET['role'] ?? '';
$keyword = trim($_GET['keyword'] ?? '');

// Validate role
if ($role !== '' && !isset($role_tables[$role])) {
    exit('Invalid role');
}

// Default: search across all tables if no role chosen
$tables = ($role === '') ? $role_tables : [$role => $role_tables[$role]];

echo "<h2>Search Results</h2>";

foreach ($tables as $r => $table) {
    // Base query
    $query = "SELECT id, email FROM $table WHERE 1=1";
    $params = [];
    $types  = "";

    // Keyword filter
    if ($keyword !== '') {
        $query .= " AND email LIKE ?";
        $params[] = "%" . $keyword . "%";
        $types   .= "s";
    }

    $stmt = $conn->prepare($query);

    if ($params) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    echo "<h3>Role: " . htmlspecialchars(ucfirst($r)) . "</h3>";

    if ($result->num_rows > 0) {
        echo "<ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>ID: " . htmlspecialchars($row['id']) . 
                 " | Email: " . htmlspecialchars($row['email']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "No results found.";
    }

    $stmt->close();
}

$conn->close();
?>