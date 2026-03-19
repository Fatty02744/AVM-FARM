<?php
 include('connect.php');
require_once 'telerivet/telerivet.php';

    //Include database connection details

 $cp=$_GET['cp'];
 
    if( $cp == '')
    {
      //  echo 'Please fill up the necessary fields-0';
      echo '<script type="text/javascript">
      alert("Please Enter CP Number")
  document.location.href="http://localhost/avm/admin/index.php";
  </script>';
    }
    else
    {
   
    
        
            $mobile = $cp;
            $messages = 'Your Request has been approved.';
            send_sms($mobile,$messages);
     
}
function send_sms($mobile,$msg){

  $YOUR_API_KEY = "klfvQ_XeuxFW6cdQZbGeuMqltu80R8bqoleh";
  $project_id = "PJ287b3ee362c6a30e";


	
  $tr = new Telerivet_API($YOUR_API_KEY);
  $project = $tr->initProjectById($project_id);

  //$mobile = $_GET['mobile'];
  if($mobile == ''){
    $mobile = "+639054248011";
  }
  //$mobile = "+639485628212";

  //$msg = $_GET['msg'];
  error_log("Message: ".$msg." Sent to:".$mobile);

  if($msg == ''){
      //$msg = "hellows";
      //dont send.
  }
  else {


      $sent_msg = $project->sendMessage(array(
          'content' => $msg,
          'to_number' => $mobile
      ));
  }
//  echo 'You have succesfully book wait for the confirmation-1';
  //echo 'msg sent to'.$mobile;

  echo '<script type="text/javascript">
      alert("Transaction successesfuly.")
  document.location.href="http://localhost/avm/admin/borrower.php";
  </script>';
  
}
?>
