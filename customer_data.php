<?php
include 'fetchdata.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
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
    <title>DataTable</title>

    <!-- Fontfaces CSS-->
    <link href="css/font-face.css" rel="stylesheet" media="all">
    <link href="vendor/fontawesome-7.1.0/css/all.min.css" rel="stylesheet" media="all">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    

    <!-- Bootstrap CSS-->
    <link href="vendor/bootstrap-5.3.8.min.css" rel="stylesheet" media="all">
    <link href="css/pagination.css" rel="stylesheet" media="all">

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
        
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="#">
                    <img src="images/icon/logo.png" alt="Cool Admin" />
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        <li >
                            <a class="js-arrow" href="#">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                         
                        </li>
                        
                       
                        
                        
                    </ul>
                  
                </nav>
            </div>
        </aside>
     
        
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                             <div class="table-data__tool-right">
                                       <button id="copyBtn" class="au-btn au-btn-icon au-btn--green au-btn--small">
                                            COPY DATA</button><i id="status"></i>
                                        
                                    </div>
                                    <div class="select-wrapper">
                                     <form class="form-header" action="" method="GET">
                                <input class="au-input au-input--xl" type="text"  name="name" value="<?= htmlspecialchars($_GET['name'] ?? '') ?>" placeholder="Search name"/>
                                <button class="au-btn--submit" type="submit">
                                    <i class="zmdi zmdi-search"></i>
                                </button>
        </div>

        <div class="select-wrapper">
                                     <form class="form-header" action="" method="GET">
                                <input class="au-input au-input--xl" type="text" name="city" value="<?= htmlspecialchars($_GET['city'] ?? '') ?>" placeholder="Search City" />
                                <button class="au-btn--submit" type="submit">
                                    <b class="zmdi zmdi-search" style="color:white;"></b>
                                </button>
        </div>
                            <div class="header-button">
                                
                                <div class="account-wrap">
                                    <div class="account-item clearfix js-item-menu">
                                        <div class="image">
                                            <img src="images/icon/admin.jpg" alt="" />
                                        </div>
                                        <div class="content">
                                            <a class="js-acc-btn" href="#">Hi, <?= $_SESSION['admin']['username'] ?></a>
                                        </div>
                                        <div class="account-dropdown js-dropdown">
                                            <div class="info clearfix">
                                                <div class="image">
                                                    <a href="#">
                                                        <img src="images/icon/admin.jpg" alt="" />
                                                    </a>
                                                </div>
                                                <div class="content">
                                                    <h5 class="name">
                                                        <a href="#"><?= $_SESSION['admin']['username'] ?></a>
                                                    </h5>
                                                    <span class="email"><?= $_SESSION['admin']['email'] ?></span>
                                                </div>
                                            </div>
                                         
                                            <div class="account-dropdown__footer">
                                                <a href="logout.php">
                                                    <i class="zmdi zmdi-power"></i>Logout</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- END HEADER DESKTOP-->

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        
                        <div class="row">
                            <div class="col-md-12">
                                <!-- DATA TABLE -->
                                <h3 class="title-5 m-b-35">data table</h3>
           
                                <div class="table-data__tool">
                                    <div class="table-data__tool-left">
                                        <div class="select-wrapper">
                                            <form method="get">
                                                     
<input type="hidden" name="sort" value="<?= $sort ?>">
<input type="hidden" name="order" value="<?= strtolower($order) ?>">
    Show
    <select class="form-select form-select-lg" name="limit" onchange="this.form.submit()">
        <?php foreach ([10,20,50,100] as $val) { ?>
            <option value="<?= $val ?>" <?= ($limit == $val) ? 'selected' : '' ?>>
                <?= $val ?>
            </option>
        <?php } ?>
    </select>
    entries
</form>
                                        
                                            
                                        </div>
                                        
                                        
                                    </div>
                                     <div class="select-wrapper">
                                     <form class="form-header" action="" method="GET">
                                <input class="au-input au-input--xl" type="text" name="q"   value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Search all..." />
                                <button class="au-btn--submit" type="submit">
                                    <i class="zmdi zmdi-search"></i>
                                </button>
        </div>
        
        <div class="select-wrapper">
                                <button  style="color:white;" class="au-btn--submit"  type="button" onclick="window.location.href='customer_data.php'">
    Clear
    </button>
      
                            </form>
                            </div>
                                    <div class="table-data__tool-right">
                                       <button onclick="window.open('add_customer.php', '_blank')" class="au-btn au-btn-icon au-btn--green au-btn--small">
                                            <i class="zmdi zmdi-plus">Add Customer</i></button>
                                        
                                    </div>
                                </div>
                                <div class="table-responsive table-responsive-data2">
                                    <table class="table table-data2" style="overflow-x:visible;">
                                        <thead>
                                            <tr>
                                                <?php
