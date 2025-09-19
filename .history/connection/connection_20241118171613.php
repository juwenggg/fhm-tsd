<?php
	try{
	$servername = "localhost";
	$username = "root";
	$pw = "";
	$db = "FHE_mer";
	
	$con = mysqli_connect($servername,$username,$pw,$db);
	if(!$con){
		die("Unable to connect!".mysqli_error);
	}	
	}catch(Exception $e){
		echo $e->getMessage();
	}
	
	
		
?>