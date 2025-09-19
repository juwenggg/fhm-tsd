<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
	 $sonum =  stripslashes($_POST['sonum']);
		 $sonum = mysqli_real_escape_string($con, $sonum);
		 $sql = "SELECT * FROM so_number WHERE so_number = '$sonum'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 while($row = mysqli_fetch_assoc($result)){
			$project =  $row['prject_name'];
			$cust_name =  $row['cust_name'];
			
			$data = array('project' => $project,'customer'=> $cust_name);
			echo json_encode($data);
			}
		 }
	}
	?>