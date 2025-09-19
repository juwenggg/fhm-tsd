<?php
	session_start();
    date_default_timezone_set("Asia/Manila");
	include("../../../connection/connection.php");
    
    include("../include/functions.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
       $today = date("Y-m-d H:i:s");

            $i=0;
            if(count($_POST['myCheckboxes'])>0){
                while(isset($_POST['myCheckboxes'][$i])){
                    $item_num = $_POST['myCheckboxes'][$i];	
                    $sql2 = "UPDATE item SET status = 'pending' WHERE item_id = '$item_num'";
                    mysqli_query($con,$sql2);
                 

                    $i++;


                }
                echo 1;
            }else{
                echo "please select item!";
            }


          
		   
        
	}
?>