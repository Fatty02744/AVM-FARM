  <?php include 'includes/header.php'; ?>
  <?php include 'db_connect.php'; ?>

  <?php
 
    $catid = $_GET['id'];
$uid = $_SESSION['userid'];
$actype =  $_SESSION['actype']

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
                                                        <span>List of Tools and Equipment</span>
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
                                                       FOR APPROVAL REQUEST
                                                      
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
                                                     
                                                        
                                            <div class="table-responsive">
                                                
                                                <table class="table" id="example1" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>BORROWER NAME</th>
                                                            <th>TOOLS NAME</th>
                                                            <th>REQUEST STATUS</th>
                                          
                                                             <th>QTY</th>
                                                         <th>DATE REQUESTED</th>
                                                      <th>ACTION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                   if($actype=='STAFF'){

                                                       $r = mysqli_query($conn,"Select * from borrow");
                                                   }else{
  $r = mysqli_query($conn,"Select * from borrow where borrower_id = $uid ");
                                                      
                                                   
                                                   }
                                                     
                                                        while($rowr = mysqli_fetch_array($r))
                                                        {        
                                                            $id = $rowr['borrowid'];
                                                          $tid = $rowr['tools_id'];
                                                         
                                                          $bid = $rowr['borrower_id'];
                                                      
                                                          /* service query  */
									$user_query = mysqli_query($conn,"select * from users where userid = $bid ")or die(mysqli_error($conn));
									$user_row = mysqli_fetch_array($user_query);
   $cp = $user_row['cp'];
                                                        ?>
                                                        <tr>
                                                             <td><?php echo $rowr['borrower_id'];?></td>
                                                             <td>

                                                                <?php echo $user_row['lastname'];?>
                                                            </td>
                                                               <td><?php 
                                                                $a = mysqli_query($conn,"Select * from tools where toolID = '$tid'");
                   $rowa = mysqli_fetch_array($a);
                     
                    $toolname = $rowa['toolName'];
                  echo $toolname;
                                                               ?></td>
                                                            <td><?php echo $rowr['bstatus'];?></td>
                                                          
                                              
                                                         <td><?php echo $rowr['qty'];?></td>
                                                         <td><?php echo $rowr['date_borrow'];?></td>
                                                                   <td>
                                                                   <?php
                                                                   if($rowr['bstatus'] == 'Approved'){?>
              <a href="update.php<?php echo '?id='.$id; ?>&r=1"  class="btn btn-info btn-round" >RETURN</a> 
                                                      
                                                                  <?php }else{ ?>
              <a href="update.php<?php echo '?id='.$id; ?>&cp=<?php echo $cp; ?>&r=0"  class="btn btn-info btn-round" >ACCEPTED</a> <a href="update1.php<?php echo '?id='.$id; ?>&cp=<?php echo $cp; ?>"  class="btn btn-danger btn-round">DENY</a> 
                                                      
                                                                <?php   }
                                                                   ?> 
 </td>
                                                       </tr>
                                                       <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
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
