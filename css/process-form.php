<?php

    $firstname = $_POST["firstname"];
    $email = $_POST["email"];
    $message = $_POST["message"];
    $phone = $_POST["phone"];
    
    $message = "phone: ".$phone." \r\nmessage: ".$message;
      
    // Set your email address where you want to receive emails. 
    $to = 'info@flybyeg.com';
      
    $subject = 'Contact Request From Website';
    
    $headers = "From: ".$firstname." <".$email."> \r\n";
      
    $send_email = mail($to,$subject,$message,$headers);
      
    // echo($send_email) ? 'success' : 'error';
    header("Location: http://flybyeg.com");
?>
