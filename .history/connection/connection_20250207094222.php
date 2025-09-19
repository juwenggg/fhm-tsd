<?php
	try{
	$servername = "localhost";
	$username = "root";
	$pw = "";
	$db = "fhe_mer";
	
	$con = mysqli_connect($servername,$username,$pw,$db);
	if(!$con){
		die("Unable to connect!".mysqli_error);
	}	
	}catch(Exception $e){
		echo $e->getMessage();
	}
	
	
		
?>