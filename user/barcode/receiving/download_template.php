<?php 
session_start();
if(isset($_SESSION['username'])&&$_SESSION['department']=="receiving"){
	header("Content-type: text/csv");
	header("Content-disposition: attachment; filename = template.csv");
	readfile("../templates/docu.csv");
}

?>
