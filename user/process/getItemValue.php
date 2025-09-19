<?php
	session_start();
	include("../../connection/connection.php");
			$so = $_POST['so'];
			$item_num = $_POST['item_num'];
			$sql1 = "SELECT qty from item  WHERE item_number = '$item_num' and so_number = '$so' ";
			$result1 = mysqli_query($con,$sql1);
			$data = mysqli_fetch_row($result1);
	 		echo $data[0];
	?>