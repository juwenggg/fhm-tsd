<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
		$wdp = 0;
		$ctrl_number = stripslashes($_POST['ctrl']);
		$sql = "
			SELECT c.`item_number`,a.`is_dp_received` FROM control_number c
			LEFT JOIN item a
			ON c.`so_number` = a.`so_number` AND c.`item_number` = a.`item_number`
			WHERE c.`ctrl_num` = '$ctrl_number'
		";
		$query = mysqli_query($con,$sql);
		$count = mysqli_num_rows($query);
		while($row = mysqli_fetch_assoc($query)){
			if($row['is_dp_received']=='yes'){
				$wdp+=1;
			}
		}
		echo ($count!=$wdp?1:0);
	}

?>
