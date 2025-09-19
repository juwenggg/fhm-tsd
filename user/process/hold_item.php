<?php
	session_start();
	include("../../connection/connection.php");
    include("../../include/function.php");
    date_default_timezone_set("Asia/Manila");
    
	if(isset($_SESSION['username'])){
        $remarks =  stripslashes($_POST['remarks']);
        $remarks = mysqli_real_escape_string($con, $remarks);
        $user = cleanVariable($con,$_SESSION['id']);
		$today = date("Y-m-d H:i:s");

        if($remarks!=null){
            $i=0;
            if(count($_POST['myCheckboxes'])>0){
                while(isset($_POST['myCheckboxes'][$i])){
                    $item_num = $_POST['myCheckboxes'][$i];	

                    $sql = "INSERT INTO item_hold(item_id, remarks, date_hold, hold_by) VALUES (?, ?, ?,?)";
                    $stmt = $con->prepare($sql);
                    $stmt->bind_param("issi", $item_num, $remarks, $today, $user);
                    $stmt->execute();
                   
                    $sql2 = "UPDATE item SET status = 'hold' WHERE item_id = '$item_num'";
                    mysqli_query($con,$sql2);


                    $i++;


                }
                echo 1;
            }else{
                echo "please select item!";
            }
            
		   
        }else{
            echo "remarks is required!";
        }
	}
?>
