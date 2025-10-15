<?php
include 'db_connect.php'; // Use the connection file from Step A

// [CO5] 1. Server-Side Validation: Check if data is received and not empty
if (!isset($_POST['name'], $_POST['email'], $_POST['password']) || 
    empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password'])) {
    header("Location: register.php?error=" . urlencode('Please fill all registration fields!'));
    exit();
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];

// Additional validation
if (strlen($name) < 2) {
    header("Location: register.php?error=" . urlencode('Name must be at least 2 characters long.'));
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: register.php?error=" . urlencode('Please enter a valid email address.'));
    exit();
}

if (strlen($password) < 6) {
    header("Location: register.php?error=" . urlencode('Password must be at least 6 characters long.'));
    exit();
}

// 2. Hash the password for secure storage
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 3. [CO5] CREATE: Insert new user into the database
$stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");

try {
    $stmt->execute([$name, $email, $password_hash]);
    
    // Redirect to login page after successful registration
    header("Location: login.php?status=success");
    exit();

} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // Error code for unique constraint violation (duplicate email)
        header("Location: register.php?error=" . urlencode('This email is already registered.'));
        exit();
    } else {
        header("Location: register.php?error=" . urlencode('Registration failed. Please try again.'));
        exit();
    }
}
?>