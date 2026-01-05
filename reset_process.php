<?php
include 'db.php';

 $token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$timeNow = date("Y-m-d H:i:s");

$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare(
    "UPDATE admin_users 
     SET password=?, reset_token=NULL, reset_expiry=NULL 
     WHERE reset_token=? AND reset_expiry > ?"
);
$stmt->bind_param("sss", $hash, $token, $timeNow);
$stmt->execute();

if ($stmt->affected_rows === 1) {
    echo "<script>alert('Password reset successful.');</script><a href='index.php'>Login</a>";
} else {
    echo "Invalid or expired token";
}
