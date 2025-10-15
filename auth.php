<?php
include 'db_connect.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Display messages
$status = $_GET['status'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register - BookVerse</title>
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
            margin-bottom: 40px;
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
        
        .auth-tabs {
            display: flex;
            margin-bottom: 2rem;
            border-radius: 10px;
            overflow: hidden;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .tab-btn {
            flex: 1;
            padding: 1rem;
            border: none;
            background: white;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-family: 'Times New Roman', serif;
            font-size: 1.1em;
        }
        
        .tab-btn.active {
            background: #8B4513;
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .book-form {
            max-width: 400px;
            margin: 0 auto;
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
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            font-family: 'Times New Roman', serif;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 5px rgba(139, 69, 19, 0.3);
        }
        
        .form-group small {
            color: #666;
            font-size: 0.9em;
            font-style: italic;
            margin-top: 5px;
            display: block;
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
            width: 100%;
            transition: all 0.3s ease;
            font-family: 'Times New Roman', serif;
        }
        
        .book-button:hover {
            background: linear-gradient(45deg, #A0522D, #8B4513);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .book-links {
            text-align: center;
            margin-top: 30px;
        }
        
        .book-links a {
            color: #8B4513;
            text-decoration: none;
            font-weight: bold;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        
        .book-links a:hover {
            color: #A0522D;
            text-decoration: underline;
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
        
        .message {
            background: #f0f8ff;
            border: 1px solid #8B4513;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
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
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>📚 BookVerse</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="list_reviews.php">View Reviews</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="book-page-container">
            <div class="book-page">
                <div class="book-spine"></div>
                <div class="bookmark"></div>
                <div class="book-decoration">📚</div>
                
                <div class="book-content">
                    <h1 class="book-title">BookVerse</h1>
                    <p class="book-subtitle">Your Literary Journey Awaits</p>
                    
                    <div class="auth-tabs">
                        <button class="tab-btn active" onclick="showTab('login')">📖 Login</button>
                        <button class="tab-btn" onclick="showTab('register')">📝 Register</button>
                    </div>
                    
                    <?php if ($status == 'success'): ?>
                        <div class="message success-message">Registration successful! Please login with your credentials.</div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="message error-message"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <div id="login-tab" class="tab-content active">
                        <h2 class="chapter-title">Chapter 1: Sign In</h2>
                        <form action="login_handler.php" method="POST" class="book-form">
                            <div class="form-group">
                                <label for="email">📧 Email Address</label>
                                <input type="email" name="email" id="email" required placeholder="Enter your email">
                            </div>
                            
                            <div class="form-group">
                                <label for="password">🔒 Password</label>
                                <input type="password" name="password" id="password" required placeholder="Enter your password">
                            </div>
                            
                            <button type="submit" class="book-button">📖 Enter the Library</button>
</form>
                    </div>

                    <!-- Registration Form -->
                    <div id="register-tab" class="tab-content">
                        <h2 class="chapter-title">Chapter 1: Create Account</h2>
                        <form action="register_handler.php" method="POST" onsubmit="return validateRegistrationForm()" class="book-form">
                            <div class="form-group">
                                <label for="name">👤 Full Name</label>
                                <input type="text" name="name" id="name" required placeholder="Enter your full name">
                            </div>
                            
                            <div class="form-group">
                                <label for="regEmail">📧 Email Address</label>
                                <input type="email" name="email" id="regEmail" required placeholder="Enter your email">
                            </div>
                            
                            <div class="form-group">
                                <label for="regPassword">🔒 Password</label>
                                <input type="password" name="password" id="regPassword" required placeholder="Create a secure password">
                                <small>Password must be at least 6 characters long</small>
                            </div>
                            
                            <button type="submit" class="book-button">📚 Join the Library</button>
                        </form>
                    </div>
                    
                    <div class="book-links">
                        <a href="index.php">🏠 Return Home</a>
                    </div>
                </div>
                
                <div class="page-number">Page 1</div>
            </div>
        </div>
    </main>

<script src="validation.js"></script>
    <script>
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Remove active class from all buttons
            const tabButtons = document.querySelectorAll('.tab-btn');
            tabButtons.forEach(button => button.classList.remove('active'));
            
            // Show selected tab content
            document.getElementById(tabName + '-tab').classList.add('active');
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }
    </script>
</body>
</html>