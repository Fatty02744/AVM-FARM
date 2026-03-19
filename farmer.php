  <?php include 'includes/header.php'; ?>
  <?php include 'db_connect.php'; ?>

  <?php
 
    $catid = $_GET['id'];
//echo 'idd'.$catid;
?>
   <link href="src/facebox.css" media="screen" rel="stylesheet"
          type="text/css" />

    <script src="src/facebox.js" type="text/javascript"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('a[rel*=facebox]').facebox({
                loadingImage : 'src/loading.gif',
                closeImage   : 'src/closelabel.png'
            })
        })
    </script>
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
                                                       FARMER INFORMATION 
                                                      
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
                                                            <th>FIRSTNAME</th>
                                                            <th>LASTNAME</th>
                                                            
                                                             <th>MIDDLENAME</th>
                                                        
                                            
                                                            <th>CP</th>
                                                           <th>TASK1</th>
                                                            <th>TASK2</th>
                                                             <th>TASK3</th>
                                                              <th>TASK4</th>
                                                               <th>TASK5</th>
                                                                <th>TASK6</th>

                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                   
                                                           $r = mysqli_query($conn,"Select * from users where actype='FARMER'");
                                                      
                                                   
                                                        while($rowr = mysqli_fetch_array($r))
                                                        {        
                                                          
                                                        
                                                        ?>
                                                        <tr>
                                                             <td><?php echo $rowr['userid'];?></td>
                                                               <td><?php echo $rowr['firstname'];?></td>
                                                            <td><?php echo $rowr['lastname'];?></td>
                                                            <td><?php echo $rowr['middlename'];?></td>
                                               
                                          
                                               
                                                            <td> <?php echo $rowr['cp'];?></a></td>
                                                                   <td><a class="btn btn-info btn-round" href="taskstat.php?id=<?php echo $rowr['userid'];?>&c=1" >
                                                                    <?php if($rowr['coc1'] == '1'){
                                                                    echo 'C';}
                                                                    else{
                                                                        echo $rowr['coc1'];
                                                                        }?></a></td>
                                                                          <td><a class="btn btn-info btn-round" href="taskstat.php?id=<?php echo $rowr['userid'];?>&c=2" >
                                                                             <?php if($rowr['coc2'] == '1'){
                                                                    echo 'C';}
                                                                    else{
                                                                        echo $rowr['coc2'];
                                                                        }?></a></td>
                                                                                 <td><a class="btn btn-info btn-round"  href="taskstat.php?id=<?php echo $rowr['userid'];?>&c=3" >
                                                                                     <?php if($rowr['coc3'] == '1'){
                                                                    echo 'C';}
                                                                    else{
                                                                        echo $rowr['coc3'];
                                                                        }?></a></td>
                                                                                        <td><a class="btn btn-info btn-round"  href="taskstat.php?id=<?php echo $rowr['userid'];?>&c=4" >
                                                                                             <?php if($rowr['coc4'] == '1'){
                                                                    echo 'C';}
                                                                    else{
                                                                        echo $rowr['coc4'];
                                                                        }?></a></td>
                                                                                               <td><a class="btn btn-info btn-round" href="taskstat.php?id=<?php echo $rowr['userid'];?>&c=5" >
                                                                                                 <?php if($rowr['coc5'] == '1'){
                                                                    echo 'C';}
                                                                    else{
                                                                        echo $rowr['coc5'];
                                                                        }?></a></td>
                                                                                                      <td><a  class="btn btn-info btn-round"  href="taskstat.php?id=<?php echo $rowr['userid'];?>&c=6" >
                                                                                                         <?php if($rowr['coc6'] == '1'){
                                                                    echo 'C';}
                                                                    else{
                                                                        echo $rowr['coc6'];
                                                                        }?></a></td>

                                                              <td><a href="#"  class="btn btn-danger btn-round">DELETE</a> </td>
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
