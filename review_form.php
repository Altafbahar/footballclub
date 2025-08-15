<?php
session_start();
require 'db.php';

// Require login
if (!isset($_SESSION['user_id'])) {
    exit('You must be logged in to leave a review.');
}

$user_id    = $_SESSION['user_id'];
$product_id = (int)($_GET['product_id'] ?? 0);

if ($product_id <= 0) {
    exit('Invalid product.');
}

// Check if review exists
$stmt = $conn->prepare("SELECT rating, comment FROM reviews WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();
$existing_review = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leave a Review</title>
</head>
<body>
<h2>Leave a Review for Product #<?php echo htmlspecialchars($product_id); ?></h2>
<form action="save_review.php" method="post">
    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

    <label>Rating:</label><br>
    <?php for ($i = 1; $i <= 5; $i++): ?>
        <input type="radio" name="rating" value="<?php echo $i; ?>"
            <?php if (!empty($existing_review) && $existing_review['rating'] == $i) echo 'checked'; ?>>
        <?php echo $i; ?> Star<?php if ($i > 1) echo 's'; ?><br>
    <?php endfor; ?>

    <label>Comment:</label><br>
    <textarea name="comment" rows="4" cols="40"><?php
        echo !empty($existing_review) ? htmlspecialchars($existing_review['comment']) : '';
    ?></textarea><br><br>

    <button type="submit">
        <?php echo empty($existing_review) ? 'Submit Review' : 'Update Review'; ?>
    </button>
</form>
</body>
</html>
