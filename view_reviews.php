<?php
require 'db.php';


// Get the product_id from URL
$product_id = (int)($_GET['product_id'] ?? 0);
if ($product_id <= 0) {
    exit("Invalid product ID.");
}

// Fetch reviews for this product
$stmt = $conn->prepare("SELECT name, rating, review, created_at FROM reviews WHERE product_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Reviews</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }
        .review-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .review {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .review:last-child {
            border-bottom: none;
        }
        .review .name {
            font-weight: bold;
        }
        .review .rating {
            color: rgb(255, 183, 0);
        }
        .review .date {
            font-size: 0.9em;
            color: #666;
        }
        .no-reviews {
            text-align: center;
            color: #666;
            padding: 20px 0;
        }
    </style>
</head>
<body>

<div class="review-container">
    <h2>Reviews for Product #<?php echo $product_id; ?></h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="review">
                <div class="name"><?php echo htmlspecialchars($row['name']); ?></div>
                <div class="rating"><?php echo str_repeat('★', $row['rating']); ?></div>
                <div class="comment"><?php echo nl2br(htmlspecialchars($row['review'])); ?></div>
                <div class="date"><?php echo $row['created_at']; ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-reviews">No reviews yet.</div>
    <?php endif; ?>

    <p style="text-align:center; margin-top: 20px;">
        <a href="save_review.php">Leave a Review</a>
    </p>
</div>

<?php
$stmt->close();
$conn->close();
?>
</body>
</html>
