 <?php
 session_start();
 include("../../../connection/connection.php");
 date_default_timezone_set("Asia/Manila");
 if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		$i=0;
		while(isset($_POST['dr_item'][$i])){
			$items = $_POST['dr_item'][$i];	
			$mdl_newdrnum =  $_POST['mdl_newdrnum'];
			$mdl_newdrdate =  $_POST['mdl_newdrdate'];
			$today = date('y-m-d H:i:s');
			
			$sql_update = "UPDATE delivery_receipt set dr_number = '$mdl_newdrnum',dr_date = '$mdl_newdrdate',date_input = '$today' WHERE delivery_id = '$items' ";
			$qry_update = mysqli_query($con,$sql_update);
			if($qry_update){
				echo 1;
			}
			$i++;
		}
 }
 function getSoItem($con,$dr_id){
	 $sql = "SELECT ctrl_num from delivery_receipt where delivery_id = '$dr_id'";
	 $query = mysqli_query($con,$sql);
	 $rs = mysqli_fetch_row($query);
	 $data['ctrl_num'] = $rs[0];	
	 return $data;
 }