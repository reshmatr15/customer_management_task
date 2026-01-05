<?php
include 'db.php';

$email = $_POST['email'] ?? '';

$stmt = $conn->prepare(
    "SELECT id FROM admin_users WHERE email=? AND status='Active' LIMIT 1"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("If email exists, reset link will be sent.");
}

$user = $result->fetch_assoc();


$token = bin2hex(random_bytes(32));
$expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));

$upd = $conn->prepare(
    "UPDATE admin_users SET reset_token=?, reset_expiry=? WHERE id=?"
);
$upd->bind_param("ssi", $token, $expiry, $user['id']);
$upd->execute();


$link = "http://localhost/customer/reset_password.php?token=$token";

/* Replace this code using mail function */
echo "Reset link (for testing): <br>";
echo "<a href='$link'>$link</a>";
