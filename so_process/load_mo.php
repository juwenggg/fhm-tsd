<?php
  session_start();
  include("../connection/connection.php");
  include("../include/functions.php");
  $mo_number = $_POST['mo_number'];
  date_default_timezone_set("Asia/Manila");
  $today = date("Y-m-d");
?>

<?php
	$sql = "SELECT m.*, p.* FROM mo_po m LEFT JOIN po_number p ON m.`po_number` = p.`po_number` WHERE m.mo_number = '$mo_number'";
	$query = mysqli_query($con,$sql);
	$count = mysqli_num_rows($query);
	if($count!=0){
		while($row = mysqli_fetch_assoc($query)){
?>

<tr>
	<td><?php echo $row['mo_number'] ?></td>	
	<td><?php echo $row['po_number'] ?></td>
    <td><?php echo $row['po_dueDate'] ?></td>
    <td>
    	<?php
			if($row['status']=='ordered'||$row['status']=='pd'){
		?>
		<?php echo getDaysRemaining($today,$row['po_dueDate']) ?> Day/s</td>
        <?php } ?>
    <td>
    	<?php
			if($row['status']=='pd'){
				echo 'PARTIALLY DELIVERED';
			}else if($row['status']=='fd'){
				echo 'FULLY DELIVERED';
			}else{
				echo 'ORDERED';
			}
		?>
    </td>    
    <td><?php echo $row['remarks'] ?></td>
</tr>
<?php
		}
	}
?>
