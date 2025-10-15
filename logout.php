<?php
// logout.php
include 'db_connect.php';
// [CO5] State Management: Destroy the session to log out
session_unset();
session_destroy();
header("Location: index.html"); // Redirect to home page
exit();
?>
