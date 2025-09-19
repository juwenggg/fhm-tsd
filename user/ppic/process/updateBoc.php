<?php
	/*session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$so = $_POST['so_number'];
		$item = $_POST['item_number'];
		$date = date('y-m-d');
		$sql_checkSo = "UPDATE boc SET is_accept='yes',date_accepted = '$date' WHERE item_number = '$item' AND so_number = '$so' ";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}
	}*/
	
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$list=$_POST['list'];
		if(count($list)>0){
			foreach($list as $row){
				$so = $row['so_number'];
				$item = $row['item_number'];
				$date = date('y-m-d');
				$sql_checkSo = "UPDATE boc SET is_accept='yes',date_accepted = '$date' WHERE item_number = '$item' AND so_number = '$so' ";
				$result = mysqli_query($con,$sql_checkSo);
			}
			if($result){
				echo 1;
			}
		}else{
			echo 'Error in accepting';
		}
	}
