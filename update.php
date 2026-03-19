  <?php include 'db_connect.php'; ?>
<?php

$get_id = $_GET['id'];
$r= $_GET['r'];
$cp = $_GET['cp'];

if($r=='1'){
mysqli_query($conn,"update borrow set bstatus = 'Returned' where borrowid = '$get_id' ")or die(mysqli_error($conn));
 echo '<script type="text/javascript">
      alert("Sending Notification SMS.")
  document.location.href="http://localhost:8080/avm/admin/borrower.php";
  </script>';

}elseif($r=='0'){
mysqli_query($conn,"update borrow set bstatus = 'Pending' where borrowid = '$get_id' ")or die(mysqli_error($conn));

 echo '<script type="text/javascript">
      alert("Sending Notification SMS.")
  document.location.href="http://localhost:8080/avm/admin/borrower.php";
  </script>';
}else{
mysqli_query($conn,"update borrow set bstatus = 'Approved' where borrowid = '$get_id' ")or die(mysqli_error($conn));
 echo '<script type="text/javascript">
      alert("Sending Notification SMS.")
  document.location.href="http://localhost:8080/avm/admin/done.php?cp='.$cp.'";
  </script>';

}



?>
