<?php
include 'db_connect.php';

// 1. [CO5] State Management & Input Check
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit("You must be logged in to delete a review.");
}

$review_id = $_GET['id'] ?? null;
if (!$review_id) {
    exit("Error: Review ID not provided.");
}

$current_user_id = $_SESSION['user_id'];

// 2. [CO5] DELETE: Remove the record
try {
    // We include user_id in the WHERE clause for security: only the owner can delete it.
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE review_id = ? AND user_id = ?");
    $stmt->execute([$review_id, $current_user_id]);

    // Check how many rows were affected (1 means success, 0 means not found/unauthorized)
    if ($stmt->rowCount() > 0) {
        header("Location: list_reviews.php?status=deleted");
    } else {
        header("Location: list_reviews.php?status=failed&msg=not_found_or_unauthorized");
    }
    exit();

} catch (PDOException $e) {
    exit("Review deletion failed: " . $e->getMessage());
}
?>