function sortLink($label,$column,$sort,$toggle_order,$page,$limit){
    $qs = http_build_query(array_merge($_GET, ['sort'=>$column,'order'=>$toggle_order,'page'=>$page,'limit'=>$limit]));
    return "<a href='?".$qs."'>".$label."</a>";
}
?>
                                                <th>
                                                    <label class="au-checkbox">
                                                        <input type="checkbox">
                                                        <span class="au-checkmark"></span>
                                                    </label>
                                                </th>
                                                 <th><?= sortLink('Name','name',$sort,$toggle_order,$page,$limit) ?></th>
    <th><?= sortLink('Address','address',$sort,$toggle_order,$page,$limit) ?></th>
    <th><?= sortLink('City','city',$sort,$toggle_order,$page,$limit) ?></th>
    <th><?= sortLink('Phone','phone',$sort,$toggle_order,$page,$limit) ?></th>
    <th><?= sortLink('Postbox','postbox',$sort,$toggle_order,$page,$limit) ?></th>
    <th><?= sortLink('Region','region',$sort,$toggle_order,$page,$limit) ?></th>
    <th><?= sortLink('Company','company',$sort,$toggle_order,$page,$limit) ?></th>
    <th><?= sortLink('Contact Email','email',$sort,$toggle_order,$page,$limit) ?></th>
                                                <th></th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($row =  $data_result->fetch_assoc()) { ?>
                                            <tr class="tr-shadow">
                                                <td>
                                                    <label class="au-checkbox">
                                                        <input type="checkbox">
                                                        <span class="au-checkmark"></span>
                                                    </label>
                                                </td>
                                                <td><?= $row['name']; ?></td>
                                                <td>
                                                    <span class="block-email"><?= $row['address']; ?></span>
                                                </td>
                                                <td class="desc"><?= $row['city']; ?></td>
                                                <td><?= $row['phone']; ?></td>
                                                <td>
                                                    <span class="status--process"><?= $row['postbox']; ?></span>
                                                </td>
                                                <td><?= $row['region']; ?></td>
                                                <td><?= $row['company']; ?></td>
                                                <td><?= $row['email']; ?></td>
                                                <td>
                                                    <div class="table-data-feature">
                                                       
                                                        <button class="item" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                                            <a href="Edit_customer.php?id=<?= $row['customer_id'] ?>"><i class="zmdi zmdi-edit"></i></a>
                                                        </button>
                                                        
                                                       
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="spacer"></tr>
                                            <?php } ?>
                                           
                                            
                                        </tbody>
                                    </table>
                                    <div class="pagination">
<?php if($page>1){ ?>
<a href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1])) ?>">Prev</a>
<?php } else { ?>
<a class="disabled">Prev</a>
<?php } ?>

<?php
$visible_pages = 10;
$start = max(1, $page-floor($visible_pages/2));
$end = min($total_pages, $start + $visible_pages - 1);
for($i=$start;$i<=$end;$i++){
?>
<a href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>" class="<?= ($i==$page)?'active':'' ?>"><?= $i ?></a>
<?php } ?>

<?php if($page<$total_pages){ ?>
<a href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1])) ?>">Next</a>
<?php } else { ?>
<a class="disabled">Next</a>
<?php } ?>
</div>

                                </div>
                                <!-- END DATA TABLE -->
                            </div>
                            
                        </div>
                       
                      
                    </div>
                </div>
            </div>
        </div>

    </div>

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
        document.getElementById("copyBtn").addEventListener("click", function() {
            const status = document.getElementById("status");
            status.textContent = "Copying data...";

            fetch("copy_data.php")
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        status.textContent = data.message;
                    } else {
                        status.textContent = "Error: " + data.message;
                    }
                })
                .catch(err => {
                    status.textContent = "Error: " + err;
                });
        });
    </script>

</body>

</html>
<!-- end document-->
