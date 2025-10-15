<?php
// [CO5] Start Session for State Management
include 'db_connect.php'; // Database connection

// [CO5] READ: Fetch all reviews and join with the users table to get the name
$stmt = $pdo->query("SELECT r.*, u.name AS reviewer_name 
                      FROM reviews r
                      JOIN users u ON r.user_id = u.user_id
                      ORDER BY r.review_date DESC");
$reviews = $stmt->fetchAll();

// Get current user ID and Name for State Management (CO5)
$current_user_id = $_SESSION['user_id'] ?? null; 
$current_user_name = $_SESSION['name'] ?? 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookVerse - All Reviews</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .book-page-container {
            background: linear-gradient(135deg, #f5f5dc 0%, #e8dcc0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Times New Roman', serif;
            position: relative;
            overflow: hidden;
            padding: 20px 0;
        }
        
        .book-page {
            background: #fff;
            width: 95%;
            max-width: 1200px;
            min-height: 600px;
            box-shadow: 
                0 0 0 1px #ccc,
                0 0 0 2px #fff,
                0 0 0 3px #ccc,
                0 0 20px rgba(0,0,0,0.3);
            position: relative;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .book-spine {
            position: absolute;
            left: 0;
            top: 0;
            width: 20px;
            height: 100%;
            background: linear-gradient(90deg, #8B4513 0%, #A0522D 50%, #8B4513 100%);
            z-index: 1;
        }
        
        .book-content {
            margin-left: 20px;
            padding: 40px;
            height: 100%;
            position: relative;
            z-index: 2;
        }
        
        .book-title {
            text-align: center;
            font-size: 2.5em;
            color: #8B4513;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            font-weight: bold;
        }
        
        .book-subtitle {
            text-align: center;
            font-size: 1.2em;
            color: #666;
            margin-bottom: 30px;
            font-style: italic;
        }
        
        .chapter-title {
            font-size: 1.8em;
            color: #8B4513;
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid #8B4513;
            padding-bottom: 10px;
        }
        
        .book-nav {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px solid #8B4513;
        }
        
        .book-nav a {
            color: #8B4513;
            text-decoration: none;
            font-weight: bold;
            margin: 0 15px;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .book-nav a:hover {
            background: #8B4513;
            color: white;
            transform: translateY(-2px);
        }
        
        .user-status {
            background: #8B4513;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            margin: 10px;
            display: inline-block;
        }
        
        .user-status a {
            color: #ffd700;
            text-decoration: none;
        }
        
        .book-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .book-table th {
            background: linear-gradient(45deg, #8B4513, #A0522D);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 0.5px;
            padding: 15px;
            text-align: left;
        }
        
        .book-table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: top;
        }
        
        .book-table tr:hover {
            background: #f8f9fa;
        }
        
        .book-title-cell {
            font-weight: bold;
            color: #8B4513;
        }
        
        .book-author {
            color: #666;
            font-size: 0.9em;
            font-style: italic;
        }
        
        .rating-stars {
            font-size: 1.2em;
        }
        
        .upvote-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 10px;
        }
        
        .upvote-btn:hover {
            background: #218838;
            transform: scale(1.05);
        }
        
        .upvote-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }
        
        .book-button {
            background: linear-gradient(45deg, #8B4513, #A0522D);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Times New Roman', serif;
            margin: 5px;
        }
        
        .book-button:hover {
            background: linear-gradient(45deg, #A0522D, #8B4513);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .book-button-danger {
            background: linear-gradient(45deg, #dc3545, #c82333);
        }
        
        .book-button-danger:hover {
            background: linear-gradient(45deg, #c82333, #dc3545);
        }
        
        .no-reviews {
            text-align: center;
            padding: 60px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #8B4513;
        }
        
        .no-reviews h3 {
            color: #8B4513;
            font-size: 1.8em;
            margin-bottom: 20px;
        }
        
        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 5px solid #8B4513;
        }
        
        .reviews-header h3 {
            color: #8B4513;
            margin: 0;
        }
        
        .book-decoration {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2em;
            color: #8B4513;
            opacity: 0.3;
        }
        
        .page-number {
            position: absolute;
            bottom: 20px;
            right: 40px;
            color: #8B4513;
            font-size: 0.9em;
        }
        
        .bookmark {
            position: absolute;
            top: 0;
            right: 30px;
            width: 20px;
            height: 60px;
            background: #ff6b6b;
            border-radius: 0 0 10px 10px;
            z-index: 3;
        }
        
        @media (max-width: 768px) {
            .book-page {
                width: 98%;
                margin: 10px;
            }
            
            .book-content {
                padding: 20px;
            }
            
            .book-title {
                font-size: 2em;
            }
            
            .book-nav a {
                display: block;
                margin: 5px 0;
            }
            
            .reviews-header {
                flex-direction: column;
                gap: 15px;
            }
            
            .book-table, .book-table thead, .book-table tbody, .book-table th, .book-table td, .book-table tr {
                display: block;
            }
            
            .book-table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            
            .book-table tr {
                border: 1px solid #ccc;
                margin-bottom: 15px;
                padding: 15px;
                border-radius: 8px;
                background: white;
            }
            
            .book-table td {
                border: none;
                position: relative;
                padding-left: 50%;
            }
            
            .book-table td:before {
                content: attr(data-label);
                position: absolute;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: #8B4513;
            }
        }
    </style>
</head>
<body>
    <div class="book-page-container">
        <div class="book-page">
            <div class="book-spine"></div>
            <div class="bookmark"></div>
            <div class="book-decoration">📚</div>
            
            <div class="book-content">
                <h1 class="book-title">BookVerse</h1>
                <p class="book-subtitle">Community Book Reviews</p>
                
                <div class="book-nav">
                    <a href="index.php">🏠 Home</a>
                    <a href="list_reviews.php">📖 All Reviews</a>
                    <a href="about.php">📚 About</a>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="add_review.php">✏️ Add Review</a>
                        <div class="user-status">Hello, <?php echo htmlspecialchars($current_user_name); ?>! (<a href="logout.php">Logout</a>)</div>
                    <?php else: ?>
                        <div class="user-status"><a href="login.php">📖 Login</a> | <a href="register.php">📝 Register</a></div>
                    <?php endif; ?>
                </div>
                
                <h2 class="chapter-title">Chapter 2: Book Reviews</h2>
                
                <?php if (empty($reviews)): ?>
                    <div class="no-reviews">
                        <h3>📚 No Reviews Yet!</h3>
                        <p>Be the first to share your book review and help others discover great books.</p>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="add_review.php" class="book-button">📝 Add First Review</a>
                        <?php else: ?>
                            <a href="login.php" class="book-button">📖 Login to Add Review</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="reviews-header">
                        <h3>📖 All Book Reviews (<?php echo count($reviews); ?>)</h3>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="add_review.php" class="book-button">📝 Add New Review</a>
                        <?php endif; ?>
                    </div>
                    
                    <table class="book-table">
                        <thead>
                            <tr>
                                <th>📚 Book Title</th>
                                <th>👤 Reviewer</th>
                                <th>⭐ Rating</th>
                                <th>📝 Review Text</th>
                                <th>👍 Upvotes</th>
                                <th>⚙️ Actions</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $review): ?>
                            <tr>
                                <td data-label="Book Title" class="book-title-cell">
                                    <strong><?php echo htmlspecialchars($review['book_title']); ?></strong>
                                    <?php if ($review['author']): ?>
                                        <div class="book-author">by <?php echo htmlspecialchars($review['author']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Reviewer"><?php echo htmlspecialchars($review['reviewer_name']); ?></td>
                                <td data-label="Rating" class="rating-stars"><?php echo str_repeat('⭐', $review['rating']); ?></td>
                                <td data-label="Review Text">
                                    <?php echo htmlspecialchars(substr($review['review_text'], 0, 100)); ?>
                                    <?php if (strlen($review['review_text']) > 100): ?>...<?php endif; ?>
                                </td>
                                
                                <td data-label="Upvotes">
                                    <span id="votes-<?php echo $review['review_id']; ?>"><?php echo $review['upvotes']; ?></span>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <button class="upvote-btn" data-review-id="<?php echo $review['review_id']; ?>" 
                                                title="Upvote this review">👍</button>
                                    <?php endif; ?>
                                </td>

                                <td data-label="Actions">
                                    <?php if ($current_user_id == $review['user_id']): ?>
                                        <a href="edit_review.php?id=<?php echo $review['review_id']; ?>" class="book-button">✏️ Edit</a>
                                        <a href="delete_review.php?id=<?php echo $review['review_id']; ?>" 
                                           onclick="return confirm('Are you sure you want to delete this review?');" 
                                           class="book-button book-button-danger">🗑️ Delete</a>
                                    <?php else: ?>
                                        <span style="color: #666;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            
            <div class="page-number">Page list</div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="ajax_votes.js"></script> 
</body>
</html>