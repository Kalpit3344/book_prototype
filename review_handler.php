<?php
include 'db_connect.php';

// 1. [CO5] State Management Check
if (!isset($_SESSION['user_id'])) {
    exit('Authentication error. Please log in.');
}

// 2. [CO5] Server-Side Validation
if (empty($_POST['book_title']) || empty($_POST['rating']) || empty($_POST['review_text'])) {
    exit('Error: Book Title, Rating, and Review Text are required fields!');
}

$user_id = $_SESSION['user_id'];
$book_title = trim($_POST['book_title']);
$author = trim($_POST['author']) ?: NULL; // Set to NULL if empty
$rating = (int)$_POST['rating'];
$review_text = trim($_POST['review_text']);

// 3. [CO5] CREATE: Insert the new record
try {
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, book_title, author, rating, review_text) 
                          VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $book_title, $author, $rating, $review_text]);
    
    // Success redirect
    header("Location: submit_review.php?status=success");
    exit();

} catch (PDOException $e) {
    // Check for rating constraint violation or other database errors
    exit("Review submission failed: " . $e->getMessage());
}
?>