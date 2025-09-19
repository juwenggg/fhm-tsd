<?php 
session_start();
if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
	header("Content-type: text/csv");
	header("Content-disposition: attachment; filename = template.csv");
	readfile("../csv_format/docu.csv");
}
else{
	echo 1;
}
?>
