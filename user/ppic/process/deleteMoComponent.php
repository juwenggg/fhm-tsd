<?php
	session_start();
	include("../../../connection/connection.php");
		$id_value = $_POST['id_value'];
		$sql = "select pdf_file from mo_file WHERE mo_fileId = '$id_value'";
		$results = mysqli_query($con,$sql);
		$row = mysqli_fetch_row($results);
		if($row[0]!=''){
			 unlink("../../upload_mo/".$row[0]);
		}
		$sql_checkSo = "DELETE from mo_file WHERE mo_fileId = '$id_value'";
		$result = mysqli_query($con,$sql_checkSo);
		if($result){
			echo 1;
		}

