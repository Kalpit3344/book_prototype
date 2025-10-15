<?php
// index.php
include 'db_connect.php'; 

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? htmlspecialchars($_SESSION['name']) : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookVerse - Home Page</title>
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
        }
        
        .book-page {
            background: #fff;
            width: 90%;
            max-width: 900px;
            min-height: 700px;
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
            font-size: 3em;
            color: #8B4513;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            font-weight: bold;
        }
        
        .book-subtitle {
            text-align: center;
            font-size: 1.3em;
            color: #666;
            margin-bottom: 40px;
            font-style: italic;
        }
        
        .chapter-title {
            font-size: 2em;
            color: #8B4513;
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid #8B4513;
            padding-bottom: 10px;
        }
        
        .book-nav {
            text-align: center;
            margin-bottom: 40px;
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
        
        .book-content-section {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 5px solid #8B4513;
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
            background: #4ecdc4;
            border-radius: 0 0 10px 10px;
            z-index: 3;
        }
        
        .highlight {
            background: #fff3cd;
            border: 2px solid #8B4513;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            font-style: italic;
        }
        
        .quick-actions {
            background: #e8f5e8;
            border: 2px solid #8B4513;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .quick-actions ul {
            list-style: none;
            padding: 0;
        }
        
        .quick-actions li {
            margin: 10px 0;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border-left: 4px solid #8B4513;
        }
        
        .quick-actions a {
            color: #8B4513;
            text-decoration: none;
            font-weight: bold;
        }
        
        .quick-actions a:hover {
            text-decoration: underline;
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
                font-size: 2.5em;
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
            <div class="book-decoration">📚</div>
            
            <div class="book-content">
                <h1 class="book-title">BookVerse</h1>
                <p class="book-subtitle">Your Literary Journey Awaits</p>
                
                <div class="book-nav">
                    <a href="index.php">🏠 Home</a>
                    <a href="list_reviews.php">📖 View Reviews</a>
                    <a href="about.php">📚 About</a>
                    
                    <?php if ($is_logged_in): ?>
                        <a href="add_review.php">✏️ Add Review</a>
                        <div class="user-status">Hello, <?php echo $username; ?>! (<a href="logout.php">Logout</a>)</div>
                    <?php else: ?>
                        <div class="user-status"><a href="login.php">📖 Login</a> | <a href="register.php">📝 Register</a></div>
                    <?php endif; ?>
                </div>
                
                <h2 class="chapter-title">Welcome to Our Library</h2>
                
                <div class="book-content-section">
                    <p style="font-size: 1.2em; line-height: 1.6;">Welcome to BookVerse, a platform where book lovers gather to share their honest reviews, ratings, and experiences with books. Join our community of passionate readers and discover your next favorite book!</p>
                </div>
                
                <?php if (!$is_logged_in): ?>
                    <div class="highlight">
                        <p><strong>📖 Ready to start your literary journey?</strong><br>
                        To access the full features like adding reviews and personalized content, please <a href="login.php" style="color: #8B4513; font-weight: bold;">Login</a> or <a href="register.php" style="color: #8B4513; font-weight: bold;">Register</a>.</p>
                    </div>
                <?php else: ?>
                    <div class="quick-actions">
                        <h3 style="color: #8B4513; margin-top: 0;">📚 Quick Actions</h3>
                        <ul>
                            <li>Start contributing: <a href="add_review.php">Add a new book review now!</a></li>
                            <li>See what others are reading: <a href="list_reviews.php">Browse all reviews</a></li>
                        </ul>
                    </div>
                <?php endif; ?>
                
              
            </div>
            
            <div class="page-number">Page 1</div>
        </div>
    </div>
</body>
</html>