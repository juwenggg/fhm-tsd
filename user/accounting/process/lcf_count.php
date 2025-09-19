<?php
session_start();
include("../../../connection/connection.php");
if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
	if(isset($_POST['sonum'])){
		$sonum = $_POST['sonum'];
        $sql = "
				SELECT
					SUM(IF(i.`lcf` = 65,1,0 )) AS lcf_65,
					SUM(IF(i.`lcf` = 72,1,0 )) AS lcf_72,
					SUM(IF(i.`lcf` = 70,1,0 )) AS lcf_70,
					SUM(IF(i.`lcf` = 78,1,0 )) AS lcf_78
				FROM
				item i
				WHERE 
				i.`so_number` = '$sonum'
		 ";
		$result = mysqli_query($con,$sql);
		$row = mysqli_fetch_row($result);
		$data = array('lcf_65' => $row[0],'lcf_72'=> $row[1],'lcf_70'=> $row[2],'lcf_78'=> $row[3]);
		echo json_encode($data);
	}
}
?>


