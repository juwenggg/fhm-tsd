<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
		 $barcode =  stripslashes($_POST['barcode']);
		 
		 $sql = "SELECT barcode from parts WHERE barcode = '$barcode'";
		 $result1 = mysqli_query($con,$sql);
		 $count = mysqli_num_rows($result1);
	 	 echo $count;
	}
?>
        