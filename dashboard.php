  <?php 

  include 'includes/header.php'; ?>
  <?php include 'db_connect.php'; ?>
    <?php
 

$actype = $_SESSION['actype'];
//echo $actype;
?>
  <body>

    <!-- Pre-loader end -->
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">

     <?php include 'includes/navbar.php'; ?>
            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                      <?php include 'includes/menubar.php'; ?>
                    <div class="pcoded-content">
                        <div class="pcoded-inner-content">
                            <div class="main-body">
                                <div class="page-wrapper">
    <!-- Page-header start -->
                                    <div class="page-header card">
                                        <div class="row align-items-end">
                                            <div class="col-lg-8">
                                                <div class="page-header-title">
                                                    <i class="icofont icofont icofont icofont-file-document bg-c-pink"></i>
                                                    <div class="d-inline">
                                                        <h4><?php echo $_SESSION['actype'];?> DASHBOARD</h4>
                                                      
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-sm-12">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>WEB-BASED FARM INVENTORY SYSTEM FOR AGRICULTURAL LEARNING CENTER WITH STUDENT COMPETENCY ACHIEVEMENTS</h5>
                                                      
                                                    </div>
                                                    <div class="card-block">
                                                        <p>
                                                            
Manage your training, tools, schedules, and farm monitoring in one centralized system.
</p>
                                            <div class="col-lg-4">
                                                <div class="page-header-breadcrumb">
                                                    <ul class="breadcrumb-title">
                                                        <li class="breadcrumb-item">
                                                            <a href="index.html">
                                                    
                                                       
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Page-header end -->
                                   <div class="page-body">
                                        <div class="row">
                                            <?php if(($actype =='ADMIN') || ($actype =='STAFF') ){?>

                                          
                                             <!-- card1 start -->
                                            <div class="col-md-6 col-xl-3">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <a href="tools.php"><i class="icofont icofont-tools bg-c-blue card1-icon"></i></a>
                                                        <span class="text-c-blue f-w-600">Equipment and Tools</span>
                                                        <h4>
<?php 

                    $a = mysqli_query($conn,"Select COUNT(*) AS total from tools");
                   $rowa = mysqli_fetch_array($a);
                    $total = $rowa['total'];
                    echo $total;
?>


                                                        </h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-blue f-16 icofont icofont-warning m-r-10"></i>Click to see all listed tools!
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- card1 end -->
                                            <!-- card1 start -->
                                            <div class="col-md-6 col-xl-3">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <a href="farmer.php"><i class="icofont icofont-wheat bg-c-green card1-icon"></i></a>
                                                        <span class="text-c-pink f-w-600">Farmers</span>
                                                        <h4><?php 

                    $a = mysqli_query($conn,"Select COUNT(*) AS total from users where actype='FARMER'");
                   $rowa = mysqli_fetch_array($a);
                    $total = $rowa['total'];
                    echo $total;
?>
</h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-pink f-16 icofont icofont-calendar m-r-10"></i>Click for Farmers Record
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- card1 end -->
                                            <!-- card1 start -->
                                            <div class="col-md-6 col-xl-3">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                      <a href="students.php"><i class="icofont icofont-hat bg-c-blue card1-icon"></i></a>
                                                        <span class="text-c-green f-w-600">Students</span>
                                                        <h4><?php 

                    $a = mysqli_query($conn,"Select COUNT(*) AS total from users where actype='STUDENTS'");
                   $rowa = mysqli_fetch_array($a);
                    $total = $rowa['total'];
                    echo $total;
?></h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-green f-16 icofont icofont-tag m-r-10"></i>Click for Students Record
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- card1 end -->
                                            <!-- card1 start -->
                                            <div class="col-md-6 col-xl-3">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <a href="borrower.php"><i class="icofont icofont-hammer bg-c-pink card1-icon"></i>
                                                        <span class="text-c-yellow f-w-600">Borrowed</span>
                                                        <h4><?php 

                    $a = mysqli_query($conn,"Select COUNT(*) AS total from borrow where bstatus='Pending'");
                   $rowa = mysqli_fetch_array($a);
                    $total = $rowa['total'];
                    echo $total;
?></h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-yellow f-16 icofont icofont-refresh m-r-10"></i>Click for Borrowed Tools Records
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
 <?php }
                                            ?>
                                         
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        
            </div>
        </div>

        <!-- Warning Section Starts -->
        <!-- Older IE warning message -->
    <!--[if lt IE 9]>
<div class="ie-warning">
    <h1>Warning!!</h1>
    <p>You are using an outdated version of Internet Explorer, please upgrade <br/>to any of the following web browsers to access this website.</p>
    <div class="iew-container">
        <ul class="iew-download">
            <li>
                <a href="http://www.google.com/chrome/">
                    <img src="assets/images/browser/chrome.png" alt="Chrome">
                    <div>Chrome</div>
                </a>
            </li>
            <li>
                <a href="https://www.mozilla.org/en-US/firefox/new/">
                    <img src="assets/images/browser/firefox.png" alt="Firefox">
                    <div>Firefox</div>
                </a>
            </li>
            <li>
                <a href="http://www.opera.com">
                    <img src="assets/images/browser/opera.png" alt="Opera">
                    <div>Opera</div>
                </a>
            </li>
            <li>
                <a href="https://www.apple.com/safari/">
                    <img src="assets/images/browser/safari.png" alt="Safari">
                    <div>Safari</div>
                </a>
            </li>
            <li>
                <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                    <img src="assets/images/browser/ie.png" alt="">
                    <div>IE (9 & above)</div>
                </a>
            </li>
        </ul>
    </div>
    <p>Sorry for the inconvenience!</p>
</div>
<![endif]-->
<!-- Warning Section Ends -->
<!-- Required Jquery -->
<script type="text/javascript" src="assets/js/jquery/jquery.min.js"></script>
<script type="text/javascript" src="assets/js/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript" src="assets/js/popper.js/popper.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap/js/bootstrap.min.js"></script>
<!-- jquery slimscroll js -->
<script type="text/javascript" src="assets/js/jquery-slimscroll/jquery.slimscroll.js"></script>
<!-- modernizr js -->
<script type="text/javascript" src="assets/js/modernizr/modernizr.js"></script>
<!-- am chart -->
<script src="assets/pages/widget/amchart/amcharts.min.js"></script>
<script src="assets/pages/widget/amchart/serial.min.js"></script>
<!-- Todo js -->
<script type="text/javascript " src="assets/pages/todo/todo.js "></script>
<!-- Custom js -->
<script type="text/javascript" src="assets/pages/dashboard/custom-dashboard.js"></script>
<script type="text/javascript" src="assets/js/script.js"></script>
<script type="text/javascript " src="assets/js/SmoothScroll.js"></script>
<script src="assets/js/pcoded.min.js"></script>
<script src="assets/js/demo-12.js"></script>
<script src="assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script>
var $window = $(window);
var nav = $('.fixed-button');
    $window.scroll(function(){
        if ($window.scrollTop() >= 200) {
         nav.addClass('active');
     }
     else {
         nav.removeClass('active');
     }
 });
</script>
</body>

</html>
