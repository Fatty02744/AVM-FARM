  <?php include 'includes/header.php'; ?>
  <?php include 'db_connect.php'; ?>

<?php

$sid = $_GET['sid'];
if(isset($_POST['add_staff'])) {
    $tid = $_POST['tid'];
    $sid = $_POST['sid'];
    $qty= $_POST['qty'];
    $bdate = $_POST['bdate'];
    $dreturn = '';
    $status = 'Pending';

    $query = "INSERT INTO borrow (borrower_id, tools_id, qty, date_borrow, bstatus, date_return) VALUES ('$sid', '$tid', '$qty', '$bdate', '$status', '$dreturn')";

  if(mysqli_query($conn, $query)) {

   header("Location: borrowed.php");
    exit();

  } else {
    die("Error with the query");

  }
  

    
}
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
                                                        <h4>DASHBOARD</h4>
                                                        <span>BORROWING INFORMATION</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="page-header-breadcrumb">
                                                    <ul class="breadcrumb-title">
                                                        <li class="breadcrumb-item">
                                                            <a href="index.html">
                                                                <i class="icofont icofont-home"></i>
                                                            </a>
                                                        </li>
                                                        <li class="breadcrumb-item"><a href="#!">Pages</a>
                                                        </li>
                                                        <li class="breadcrumb-item"><a href="#!">Sample page</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Page-header end -->
                                     
                                   <div class="page-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>
                                                       BORROWING INFORMATION
                                                      
                                                        </h5>
                                                        <div class="card-header-right">
                                                            <ul class="list-unstyled card-option" style="width: 35px;">
                                                                <li class=""><i class="icofont icofont-simple-left"></i></li>
                                                                <li><i class="icofont icofont-maximize full-card"></i></li>
                                                                <li><i class="icofont icofont-minus minimize-card"></i></li>
                                                                <li><i class="icofont icofont-refresh reload-card"></i></li>
                                                                <li><i class="icofont icofont-error close-card"></i></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                             
                                                  <div class="card-block">
                                                        
                                                            <form action="" method="POST">
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label"></label>
                                                                    <div class="col-sm-10">
                                                                        <input type="hidden" name="sid" value="<?php echo $sid;?>" class="form-control form-control-uppercase" placeholder="Type your title in firstname">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">TOOLS</label>
                                                                    <div class="col-sm-10">
                                                                        <?php
                    //get the name of the member
                    $id = $_GET['id'];

                    $a = mysqli_query($conn,"Select * from tools where toolID = '$id'");
                   $rowa = mysqli_fetch_array($a);
                     
                    $tname = $rowa['toolName'];
                  $qty = $rowa['quantity'];
                echo '<h2>'.$tname.' Available QTY:'.$qty.'</h2>';
                ?>
                                                                        <input type="hidden"  name="tid" value="<?php echo $id;?>" class="form-control form-control-uppercase">
                                                                    </div>
                                                                </div>
                                                                 
                                                                 <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">QTY</label>
                                                                        <div class="col-sm-10">
                                                                        <input type="text" name="qty" class="form-control"
                                                                        >
                                                                    </div>
                                                                    </div>
                                                                    
                                                                           <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">DATE BORROW</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="date" name="bdate" class="form-control"
                                                                        placeholder="Type Date">
                                                                    </div>
                                                                </div>
                                                                    
                                                                          
                                                                
                                                            

<div class="text-end">
 
    <button type="submit" class="btn btn-info" name="add_staff">SAVE</button>
</div>

   
                                                                        </form>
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

<script src="datatable/jquery.dataTables.min.js"></script>
	<script src="datatable/dataTables.bootstrap.min.js"></script>
	<script>
	  $(function () {
	    $('#example1').DataTable()
	    $('#example2').DataTable({
	      'paging'      : true,
	      'lengthChange': false,
	      'searching'   : false,
	      'ordering'    : true,
	      'info'        : true,
	      'autoWidth'   : false
	    })
	  })
	</script>
</body>

</html>
