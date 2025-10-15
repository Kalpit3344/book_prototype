<?php
include 'db_connect.php';
// Check if user is logged in for State Management (CO5)
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?redirect=review");
    exit("You must be logged in to submit a review.");
}

// Display success message if redirected from the handler
$status = $_GET['status'] ?? '';
if ($status == 'success') {
    echo "<div class='success-message'>Review submitted successfully!</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit a Review - BookVerse</title>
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
            width: 90%;
            max-width: 800px;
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
        
        .book-form {
            max-width: 600px;
            margin: 0 auto;
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            border: 2px solid #8B4513;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            font-size: 1.1em;
            color: #8B4513;
            margin-bottom: 8px;
            font-weight: bold;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            font-family: 'Times New Roman', serif;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 5px rgba(139, 69, 19, 0.3);
        }
        
        .form-actions {
            text-align: center;
            margin-top: 30px;
        }
        
        .book-button {
            background: linear-gradient(45deg, #8B4513, #A0522D);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Times New Roman', serif;
            margin: 10px;
        }
        
        .book-button:hover {
            background: linear-gradient(45deg, #A0522D, #8B4513);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .book-button-secondary {
            background: linear-gradient(45deg, #6c757d, #5a6268);
        }
        
        .book-button-secondary:hover {
            background: linear-gradient(45deg, #5a6268, #6c757d);
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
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
                width: 95%;
                margin: 20px;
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
        }
    </style>
</head>
<body>
    <div class="book-page-container">
        <div class="book-page">
            <div class="book-spine"></div>
            <div class="bookmark"></div>
            <div class="book-decoration">✏️</div>
            
            <div class="book-content">
                <h1 class="book-title">BookVerse</h1>
                <p class="book-subtitle">Share Your Literary Thoughts</p>
                
                <div class="book-nav">
                    <a href="index.php">🏠 Home</a>
                    <a href="list_reviews.php">📖 View Reviews</a>
                    <a href="about.php">📚 About</a>
                    <div class="user-status">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>! (<a href="logout.php">Logout</a>)</div>
                </div>
                
                <h2 class="chapter-title">Chapter 7: Submit Review</h2>
                
                <?php if ($status == 'success'): ?>
                    <div class="success-message">Review submitted successfully!</div>
                <?php endif; ?>
                
                <form action="review_handler.php" method="POST" onsubmit="return validateReviewForm()" class="book-form">
                    <div class="form-group">
                        <label for="book_title">📚 Book Title *</label>
                        <input type="text" name="book_title" id="book_title" required placeholder="Enter the book title">
                    </div>
                    
                    <div class="form-group">
                        <label for="author">✍️ Author</label>
                        <input type="text" name="author" id="author" placeholder="Enter the author's name">
                    </div>
                    
                    <div class="form-group">
                        <label for="rating">⭐ Rating *</label>
                        <select name="rating" id="rating" required>
                            <option value="">Select Rating</option>
                            <option value="5">⭐⭐⭐⭐⭐ (5 Stars)</option>
                            <option value="4">⭐⭐⭐⭐ (4 Stars)</option>
                            <option value="3">⭐⭐⭐ (3 Stars)</option>
                            <option value="2">⭐⭐ (2 Stars)</option>
                            <option value="1">⭐ (1 Star)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="review_text">📝 Your Review *</label>
                        <textarea name="review_text" id="review_text" rows="5" required placeholder="Share your thoughts about this book..."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="book-button">📚 Submit Review</button>
                        <a href="list_reviews.php" class="book-button book-button-secondary">❌ Cancel</a>
                    </div>
                </form>
            </div>
            
            <div class="page-number">Page 7</div>
        </div>
    </div>
    
    <script src="validation.js"></script>
</body>
</html>