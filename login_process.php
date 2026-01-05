<?php
include 'db.php';


 $use = $_POST['username'];
$password = $_POST['password'];
if (empty($use) || empty($password)) {
    header("Location: index.php?error=empty");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, username, password, role ,email
     FROM admin_users 
 WHERE username = ? AND status = 'Active' 
     LIMIT 1"
);

$stmt->bind_param("s", $use);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows === 1) {

    $admin = $result->fetch_assoc();

   if (password_verify($password, $admin['password'])) {


      
        session_start();
    

        $_SESSION['admin'] = [
            'id' => $admin['id'],
            'username' => $admin['username'],
            'role' => $admin['role'],
            'email' => $admin['email']
        ];

        header("Location: customer_data.php");
        exit;

    } else {
        
        header("Location: index.php?error=invalid");
        
        exit;
    }

} else {
    header("Location: index.php?error=invalid");
    exit;
}
