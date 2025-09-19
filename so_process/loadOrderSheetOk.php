<?php
session_start();
include("../connection/connection.php");
include("../include/functions.php");

$so_number = $_POST['so_number'];
$item_number = $_POST['item_number'];

$sql = "Select ctrl_num from control_number WHERE item_number = '$item_number' and so_number = '$so_number'";
$result = mysqli_query($con,$sql);
$count = mysqli_num_rows($result);
if($count>0){
	while($row = mysqli_fetch_assoc($result)){
		$control_number = $row['ctrl_num'];
?>
<?php
	$sql_order = "SELECT r.*, p.`part_filename`,p.qty,p.barcode_key FROM receiving_delivered r LEFT JOIN parts_delivered p ON r.`barcode` = p.`barcode` WHERE r.`control_number`='$control_number' AND r.`so_number` = '$so_number'  GROUP BY p.`part_filename` ";
	$result_order = mysqli_query($con,$sql_order);
	while($row_order = mysqli_fetch_assoc($result_order)){
		$key = $row_order['barcode_key'];
?>
	<tr>
    	<td><?php echo $row_order['part_filename'] ?></td>
        <td><?php echo getBarcodeQty($con,$key,$control_number,$so_number) ?></td>
        <td><?php  echo $total = getReceivedBarcode($con,$key,$control_number,$so_number)*$row_order['qty'];?></td>
    </tr>		
<?php		
	}
	?>
       
<?php
	}
} 

?>
