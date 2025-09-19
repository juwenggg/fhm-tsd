<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
	$i = 0;
	while (isset($_POST['myCheckboxes'][$i])) {
		$item_id = $_POST['myCheckboxes'][$i];
		$select_engr = $_POST['select_engr'];


	

		$stmt = $con->prepare("SELECT e.engineer, e.customer_category, e.engineer_id, u.user_id FROM engineers e LEFT JOIN user u ON engineers.engineer = users.fullname WHERE select_engr = ?");
		$stmt->bind_param("s", $select_engr); // "s" indicates the parameter is a string
		$stmt->execute();
		$result = $stmt->get_result();
		
		if ($row = $result->fetch_assoc()) {
			$engineer = $row['engineer'];
			$user_id = $row['user_id'];


			$stmt1 = $con->prepare("UPDATE item SET eic = ?, engineer_id = ? WHERE item_id = ?");
			$stmt1->bind_param("ssi", $engineer, $user_id, $item_id); // adjust types if needed
			$stmt1->execute();
		}

		/*$sql = "UPDATE item SET eic = '$select_engr', engineer_id = '$user_id' WHERE item_id = '$item_id'";
		if (mysqli_query($con, $sql)) {
			echo 1;
		}*/
		echo 1;
		$i++;
	}
	$stmt1->close();
	$stmt->close();
}
