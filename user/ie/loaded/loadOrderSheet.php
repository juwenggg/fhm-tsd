<?php
session_start();
include __DIR__ .'../../../../connection/connection.php';
include("../include/function.php");
if(isset($_SESSION['username'])&&$_SESSION['department']=="ie"){
	if(isset($_GET['control_number'])&&isset($_GET['so_number'])){
		$control_number = $_GET['control_number'];
		$so_number = $_GET['so_number'];
		
		
		$sql = "SELECT r.*, p.`part_filename`,p.qty,p.barcode_key FROM receiving r LEFT JOIN parts p ON r.`barcode` = p.`barcode` WHERE r.`control_number`='$control_number' AND r.`so_number` = '$so_number'  GROUP BY p.`part_filename` ";
		$result = mysqli_query($con,$sql);
		while($row = mysqli_fetch_assoc($result)){
			$key = $row['barcode_key'];
	?>
		<tr>
			<td><?php echo $row['part_filename'] ?></td>
			<td><?php echo getBarcodeQty($con,$row['barcode_key'],$control_number,$so_number) ?></td>
			<td><?php  echo $total = getReceivedBarcode($con,$key,$control_number,$so_number)*$row['qty'];?></td>
		</tr>		
	<?php		
		}
	}
}
	?>