 <?php
 session_start();
 include("../../../connection/connection.php");
 date_default_timezone_set("Asia/Manila");
 if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		$i=0;
		while(isset($_POST['dr_item'][$i])){
			$items = $_POST['dr_item'][$i];	
			$data = getSoItem($con,$items);
			$ctrl_num = $data['ctrl_num'];
			
			
			$sql = "DELETE FROM delivery_receipt WHERE delivery_id = '$items'";
			$qry = mysqli_query($con,$sql);
				if($qry){
					$sql_update = "UPDATE fpft set is_dr = 'no' WHERE ctrl_num = '$ctrl_num' ";
					$qry_update = mysqli_query($con,$sql_update);
					if($qry_update){
						echo 1;
					}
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