 <?php
 session_start();
 include("../../../connection/connection.php");
 if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
	$i=0;
		while(isset($_POST['myCheckboxes'][$i])){
			$myCheckboxes = $_POST['myCheckboxes'][$i];	
			$date = date('y-m-d');
			$person = $_SESSION['username'];
			$sql = "UPDATE delivery_receipt SET is_approved = 'yes', date_approved = '$date' , approved_by = '$person' WHERE delivery_id = '$myCheckboxes' ";
			if(mysqli_query($con,$sql)){
			}
			
			$i++;
		}
 }