  <?php include 'includes/header.php'; ?>
  <?php include 'db_connect.php'; ?>

<?php


if(isset($_POST['add_staff'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $mname= $_POST['mname'];
    $gender = $_POST['gender'];
    $actype= $_POST['actype'];
    $cp = $_POST['cp'];
      $bdate = $_POST['bdate'];
        $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $coc1='PENDING';
$coc1='PENDING';
$coc2='PENDING';
$coc3='PENDING';
$coc4='PENDING';
$coc5='PENDING';
$coc6='PENDING';

$e1='';
$e2='';
$e3='';
$e4='';
$e5='';
$e6='';


if($actype=='STUDENTS'){
  $stmt = $conn->prepare("INSERT INTO users (firstname, middlename, lastname, gender, bdate, cp, actype, address,username,password,coc1,coc2,coc3,coc4,coc5,coc6) VALUES (?, ?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("ssssssssssssssss", $fname, $mname, $lname, $gender,$bdate, $cp,$actype, $address,$username,$password,$coc1,$coc2,$coc3,$coc4,$coc5,$coc6);
    
  }else{
     $stmt = $conn->prepare("INSERT INTO users (firstname, middlename, lastname, gender, bdate, cp, actype, address,username,password,coc1,coc2,coc3,coc4,coc5,coc6) VALUES (?, ?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("ssssssssssssssss", $fname, $mname, $lname, $gender,$bdate, $cp,$actype, $address,$username,$password,$e1,$e2,$e3,$e4,$e5,$e6);
  }
  $stmt->execute();
    $stmt->close();

    header("Location: allusers.php");
    exit();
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
                                                        <span>Add New Staff</span>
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
                                                       USERS INFORMATION
                                                      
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
                                                                    <label class="col-sm-2 col-form-label">FIRST NAME</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" name="fname"   class="form-control form-control-uppercase" placeholder="Type your title in firstname">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">MIDDLE NAME</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text"  name="mname" class="form-control form-control-uppercase" placeholder="Type your title in middlename">
                                                                    </div>
                                                                </div>
                                                                   <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">LAST NAME</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" name="lname"   class="form-control form-control-uppercase"  placeholder="Type your title in lastname">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">GENDER</label>
                                                                        <div class="col-sm-5">
                                                                            <select name="gender" class="form-control">
                                                                                <option value="MALE">MALE</option>
                                                                                <option value="FEMALE">FEMALE</option>
                                                                                
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                     <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">ACCOUNT TYPE</label>
                                                                        <div class="col-sm-5">
                                                                            <select name="actype" class="form-control">
                                                                            <option value="ADMIN">ADMIN</option>
                                                                                <option value="STAFF">STAFF</option>
                                                                                <option value="STUDENTS">STUDENTS</option>
                                                                                <option value="FARMER">FARMER</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                           <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">BIRTHDATE</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="date" name="bdate" id="bdate"  class="form-control"
                                                                        placeholder="Type Birthdate">
                                                                    </div>
                                                                </div>
                                                                 <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">AGE</label>
                                                                            <div class="col-sm-10">
                                                                         <input type="text" name="age" id="age" class="form-control" readonly>
                                                                            </div>
                                                                        </div>
                                                                        <script>
document.getElementById("bdate").addEventListener("change", function () {
    let birthDate = new Date(this.value);
    let today = new Date();

    let age = today.getFullYear() - birthDate.getFullYear();
    let monthDiff = today.getMonth() - birthDate.getMonth();

    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }

    document.getElementById("age").value = age;
});
</script>
                                                                     <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">CP NUMBER</label>
                                                                            <div class="col-sm-10">
                                                                                <input type="text" name="cp" class="form-control"
                                                                                placeholder="Content must be in 11 digits"
                                                                                maxlength="11">
                                                                            </div>
                                                                        </div>
                                                                           <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">ADDRESS</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" name="address" class="form-control form-control-uppercase"
                                                                        placeholder="Type Address">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">USERNAME</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="text" name="username" class="form-control"
                                                                        placeholder="Type the username">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">PASSWORD</label>
                                                                    <div class="col-sm-10">
                                                                        <input type="password" name="password" class="form-control"
                                                                        placeholder="Password input">
                                                                    </div>
                                                                </div>

<div class="text-end">
 
    <button type="submit" class="btn btn-info" name="add_staff">ADD</button>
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
