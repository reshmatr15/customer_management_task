<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

     $name = $conn->real_escape_string($_POST['name']);
    $address= $conn->real_escape_string($_POST['address']);
    $city= $conn->real_escape_string($_POST['city']);
    $phone = $conn->real_escape_string($_POST['phone']);
     $postbox= $conn->real_escape_string($_POST['postbox']);
      $region = $conn->real_escape_string($_POST['region']);
       $company = $conn->real_escape_string($_POST['company']);
        $id = $conn->real_escape_string($_POST['id']);
         $email= $conn->real_escape_string($_POST['email']);


    $update = "
        UPDATE cberp_customers SET
        name = '$name',
        address = '$address',
        city = '$city'
        ,phone = '$phone',
        postbox = '$postbox',
        region = '$region',
        company = '$company',   
        email = '$email'   
        WHERE customer_id = $id
    ";

    $conn->query($update);

   
    header("Location: customer_data.php");
    exit;
}
?>
