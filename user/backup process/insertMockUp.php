<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		 $sonum =  stripslashes($_POST['sonum']);
		 $item_num = stripslashes($_POST['item_num']);
		 $lcf = stripslashes($_POST['lcf']);
		 //$ium = stripslashes($_POST['ium']);
		 $desc = stripslashes($_POST['desc']);
		 //$prod_line = stripslashes($_POST['prod_line']);
		 $item_qty = stripslashes($_POST['item_qty']);
		 $unit_price = stripslashes($_POST['unit_price']);
		 
		 $sonum = mysqli_real_escape_string($con, $sonum);
		 $item_num = mysqli_real_escape_string($con, $item_num);
		 $lcf = mysqli_real_escape_string($con, $lcf);
		 //$ium = mysqli_real_escape_string($con, $ium);
		 $desc = mysqli_real_escape_string($con, $desc);
		 //$prod_line = mysqli_real_escape_string($con, $prod_line);
		 $item_qty = mysqli_real_escape_string($con, $item_qty);
		 $unit_price = mysqli_real_escape_string($con, $unit_price);
		 $item_type = $_POST['item_type'];	
		 switch($item_type){
			 case 'mockup':
				    $isMockup = 'yes';
					$sql_insertitem1 = "INSERT INTO item(item_number, lcf, panel_desc, so_number, qty, unit_price,is_mockup) VALUES ('$item_num".'-m'."', '$lcf', '$desc' , '$sonum', '$item_qty', '$unit_price','$isMockup')";
					if(mysqli_query($con,$sql_insertitem1)){
						echo 1;
					}
				   break;
		     /*case 'fs':
					$sql_fs = "INSERT INTO item(item_number, panel_desc, so_number, qty, unit_price,is_approve,cust_approve,item_type) VALUES('$item_num','$desc' , '$sonum', '$item_qty','$unit_price','yes','yes','fs')";
					mysqli_query($con,$sql_fs);
					
					$sql_approved_fs = "INSERT INTO approved_item(so_number,item_number,isSet) VALUES('$sonum','$item_num','yes')";
					if(mysqli_query($con,$sql_approved_fs)){
						echo 1;
					};
					break;*/
			 case 'merchandising':
					$sql_merchandising = "INSERT INTO item (item_number, panel_desc, so_number, qty, unit_price,is_approve,cust_approve,item_type) VALUES('$item_num','$desc' , '$sonum', '$item_qty','$unit_price','yes','yes','m')";
					mysqli_query($con,$sql_merchandising);
					
					$sql_approved_merchandising = "INSERT INTO approved_item(so_number,item_number,isSet) VALUES('$sonum','$item_num','yes')";
					if(mysqli_query($con,$sql_approved_merchandising)){
						echo 1;
					}
					
					
				  break;
		 }
		/*$isMockup = 'yes';
		$sql_insertitem1 = "INSERT INTO item(item_number, lcf, panel_desc, so_number, qty, unit_price,is_mockup) VALUES ('$item_num".'-m'."', '$lcf', '$desc' , '$sonum', '$item_qty', '$unit_price','$isMockup')";
		if(mysqli_query($con,$sql_insertitem1)){
			echo 1;
		};*/


		
	}
		
	

?>
