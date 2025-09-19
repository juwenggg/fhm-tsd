<?php
	session_start();
	include("../../../connection/connection.php");
			$sql = "Select ctrl_num from control_number WHERE new_ctrl='no' and is_assign=0 GROUP BY ctrl_num ";
			$result1 = mysqli_query($con,$sql);
		 	$total = 0;
			 while($row = mysqli_fetch_assoc($result1)){
				  $total+=count($row['ctrl_num']);
			 }
		
		 echo $total;
		 
?>
        