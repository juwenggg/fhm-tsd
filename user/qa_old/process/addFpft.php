<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="qa"){
		if(isset($_POST['item_number'])&&isset($_POST['so_number'])){
			$items = $_POST['item_number'];
			$so = $_POST['so_number'];
			$qty_fpft = $_POST['qty_fpft'];
			$ctrl_number = $_POST['ctrl_number'];
			$person = $_POST['pic'];
			$remaining = $_POST['remaining'];
			$date = date('y-m-d');
			$mfgdate = $_POST['mfgdate'];
			if(getfpftQty($con,$so,$items,$qty_fpft)!=1){
				$sql = "INSERT INTO fpft (fpft_actual, fpft_remaining, ctrl_num, pic, item_number, so_number, date, date_received) 
				VALUES ('$qty_fpft', '$remaining', '$ctrl_number', '$person', '$items', '$so', '$date','$mfgdate')";
				if(mysqli_query($con,$sql)){
					echo '1';
				}
			}
		}
	}
	
	function getfpftQty($con,$so,$item_number,$fpft_qty){
		$total = 0;
		$sql = "
				SELECT 
				  i.`qty`,
				  IFNULL(f.f_qty, 0) AS f_qty 
				FROM
				  item i 
				  LEFT JOIN 
					(SELECT 
					  f.item_number,
					  f.so_number,
					  IFNULL(SUM(f.fpft_actual), 0) AS f_qty 
					FROM
					  fpft f 
					GROUP BY f.`item_number`,
					  f.`so_number`) f 
					ON i.`item_number` = f.item_number 
					AND i.`so_number` = f.so_number 
				WHERE i.item_number = '$item_number' 
				  AND i.so_number = '$so' 
			";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		$total = $data[1]+$fpft_qty;
		
		if($total>$data[0]){
			return 1;
		}else{
			return 0;
		}
		
			
		
	}
	