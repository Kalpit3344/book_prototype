<?php
include 'db_connect.php';

// 1. [CO5] State Management & Input Check
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit("You must be logged in to edit a review.");
}

$review_id = $_GET['id'] ?? $_POST['review_id'] ?? null;

if (!$review_id) {
    exit("Error: Review ID not provided.");
}

$current_user_id = $_SESSION['user_id'];

// --- Handle Form Submission (UPDATE) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2. [CO5] Server-Side Validation for Update
    if (empty($_POST['book_title']) || empty($_POST['rating']) || empty($_POST['review_text'])) {
        exit('Error: All required fields must be filled!');
    }

    $book_title = trim($_POST['book_title']);
    $author = trim($_POST['author']) ?: NULL;
    $rating = (int)$_POST['rating'];
    $review_text = trim($_POST['review_text']);

    // 3. [CO5] UPDATE: Modify the existing record
    $stmt = $pdo->prepare("UPDATE reviews SET book_title = ?, author = ?, rating = ?, review_text = ? WHERE review_id = ? AND user_id = ?");
    $result = $stmt->execute([$book_title, $author, $rating, $review_text, $review_id, $current_user_id]);

    if ($result) {
        header("Location: list_reviews.php?status=updated");
        exit();
    } else {
        exit('Error: Failed to update review.');
    }
}

// --- Fetch the review for editing ---
$stmt = $pdo->prepare("SELECT * FROM reviews WHERE review_id = ? AND user_id = ?");
$stmt->execute([$review_id, $current_user_id]);
$review = $stmt->fetch();

if (!$review) {
    exit("Error: Review not found or you don't have permission to edit it.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Review - BookVerse</title>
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
        
        .book-info {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #8B4513;
        }
        
        .book-info p {
            margin: 5px 0;
            font-size: 1.1em;
        }
        
        .book-info strong {
            color: #8B4513;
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
                <p class="book-subtitle">Edit Your Literary Thoughts</p>
                
                <div class="book-nav">
                    <a href="index.php">🏠 Home</a>
                    <a href="list_reviews.php">📖 View Reviews</a>
                    <a href="about.php">📚 About</a>
                    <div class="user-status">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>! (<a href="logout.php">Logout</a>)</div>
                </div>
                
                <h2 class="chapter-title">Chapter 6: Edit Review</h2>
                
                <div class="book-info">
                    <p><strong>📚 Editing review for:</strong> <?php echo htmlspecialchars($review['book_title']); ?></p>
                    <?php if ($review['author']): ?>
                        <p><strong>✍️ Author:</strong> <?php echo htmlspecialchars($review['author']); ?></p>
                    <?php endif; ?>
                </div>
                
                <form action="edit_review.php" method="POST" class="book-form">
                    <input type="hidden" name="review_id" value="<?php echo $review_id; ?>">
                    
                    <div class="form-group">
                        <label for="book_title">📚 Book Title *</label>
                        <input type="text" name="book_title" id="book_title" value="<?php echo htmlspecialchars($review['book_title']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="author">✍️ Author</label>
                        <input type="text" name="author" id="author" value="<?php echo htmlspecialchars($review['author'] ?? ''); ?>" placeholder="Enter the author's name">
                    </div>
                    
                    <div class="form-group">
                        <label for="rating">⭐ Rating *</label>
                        <select name="rating" id="rating" required>
                            <option value="">Select Rating</option>
                            <option value="5" <?php echo $review['rating'] == 5 ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐ (5 Stars)</option>
                            <option value="4" <?php echo $review['rating'] == 4 ? 'selected' : ''; ?>>⭐⭐⭐⭐ (4 Stars)</option>
                            <option value="3" <?php echo $review['rating'] == 3 ? 'selected' : ''; ?>>⭐⭐⭐ (3 Stars)</option>
                            <option value="2" <?php echo $review['rating'] == 2 ? 'selected' : ''; ?>>⭐⭐ (2 Stars)</option>
                            <option value="1" <?php echo $review['rating'] == 1 ? 'selected' : ''; ?>>⭐ (1 Star)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="review_text">📝 Your Review *</label>
                        <textarea name="review_text" id="review_text" rows="5" required><?php echo htmlspecialchars($review['review_text']); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="book-button">💾 Save Changes</button>
                        <a href="list_reviews.php" class="book-button book-button-secondary">❌ Cancel</a>
                    </div>
                </form>
            </div>
            
            <div class="page-number">Page 6</div>
        </div>
    </div>
</body>
</html>