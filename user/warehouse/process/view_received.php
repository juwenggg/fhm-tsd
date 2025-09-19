<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		if(isset($_POST['item_id'])){
			$item_id = $_POST['item_id'];
			$sql = "
					
					SELECT
						i.item_number,m.*
					FROM
						merchandising m
					LEFT JOIN
						item i 
					ON
						m.`item_id` = i.`item_id`
					WHERE 
						m.item_id = '$item_id' and i.status ='pending'
					";
			$query = mysqli_query($con,$sql);
			$count = mysqli_num_rows($query);
			if($count!=0){	
				while($row = mysqli_fetch_assoc($query)){
?>
					<tr>
						
						  <td><?php echo $row['item_number'] ?></td>
						  <td><?php echo $row['date_received'] ?></td>
						  <td style="background-color:#2ecc71"><?php echo $row['qty'] ?></td>
						  <td>
								<?php if($row['is_dr']=='no'){ ?>
								<button class="btn btn-mini btn-danger" id="btn_delete<?php echo $row['m_id']; ?>" onclick="delete_transaction('<?php echo $row['m_id']; ?>','<?php echo $row['item_id']; ?>')"><span class="icon icon-trash"></span></button>
								<?php } ?>
						</td>
					</tr>			
<?php					
				}
			}
		}
	}
				
?>