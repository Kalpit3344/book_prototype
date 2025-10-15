<?php
include 'db_connect.php'; 

header('Content-Type: application/json'); // Set header for JSON response

$response = ['success' => false, 'new_count' => 0, 'message' => ''];

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'You must be logged in to vote.';
    echo json_encode($response);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_id'])) {
    $review_id = (int)$_POST['review_id'];
    $user_id = $_SESSION['user_id'];
    
    // Validate review_id
    if ($review_id <= 0) {
        $response['message'] = 'Invalid review ID.';
        echo json_encode($response);
        exit();
    }
    
    try {
        $pdo->beginTransaction();
        
        // Check if user has already voted on this review
        $stmt_check = $pdo->prepare("SELECT vote_id FROM votes WHERE user_id = ? AND review_id = ?");
        $stmt_check->execute([$user_id, $review_id]);
        
        if ($stmt_check->fetch()) {
            $response['message'] = 'You have already voted on this review.';
            $pdo->rollBack();
            echo json_encode($response);
            exit();
        }
        
        // Check if review exists
        $stmt_review = $pdo->prepare("SELECT review_id FROM reviews WHERE review_id = ?");
        $stmt_review->execute([$review_id]);
        
        if (!$stmt_review->fetch()) {
            $response['message'] = 'Review not found.';
            $pdo->rollBack();
            echo json_encode($response);
            exit();
        }
        
        // Record the vote
        $stmt_vote = $pdo->prepare("INSERT INTO votes (user_id, review_id, vote_type) VALUES (?, ?, 'upvote')");
        $stmt_vote->execute([$user_id, $review_id]);
        
        // Update the vote count
        $stmt_update = $pdo->prepare("UPDATE reviews SET upvotes = upvotes + 1 WHERE review_id = ?");
        $stmt_update->execute([$review_id]);
        
        // Get the new vote count
        $stmt_select = $pdo->prepare("SELECT upvotes FROM reviews WHERE review_id = ?");
        $stmt_select->execute([$review_id]);
        $new_votes = $stmt_select->fetchColumn();
        
        $pdo->commit();
        
        $response['success'] = true;
        $response['new_count'] = $new_votes;
        $response['message'] = 'Vote recorded successfully!';

    } catch (PDOException $e) {
        $pdo->rollBack();
        $response['message'] = "Database error: " . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request.';
}

echo json_encode($response);
?>