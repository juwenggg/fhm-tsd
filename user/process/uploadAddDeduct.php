<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
		$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$so = $_POST['sonum'];
			$item_number = $_POST['myCheckboxes'][$i];
			$date = date('y-m-d');
			$status = 'yes';
			$user = $_SESSION['id'] ;
			$sql1 = "select is_accept from boc where item_number = '$item_number' and so_number = '$so'";
			$result = mysqli_query($con,$sql1);
			$row = mysqli_fetch_row($result);
			if($row[0]=='yes'){
				$sql = "INSERT INTO boc (boc_date,boc_user,item_number,so_number,isAdd_Dec) VALUES ('$date','$user','$item_number','$so','$status'); ";
				if(mysqli_query($con,$sql)){
					echo '1';
				}
			}else{
				exit();
				echo '0';
				
			}
			  
			
			
			
			
			
			$i++;	
		}
		
	}
			
	?>
