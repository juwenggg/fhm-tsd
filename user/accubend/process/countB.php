<?php
	session_start();
	include("../../../connection/connection.php");
	 $sql = "Select is_finished from assign_ctrl WHERE is_finished='no'";
		 $result1 = mysqli_query($con,$sql);
		 	$total = 0;
			 while($row = mysqli_fetch_assoc($result1)){
				  $total+=count($row['is_finished']);
			 }
		
		 echo $total;
		 
?>
        