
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
    <title>ADD CUSTOMER</title>

    <!-- Fontfaces CSS-->
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/fontawesome-7.1.0/css/all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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
                            <form id="myForm" action="insert_customer.php" method="post">
                                  <p id="error" style="color:red;">
                                    <?php
                                    if (isset($_GET['error'])) {
                                        if ($_GET['error'] == 'invalid') {
                                            echo "Invalid username or password.";
                                        } elseif ($_GET['error'] == 'empty') {
                                            echo "Please fill in all fields.";
                                        }
                                    }
                                    ?>
                                    </p>
                                 
                                <div class="form-group">
                                    <label>Name</label>
                                    <input class="au-input au-input--full" type="text" name="name"  id="name" placeholder="Name">
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <input class="au-input au-input--full" type="text" name="address"  id="address" placeholder="Address">
                                </div>
                                <div class="form-group">
                                    <label>City</label>
                                    <input class="au-input au-input--full" type="text" name="city"  id="city"  placeholder="City"  >
                                </div>
                                 <div class="form-group">
                                    <label>Phone</label>
                                    <input class="au-input au-input--full" type="text" name="phone" id="phone" placeholder="Phone">
                                </div>
                                 <div class="form-group">
                                    <label>Postbox</label>
                                    <input class="au-input au-input--full" type="text" name="postbox" id="postbox" placeholder="Postbox">
                                </div>
                                 <div class="form-group">
                                    <label>Region</label>
                                    <input class="au-input au-input--full" type="text" name="region" id="region" placeholder="Region">
                                </div>
                                 <div class="form-group">
                                    <label>Company</label>
                                    <input class="au-input au-input--full" type="text" name="company" id="company" placeholder="Company">
                                </div>
                                 <div class="form-group">
                                    <label>Contact Email</label>
                                    <input class="au-input au-input--full" type="email" name="email" id="email" placeholder="Email">
                                </div>
                               
                                <button class="au-btn au-btn--block au-btn--green m-b-20" type="submit">ADD</button>
                               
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
    

<script>
$(document).ready(function () {
    $("#myForm").submit(function (e) {
        e.preventDefault(); 
 });
});
        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let address= $("#address").val().trim();
        let city= $("#city").val().trim();
        let phone= $("#phone").val().trim();
        let postbox= $("#postbox").val().trim();
        let region= $("#region").val().trim();  
        let company= $("#company").val().trim();
        

        $("#error").text(""); 

        if (name === "") {
            $("#error").text("Name is required");
            return;
        }

         if (address === "") {
            $("#error").text("Address is required");
            return;
        }
         if (city === "") {
            $("#error").text("City is required");
            return;
        }
         if (phone === "") {
            $("#error").text("Phone is required");
            return;
        }
         if (postbox === "") {
            $("#error").text("Postbox is required");
            return;
        }
         if (region === "") {
            $("#error").text("Region is required");
            return;
        }
         if (company === "") {
            $("#error").text("Company is required");
            return;
        }
         if (email === "") {
            $("#error").text("Email is required");
            return;
        }

        
        let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if (!emailPattern.test(email)) {
            $("#error").text("Enter valid email");
            return;
        }


        alert("Form validated successfully!");
        $("#myForm").submit(); 
   

</script>

</body>

</html>
<!-- end document-->