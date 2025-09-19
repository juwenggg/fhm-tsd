<?php 

session_start();
date_default_timezone_set('Asia/Manila');
if(isset($_SESSION['id'])){
    include_once 'config.php';
    $so_number=$_POST['outgoing_id'];
    $item_number=$_POST['incoming_id'];
    $department=$_POST['dpmnt'];
    $message=mysqli_real_escape_string($conn,$_POST['message']);
    $id=$_SESSION['id'];
    $date=date('Y-m-d H:i:s');
    if(!empty($message) && !empty($department)){
        $sql=mysqli_query($conn,"Insert into messages(so_number,item_number,department,outgoing_msg_id,msg,datetime) values('$so_number','$item_number','$department','$id','$message','$date')") or die();

        $sql1="SELECT msg_id FROM messages ORDER BY msg_id DESC LIMIT 1";
        $result_set2 = mysqli_query($conn,$sql1);
        while($row = mysqli_fetch_assoc($result_set2)){
            $last_id=$row['msg_id'];
        }
        
        $sql2="Select user_id, fullname from user where user_id != '$id'";
        $result_set = mysqli_query($conn,$sql2);
            while($row = mysqli_fetch_assoc($result_set)){
                $user_id=$row['user_id'];
                $sql3=mysqli_query($conn,"Insert into message_status (user_id,msg_id,so_number,item_number) values ('$user_id','$last_id','$so_number','$item_number')");
            }
        
    
    }else{
        echo "Please enter your message and select a department";
    }
}else{
    header('location:../login.php');
}

?>