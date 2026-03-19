  <?php include 'db_connect.php'; ?>
<?php

$get_id = $_GET['id'];

$cp = $_GET['cp'];

mysqli_query($conn,"update borrow set bstatus = 'Denied' where borrowid = '$get_id' ")or die(mysqli_error($conn));


 echo '<script type="text/javascript">
      alert("Sending Notification SMS.")
  document.location.href="http://localhost/avm/admin/done1.php?cp='.$cp.'";
  </script>';
?>
