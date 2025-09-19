<?php
	session_start();
	include("../../connection/connection.php");
		 $id_value =  stripslashes($_POST['id_value']);
		 $files =  stripslashes($_POST['files']);
		 $so_number = $_POST['so_number'];
		 $item_number = $_POST['item_number'];
		 $sql_deleteItem = "DELETE FROM boc WHERE boc_id = '$id_value'";
		 unlink("../boc_pdf/".$files);
		 $sql = "UPDATE  item set is_bocUpload = 'no' where item_number = '$item_number' and so_number = '$so_number'";
		 mysqli_query($con,$sql);
		 if(mysqli_query($con,$sql_deleteItem)){
			 echo 1;
		 }
		 
		
?>
