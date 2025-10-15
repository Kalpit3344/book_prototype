<?php
include 'db_connect.php'; 

// Debug: Log the POST data
error_log("Login attempt - Email: " . ($_POST['email'] ?? 'not set') . ", Password length: " . (isset($_POST['password']) ? strlen($_POST['password']) : 'not set'));

// [CO5] 1. Server-Side Validation
if (empty($_POST['email']) || empty($_POST['password'])) {
    error_log("Login failed: Empty email or password");
    header("Location: login.php?error=" . urlencode('Please enter both email and password.'));
    exit();
}

$email = trim($_POST['email']);
$password = $_POST['password'];

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: login.php?error=" . urlencode('Please enter a valid email address.'));
    exit();
}

// 2. [CO5] READ: Fetch the user record by email
$stmt = $pdo->prepare("SELECT user_id, name, password_hash FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    
    // 3. [CO5] State Management: Login Successful - Start Session
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['name'] = $user['name'];
    
    error_log("Login successful for user: " . $user['name']);
    
    // Redirect to the Reviews Listing Page (where CRUD starts)
    header("Location: list_reviews.php"); 
    exit();
    
} else {
    // Login failed
    error_log("Login failed: Invalid credentials for email: " . $email);
    header("Location: login.php?error=" . urlencode('Invalid email or password.'));
    exit();
}
?>