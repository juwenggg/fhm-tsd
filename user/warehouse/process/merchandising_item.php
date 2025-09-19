<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		if(isset($_POST['sonum'])){
			$sonum = $_POST['sonum'];
			$date = date('Y-m-d H:i:s');
			$sql = "
					Select 
						i.*,(select ifnull(SUM(m.qty),0) FROM merchandising m where m.item_id = i.`item_id`) as mfg_received	
					from 
						item i 
					LEFT JOIN 
						so_number s 
					ON 
						i.so_number = s.so_number 

					WHERE 
						i.`item_type` = 'm' and i.`status` = 'pending' and s.`status` = 'pending' and i.`so_number` = '$sonum'
					";
			$query = mysqli_query($con,$sql);
			$count = mysqli_num_rows($query);
			if($count!=0){	
				while($row = mysqli_fetch_assoc($query)){
?>
					<tr>
						  <td>
							<?php if($row['qty']!=$row['mfg_received']){ ?>
							<input type="radio" name="radio_items" id="radio_items" value="<?php echo $row['item_id']; ?>" />
							<?php } ?>
						  </td>
						  <td><?php echo $row['so_number'] ?></td>
						  <td><?php echo $row['item_number'] ?></td>
						  <td><?php echo $row['panel_desc'] ?></td>
						  <td><?php echo $row['prod_line'] ?></td>
						  <td><?php echo $row['unit_price'] ?></td>
						  <td style="background-color:#3498db"><?php echo $row['qty'] ?></td>
						  <td style="background-color:#2ecc71"><?php echo $row['mfg_received'] ?></td>
				    </tr>			
<?php					
				}
			}
		}
	}
				
?>