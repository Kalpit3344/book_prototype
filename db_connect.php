<?php
// db_connect.php (The secure link to your MySQL server)
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Start session for all pages that include this file
}

// 1. Database Credentials
$host = 'localhost';
$db   = 'bookverse_db';
$user = 'root'; 
// !!! Use the password you set for the root user in the previous steps !!!
$pass = ''; 
// !!! Use the new port number (3307) if you changed it in my.ini !!!
$port = '3306'; 

$charset = 'utf8mb4';

// 2. Data Source Name (DSN) - Includes the new port
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

// 3. Connection Options (Standard setup for security and error handling)
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// 4. Connect to the Database
try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     // The $pdo object is now ready to execute SQL queries
} catch (\PDOException $e) {
     // If connection fails, display error and stop script execution
     exit("Database connection failed: " . $e->getMessage()); 
}
?>