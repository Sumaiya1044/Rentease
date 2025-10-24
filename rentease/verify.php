<?php
session_start();
include "dbconfig.php";

if (!isset($_GET['token'])) {
    die("Invalid request.");
}

$token = $_GET['token'];

$stmt = $conn->prepare("SELECT user_id, is_verified FROM users WHERE verification_token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    echo "Invalid or expired token.";
    exit();
}

$stmt->bind_result($user_id, $is_verified);
$stmt->fetch();

if ($is_verified) {
    echo "Your email is already verified. You can <a href='login.php'>login</a>.";
    exit();
}

// mark verified and clear token
$update = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE user_id = ?");
$update->bind_param("i", $user_id);
if ($update->execute()) {
    echo "<p style='color:green'>Email verified successfully! You can now <a href='login.php'>login</a>.</p>";
} else {
    echo "Verification failed. Try again later.";
}
$update->close();
$stmt->close();
$conn->close();
