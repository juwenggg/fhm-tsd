<?php
	session_start();
	include("../../connection/connection.php");
	$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$item_num = $_POST['myCheckboxes'][$i];	
			$so_number = $_POST['sonum'];
			$myDate = date('y-m-d');
			$user = $_SESSION['id'] ;
			$sql = "INSERT INTO boc (boc_date,boc_user,item_number,so_number) VALUES ('$myDate','$user','$item_num','$so_number')";
				if(mysqli_query($con,$sql)){
					echo '1';
				}
				$sql2 = "UPDATE item SET is_bocUpload = 'yes' WHERE item_number = '$item_num' and so_number = '$so_number'";
				mysqli_query($con,$sql2);
				
			  
			
			$i++;
		}
		
	
		
?>
