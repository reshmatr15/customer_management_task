<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "u670329957_cloudbizerpv6";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$truncateSql = "TRUNCATE TABLE customer2";
if (!$conn->query($truncateSql)) {
    echo json_encode(['success' => false, 'message' => 'Failed to clear customer2: ' . $conn->error]);
    $conn->close();
    exit;
}

$copySql = "INSERT INTO customer2 (company,name,phone,email)
            SELECT company, name, phone, email FROM cberp_customers";

if ($conn->query($copySql) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'data copied successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error copying data: ' . $conn->error]);
}

$conn->close();
