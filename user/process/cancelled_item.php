<?php
	session_start();
	include("../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		if(isset($_POST['items'])&&isset($_POST['remarks'])){
			$date = date('Y-m-d H:i:s');
			$i=0;
			while(isset($_POST['items'][$i])){
				$item_id = $_POST['items'][$i];
				$so_number = getSonumber($con,$item_id);
				$item_id = $_POST['items'][$i];	
				$remarks = $_POST['remarks'];
				$sql = "UPDATE item SET status = 'cancelled' WHERE item_id = '$item_id'";
				if(mysqli_query($con,$sql)){
					$sql_insertcancelled = "INSERT INTO cancelled_item(item_id,remarks,date_cancelled) VALUES('$item_id','$remarks','$date')";
					$cancelled_query = mysqli_query($con,$sql_insertcancelled);
					if($cancelled_query){
						$sql_updatestat = "
							SELECT 
							  sum(if(i.`status`='cancelled',1,0)) as total_cancelled,
							  count(i.`item_id`) as total_item
							FROM
							  item i 
							where i.`so_number` = '$so_number' 
						";
						$query_stat = mysqli_query($con,$sql_updatestat);
						$data_stats = mysqli_fetch_row($query_stat);
						if($data_stats[1]==$data_stats[0]){
							$sql_socancel = "UPDATE so_number set status = 'cancelled' WHERE so_number = '$so_number'";
							$query_cancel = mysqli_query($con,$sql_socancel);
						}
						echo 1;
					}
				}
				
				$i++;
			}
		}
	}
	
	function getSonumber($con,$item_id){
		$sql = "
			SELECT 
				so_number
			FROM
				item 
			where item_id = '$item_id' 
		";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_array($query);
		
		return $data[0];
	}
				
?>