<?php 

session_start();
date_default_timezone_set('Asia/Manila');
if(isset($_SESSION['id'])){
    include_once 'config.php';
    $outgoing_id=$_POST['outgoing_id'];
    $incoming_id=$_POST['incoming_id'];
    $department=$_POST['dpmnt'];
    $id=$_SESSION['id'];
    $output="";

    $sql= "Select * from messages left join user on user.user_id=messages.outgoing_msg_id where messages.department = '$department' AND so_number = '$outgoing_id' and item_number ='$incoming_id' order by msg_id ASC";
    $query=mysqli_query($conn,$sql);
    if(mysqli_num_rows($query)>0){
        while($row=mysqli_fetch_assoc($query)){
            $date=strtotime($row['datetime']);
            if($row['outgoing_msg_id']===$id){
                $output.='<div class="chat outgoing">
                            <div class="details">
                                <p>'.$row['msg'].'</p>
                                <label>'.date('M-d-Y h:i:s',$date).'</label>
                            </div>
                        </div>';
            }else{
                $output.='<div class="chat incoming">
                            <img src="php/images/'.$row['img'].'">
                            <div class="details">
                            <div class="name">'.$row['fullname'].'</div>
                                <p>'.$row['msg'].'</p>
                                <label>'.date('M-d-Y h:i:s',$date).'</label>
                            </div>
                          </div>';
            }
        }
        
        echo $output;
    }else{
        echo '<center>No comment available</center>';
    }
    

}else{
    header('../login.php');
}
?>