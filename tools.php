  <?php include 'includes/header.php'; ?>
  <?php include 'db_connect.php'; ?>

  <?php
 
    $catid = $_GET['id'];
//echo 'idd'.$catid;
$type = $_SESSION['actype'];
$id = $_SESSION['userid'];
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
                                                            
                                                            </a>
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
                                                        <?php
                                                        if ($catid==''){echo 'All Records';
                                                        }elseif ($catid=='t'){
                                                      echo 'Equipment for All Units';
                                                        }elseif($catid=='r'){
                                                            echo 'Raise Organic Chicken';
                                                        }elseif($catid=='p'){
                                                         echo 'Produce Organic Vegetables';
                                                        }
                                                        ?>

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
                                                            <th>ID</th>
                                                            <th>Category</th>
                                                            <th>Tool Name</th>
                                                            <th>Quantity</th>
                                                          
                                                            <th>Availability</th>
                                                             <?php if($type == 'ADMIN'){?>
                                                            <th>Action</th>
                                                                 <?php }elseif(($type == 'STUDENTS') || ($type == 'FARMER')){?>
  <th>Action</th>
                                                                     <?php }?>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                        if ($catid==''){
                                                          $r = mysqli_query($conn,"Select * from tools");
                                                        }elseif ($catid=='t'){
                                                        $r = mysqli_query($conn,"Select * from tools where category='Equipment for All Units'");
                                                        }elseif($catid=='r'){
                                                          $r = mysqli_query($conn,"Select * from tools where category='Raise Organic Chicken'");  
                                                        }elseif($catid=='p'){
                                                          $r = mysqli_query($conn,"Select * from tools where category='Produce Organic Vegetables'");  
                                                      
                                                        }
                                                   
                                                        while($rowr = mysqli_fetch_array($r))
                                                        {        
                                                                $toolID = $rowr['toolID'];
                                                                $category= $rowr['category'];
                                                                $toolName = $rowr['toolName'];
                                                                $quantity = $rowr['quantity'];
                                                          
                                                                $availability= $rowr['availability'];
                                                                
                                                                if ( $availability != 1){
                                                                $av ='Yes';
                                                                }else{
                                                                $av ='No';
                                                                }
                                                        
                                                        ?>
                                                        <tr>
                                                             <td><?php echo $toolID;?></td>
                                                               <td><?php echo $category;?></td>
                                                            <td><?php echo $toolName;?></td>
                                                            <td><?php echo  $quantity;?></td>
                                                
                                                            <td><?php echo $av;?></td>
                                                            <?php if($type == 'ADMIN'){?>
                                                            <td><a href="#"  class="btn btn-info btn-round" >EDIT</a> <a href="#"  class="btn btn-danger btn-round">DELETE</a> </td>
                                                        <?php }elseif(($type == 'STUDENTS') || ($type == 'FARMER')){?>
                                                         <td><a href="borrow.php?id=<?php echo $toolID;?>&sid=<?php echo $id;?>"  class="btn btn-info btn-round" >BORROW</a></td>
                                                         <?php }?>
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
