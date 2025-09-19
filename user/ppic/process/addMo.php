<?php
	/*session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$so = $_POST['so_number'];
		$item = $_POST['item_number'];
		$mo_number = $_POST['mo_number'];
		$type = $_POST['type'];
		$date = date('y-m-d');
		$user = $_SESSION['id'];
		if($type=="boc"){
			 insertMo($con,$mo_number,$so,$item,$date,$user);
			 $sql = "UPDATE boc SET is_moCreated='yes' WHERE item_number = '$item' AND so_number = '$so' ";
			 $result = mysqli_query($con,$sql);
		}else{
			insertMo($con,$mo_number,$so,$item,$date,$user);
			 $sql = "UPDATE bom SET is_moCreated='yes' WHERE item_number = '$item' AND so_number = '$so' ";
			 $result = mysqli_query($con,$sql);
		}
	}
		//echo $so." ".$item." ".$mo_number." ".$type." ".$user." ".$so; 
		
		function insertMo($con,$mo_number,$so,$item,$date,$user){
			$sql = "INSERT INTO mo_number (mo_number, so_number, item_number, date_created, create_by) VALUES ('$mo_number', '$so', '$item', '$date', '$user');";
			$result = mysqli_query($con,$sql);
		}
		/*$sql_checkSo = "UPDATE boc SET is_moCreated='yes' WHERE item_number = '$item' AND so_number = '$so' ";
		$result = mysqli_query($con,$sql_checkSo);
		$sql = "INSERT INTO mo_number (mo_number, so_number, item_number, date_created, create_by,mo_file) VALUES ('$mo_number', '$so', '$item', '$date', '$user');";
		$result = mysqli_query($con,$sql);
		if($result){
			echo '1';
		}*/
	
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		$list=$_POST['item'];
		foreach($list as $row){
			$so = $row['so_number'];
			$item = $row['item_number'];
			$mo_number = $row['mo_number'];
			$type = $row['type'];
			$date = date('y-m-d');
			$user = $_SESSION['id'];
			if($type=="boc"){
				insertMo($con,$mo_number,$so,$item,$date,$user);
				$sql = "UPDATE boc SET is_moCreated='yes' WHERE item_number = '$item' AND so_number = '$so' ";
				$result = mysqli_query($con,$sql);
			}else{
				insertMo($con,$mo_number,$so,$item,$date,$user);
				$sql = "UPDATE bom SET is_moCreated='yes' WHERE item_number = '$item' AND so_number = '$so' ";
				$result = mysqli_query($con,$sql);
			}
		}
	}
		//echo $so." ".$item." ".$mo_number." ".$type." ".$user." ".$so; 
		
		function insertMo($con,$mo_number,$so,$item,$date,$user){
			$sql = "INSERT INTO mo_number (mo_number, so_number, item_number, date_created, create_by) VALUES ('$mo_number', '$so', '$item', '$date', '$user');";
			$result = mysqli_query($con,$sql);
		}