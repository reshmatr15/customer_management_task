<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die('Invalid request');
}

$id = (int)$_GET['id'];

$sql = "SELECT * FROM cberp_customers WHERE customer_id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die('Record not found');
}

$customer = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>EDIT CUSTOMER</title>

    <!-- Fontfaces CSS-->
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/fontawesome-7.1.0/css/all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-5.3.8.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="css/aos.css" rel="stylesheet" media="all">
    <link href="vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="css/swiper-bundle-12.0.3.min.css" rel="stylesheet" media="all">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="css/theme.css" rel="stylesheet" media="all">

</head>

<body>
    <div class="page-wrapper">
        <div class="page-content--bge5">
            <div class="container">
                <div class="login-wrap">
                    <div class="login-content">
                        <div class="login-logo">
                            <a href="#">
                                <img src="images/icon/logo.png" alt="CoolAdmin">
                            </a>
                        </div>
                        <div class="login-form">
                            <form action="update_customer.php" method="post">
                                 <input  type="hidden" name="id" value="<?= htmlspecialchars($customer['customer_id']) ?>">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input class="au-input au-input--full" type="text" name="name" value="<?= htmlspecialchars($customer['name']) ?>">
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <input class="au-input au-input--full" type="text" name="address" value="<?= htmlspecialchars($customer['address']) ?>">
                                </div>
                                <div class="form-group">
                                    <label>City</label>
                                    <input class="au-input au-input--full" type="text" name="city" value="<?= htmlspecialchars($customer['city']) ?>"  >
                                </div>
                                 <div class="form-group">
                                    <label>Phone</label>
                                    <input class="au-input au-input--full" type="text" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>">
                                </div>
                                 <div class="form-group">
                                    <label>Postbox</label>
                                    <input class="au-input au-input--full" type="text" name="postbox" value="<?= htmlspecialchars($customer['postbox']) ?>">
                                </div>
                                 <div class="form-group">
                                    <label>Region</label>
                                    <input class="au-input au-input--full" type="text" name="region" value="<?= htmlspecialchars($customer['region']) ?>">
                                </div>
                                 <div class="form-group">
                                    <label>Company</label>
                                    <input class="au-input au-input--full" type="text" name="company" value="<?= htmlspecialchars($customer['company']) ?>">
                                </div>
                                 <div class="form-group">
                                    <label>Contact Email</label>
                                    <input class="au-input au-input--full" type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>">
                                </div>
                               
                                <button class="au-btn au-btn--block au-btn--green m-b-20" type="submit">UPDATE</button>
                               
                            </form>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS-->
    <!-- Jquery JS-->
    <script src="js/vanilla-utils.js"></script>
    <!-- Bootstrap JS-->
    <script src="vendor/bootstrap-5.3.8.bundle.min.js"></script>
    <!-- Vendor JS       -->
    <script src="vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.min.js"></script>
    <script src="vendor/chartjs/chart.umd.js-4.5.1.min.js"></script>

    <!-- Main JS-->
    <script src="js/bootstrap5-init.js"></script>
    <script src="js/main-vanilla.js"></script>
    <script src="js/swiper-bundle-12.0.3.min.js"></script>
    <script src="js/aos.js"></script>
    <script src="js/modern-plugins.js"></script>

</body>

</html>
<!-- end document-->