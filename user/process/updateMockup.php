<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
			$so = $_POST['so'];
			$item_num = $_POST['item_num'];
			$total = $_POST['total'];
			$items = $_POST['items'];
			$qty = $_POST['qty'];
			$date = date('y-m-d');
			$sql = "UPDATE delivery SET ismockup_approve = 'yes' WHERE so_number = '$so' and item_number='$items'";
			$sql1 = "UPDATE item SET qty = '$total' WHERE item_number = '$item_num' and so_number = '$so'";
			$sql2 = "INSERT INTO approved_mockup (so_number, item_number, qty, date) VALUES ('$so', '$items', '$qty', '$date')";
			mysqli_query($con,$sql2);
			mysqli_query($con,$sql1);
			if(mysqli_query($con,$sql)){
				echo '1';
			}
	}
	?>