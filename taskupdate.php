
<?php

 include 'db_connect.php';

//require_once 'telerivet/telerivet.php';

$id = $_POST['id'];
$c = $_POST['c'];

if ($c ==1){
	$coc1=  $_POST['coc1'];// removes backslashes
	mysqli_query($conn,"update users SET coc1=$coc1 where userid=$id");
}elseif($c ==2){
	$coc2=  $_POST['coc2'];// removes backslashes
	mysqli_query($conn,"update users SET coc2=$coc2 where userid=$id");
}elseif($c ==3){
$coc3=  $_POST['coc3'];// removes backslashes
	mysqli_query($conn,"update users SET coc3=$coc3 where userid=$id");
}
elseif($c ==4){
	$coc4=  $_POST['coc4'];// removes backslashes
	mysqli_query($conn,"update users SET coc4=$coc4 where userid=$id");
}
elseif($c ==5){
	$coc5=  $_POST['coc5'];// removes backslashes
	mysqli_query($conn,"update users SET coc5=$coc5 where userid=$id");
}
elseif($c ==6){
	$coc6=  $_POST['coc6'];// removes backslashes
	mysqli_query($conn,"update users SET coc6=$coc6 where userid=$id");
}

		echo '<script type="text/javascript">
			alert("Transaction Completed.")
		</script>';

		header('Refresh: 1; url=students.php');

?>
