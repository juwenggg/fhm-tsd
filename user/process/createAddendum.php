<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		
		if(isset($_POST['sonum'])&&isset($_POST['so_addendum'])){
			$sonum = $_POST['sonum'];
			$so_addendum = $_POST['so_addendum'];
			$addendum_remarks = $_POST['addendum_remarks'];
			if($so_addendum==$sonum){
				echo("Invalid Entry");
			}else{
				$sql2 = "
							INSERT INTO so_numaddendum(so_number,prject_name,cust_name,addendum_date,remarks)
							SELECT 
								so_number,prject_name,cust_name,NOW(),'$addendum_remarks'
							FROM 
								so_number
							WHERE
								so_number = '$sonum'			
				";
				if(mysqli_query($con,$sql2)){
					$sql3 = "
						INSERT INTO item_addendum(item_number,section,lcf,ium,panel_desc,prod_line,so_number,qty,unit_price)
						SELECT 
							item_number,section,lcf,ium,panel_desc,prod_line,so_number,qty,unit_price
						FROM 
							ITEM
						WHERE
							so_number = '$sonum'	
					
					";
					if(mysqli_query($con,$sql3)){
						$sql1 = "UPDATE so_number SET so_number = '$so_addendum' WHERE so_number = '$sonum'";
						if(mysqli_query($con,$sql1)){
							echo 1;
						}
					}
				}
				
				
				
		}
		
		}
	}
?>
