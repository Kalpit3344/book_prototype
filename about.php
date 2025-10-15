<?php 

include 'db_connect.php';

// Get current user info
$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? htmlspecialchars($_SESSION['name']) : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - BookVerse</title>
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
            max-width: 900px;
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
        
        .about-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .about-content h3 {
            color: #8B4513;
            margin-top: 2rem;
            margin-bottom: 1rem;
            font-size: 1.5em;
            border-left: 4px solid #8B4513;
            padding-left: 15px;
        }
        
        .about-content p {
            line-height: 1.6;
            margin-bottom: 1rem;
            font-size: 1.1em;
        }
        
        .about-content ul {
            padding-left: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .about-content li {
            margin-bottom: 0.5rem;
            font-size: 1.1em;
        }
        
        .contact-info {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 5px solid #8B4513;
        }
        
        .contact-info p {
            margin: 10px 0;
            font-size: 1.1em;
        }
        
        .contact-info strong {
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
            background: #4ecdc4;
            border-radius: 0 0 10px 10px;
            z-index: 3;
        }
        
        .book-footer {
            background: #8B4513;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            border-radius: 10px;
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
            <div class="book-decoration">📚</div>
            
            <div class="book-content">
                <h1 class="book-title">BookVerse</h1>
                <p class="book-subtitle">About Our Literary Community</p>
                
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
                
                <h2 class="chapter-title">Chapter 3: About Us</h2>
                
                <div class="about-content">
                    <p>Welcome to BookVerse, a community-driven platform where book lovers can share their honest reviews, ratings, and experiences with books. Join our vibrant community of passionate readers!</p>
                    
                    <h3>📖 Our Mission</h3>
                    <p>To create a vibrant community where readers can discover new books, share their thoughts, and connect with fellow book enthusiasts. We believe every book has a story worth sharing.</p>
                    
                    <h3>✨ Features</h3>
                    <ul>
                        <li>📖 Submit detailed book reviews with ratings</li>
                        <li>⭐ Rate books from 1 to 5 stars</li>
                        <li>👍 Upvote reviews you find helpful</li>
                        <li>✏️ Edit and manage your own reviews</li>
                        <li>🔍 Browse reviews from the community</li>
                        <li>📚 Discover new books through community recommendations</li>
                    </ul>
                    
                    <h3>📞 Contact Information</h3>
                    <div class="contact-info">
                        <p><strong>Project Guide:</strong> Prof. H. R. Patel, Prof. A. D. Chaudhari</p>
                        <p><strong>Department:</strong> Information Technology</p>
                        <p><strong>Institute:</strong> Government Engineering College, Modasa</p>
                        <p><strong>Email:</strong> contact@bookverse.edu</p>
                    </div>
                    
                    <!-- <h3>🛠️ Technical Details</h3>
                    <p>This project demonstrates the use of modern web technologies including HTML5, CSS3, JavaScript, PHP, and MySQL. It showcases full-stack development with proper security practices, responsive design, and interactive features.</p>
                     -->
                    <div class="book-footer">
                        <p>&copy; 2025 BookVerse Mini Project - All rights reserved</p>
                    </div>
                </div>
            </div>
            
            <div class="page-number">About Page</div>
        </div>
    </div>
</body>
</html>
