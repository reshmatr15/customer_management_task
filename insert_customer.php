<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $postbox = $conn->real_escape_string($_POST['postbox']);
    $region = $conn->real_escape_string($_POST['region']);
    $company = $conn->real_escape_string($_POST['company']);
    $email = $conn->real_escape_string($_POST['email']);

    if($name == "" || $address == "" || $city == "" || $phone == "" || $postbox == "" || $region == "" || $company == "" || $email == ""){
        
    header("Location: add_customer.php?error=empty");
    exit;

    }

    $sql = "
        INSERT INTO cberp_customers
        (name, address, city, phone, postbox, region, company, email, status)
        VALUES
        ('$name', '$address', '$city', '$phone', '$postbox', '$region', '$company', '$email', 'Approved')
    ";

    $conn->query($sql);

    
    header("Location: customer_data.php");
    exit;
}
?>
