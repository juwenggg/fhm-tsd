<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		$so_number = $_GET['so_number'];
		$item_number = $_GET['item_number'];

		$sql = "Select ctrl_num from control_number WHERE item_number = '$item_number' and so_number = '$so_number'";
		$result = mysqli_query($con,$sql);
		$count = mysqli_num_rows($result);
		if($count>0){
			while($row = mysqli_fetch_assoc($result)){
				$control_number = $row['ctrl_num'];
		?>
		<?php
			$sql_order = "SELECT r.*, p.`part_filename`,p.qty,p.barcode_key FROM receiving r LEFT JOIN parts p ON r.`barcode` = p.`barcode` WHERE r.`control_number`='$control_number' AND r.`so_number` = '$so_number'  GROUP BY p.`part_filename` ";
			$result_order = mysqli_query($con,$sql_order);
			while($row_order = mysqli_fetch_assoc($result_order)){
				$key = $row_order['barcode_key'];
		?>
			<tr>
				<td><?php echo $row_order['part_filename'] ?></td>
				<td><?php echo getBarcodeQty($con,$key,$control_number,$so_number) ?></td>
				<td><?php echo $total = getReceivedBarcode($con,$key,$control_number,$so_number)*$row_order['qty'];?></td>
			</tr>		
		<?php		
			}
			?>
			   
		<?php
			}
		}
	}	

	function getBarcodeQty($con,$key,$ctrl,$so){
		$sql1 = "SELECT sum(qty) from parts WHERE barcode_key = '$key' and control_number = '$ctrl' and so_number = '$so'";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
		
	}
	function getReceivedBarcode($con,$key,$control_number,$so_number){
		$sql1 = "Select count(p.barcode) from parts p LEFT JOIN receiving r ON p.barcode = r.barcode WHERE p.barcode_key = '$key' and p.control_number = '$control_number' and p.so_number = '$so_number' and r.receive_date!='' ";
		$res = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($res);
		return $data[0];
	}
	?>