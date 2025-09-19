<?php
 session_start();
include("../../../connection/connection.php");
if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
	if(isset($_POST['sonum'])){
						$sonum = $_POST['sonum'];
                  		$sql = "
							SELECT 
								i.*
							FROM
								item i
							WHERE i.`so_number` = '$sonum'
								AND i.`is_dp_received` = 'no' AND i.item_type = 'm'
							order by i.item_number * 1 ASC
						";
						$result_select = mysqli_query($con,$sql);
						while($row = mysqli_fetch_assoc($result_select)){
						?>
							<tr>
								<td><input type="checkbox" id="itemid" name="itemid" value='<?php echo $row['item_id']; ?>' ></td>
								<td><?php echo $row['so_number']; ?></td>
								<td><?php echo $row['item_number']; ?></td>
								<td><?php echo $row['qty']; ?></td>
								<td><?php echo number_format($row['unit_price'],2); ?></td>
								<td><?php echo number_format($row['qty']*$row['unit_price'],2) ?></td>
								<td><?php echo $row['lcf']; ?></td>
								<td><?php echo $row['panel_desc']; ?></td>
							</tr>
<?php
				   		}
	}
}
?>


