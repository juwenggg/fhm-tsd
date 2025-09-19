<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
	$i = 0;
	while (isset($_POST['myCheckboxes'][$i])) {
		$item_id = $_POST['myCheckboxes'][$i];
		$engr_id = $_POST['select_engr'];

		/*$sql = "UPDATE item SET eic = '$select_engr'  WHERE item_id = '$item_id'";
			if(mysqli_query($con,$sql)){
				echo 1;
			}*/

		$stmt = $con->prepare("SELECT engineer, customer_category, user_id FROM engineers WHERE engr_id = ?");
		$stmt->bind_param("s", $select_engr); // "s" indicates the parameter is a string
		$stmt->execute();
		$result = $stmt->get_result();

		if ($row = $result->fetch_assoc()) {
			$engineer = $row['engineer'];
			$user_id = $row['user_id'];


			/*$stmt1 = $con->prepare("UPDATE item SET eic = ?, engineer_id = ? WHERE item_id = ?");
			$stmt1->bind_param("ssi", $engineer, $user_id, $item_id); // adjust types if needed
			$stmt1->execute();*/
		}
		echo $engr_id;

		$i++;
	}
}
