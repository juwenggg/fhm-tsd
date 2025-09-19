<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){
		
		if(isset($_POST['mo_type'])){
			$mo_type = 	$_POST['mo_type'];
			$mo_number = $_POST['mo_number'];
			$sonum_bom = $_POST['sonum_bom'];
			$itemnum_bom = $_POST['itemnum_bom'];
			$date = date('y-m-d');
			$user = $_SESSION['id'];
			if($mo_type=="boc"){
				if(checkifHasMo($con,$sonum_bom,$itemnum_bom)==0){
					insertMo($con,$mo_number,$sonum_bom,$itemnum_bom,$date,$user);
				}
				$sql = "UPDATE boc SET is_moCreated='yes' WHERE item_number = '$itemnum_bom' AND so_number = '$sonum_bom' ";
				$result = mysqli_query($con,$sql);
			}else{
				if(checkifHasMo($con,$sonum_bom,$itemnum_bom)==0){
					insertMo($con,$mo_number,$sonum_bom,$itemnum_bom,$date,$user);
				}
				$sql = "UPDATE boM SET is_moCreated='yes' WHERE item_number = '$itemnum_bom' AND so_number = '$sonum_bom' ";
				$result = mysqli_query($con,$sql);
			}
			
			
		}
		
	}
	function insertMo($con,$mo_number,$so,$item,$date,$user){
		$sql = "INSERT INTO mo_number (mo_number, so_number, item_number, date_created, create_by) VALUES ('$mo_number', '$so', '$item', '$date', '$user');";
		$result = mysqli_query($con,$sql);
	}
	function checkifHasMo($con,$so,$item){
		$sql = "
				SELECT
					m.* 
				FROM
					mo_number m
				WHERE   
				  m.`so_number` = '$so'
				  AND m.`item_number` = '$item'
				";
		$query  = $con->query($sql);
		return $query->num_rows;
		
		
	}
		