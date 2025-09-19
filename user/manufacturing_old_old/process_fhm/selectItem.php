<?php
	session_start();
	include("../../../connection/connection.php");
	 $so_r =  stripslashes($_POST['so_return']);
	 $so_r = mysqli_real_escape_string($con, $so_r);
		$sql = "SELECT *
				FROM item
				WHERE so_number = '$so_r'
				AND item_type = 'm'
				AND is_fpft_created = 'no'
				ORDER BY item_number ASC ";
		$result = mysqli_query($con,$sql);
		$data = array();
		if(mysqli_num_rows($result)>0){
		    while($row = mysqli_fetch_assoc($result)){
		        $data[] = array('item_select' => $row['item_number']);
		    }
		}
		echo json_encode($data);
	?>