<?php
session_start();
include_once 'config.php';
$email=mysqli_real_escape_string($conn,$_POST['email']);
$password=mysqli_real_escape_string($conn,$_POST['password']);

if(!empty($email) && !empty($password)){
    $sql=mysqli_query($conn,"Select * from users where email='$email' AND password='$password'");
    if(mysqli_num_rows($sql) > 0){
        $sql1=mysqli_query($conn,"Update users set status='Active now' where email='$email' and password='$password'");
        $row=mysqli_fetch_assoc($sql);
        $_SESSION['unique_id'] = $row['unique_id'];
        echo 1;
    }else{
        echo "Email or password did not match";
    }
}else{
    echo "Email and password are required";
}

?>