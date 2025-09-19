<?php
	session_start();
	include("../../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="warehouse"){
		if(isset($_POST['sonum'])){
			$sonum = $_POST['sonum'];
			$date = date('Y-m-d H:i:s');
			$sql = "
				
					SELECT
						i.*,SUM(m.`qty`) AS mfg_received
					FROM
						merchandising m
					LEFT JOIN
						item i 
					ON
						m.`item_id` = i.`item_id`
					WHERE 
						i.`so_number` = '$sonum'
					GROUP BY	
						m.`item_id`
						
					";
			$query = mysqli_query($con,$sql);
			$count = mysqli_num_rows($query);
			if($count!=0){	
				while($row = mysqli_fetch_assoc($query)){
?>
					<tr id="m_list<?php echo $row['item_id'] ?>">
						  <td><?php echo $row['so_number'] ?></td>
						  <td><?php echo $row['item_number'] ?></td>
						  <td><?php echo $row['panel_desc'] ?></td>
						  <td><?php echo $row['prod_line'] ?></td>
						  <td><?php echo $row['unit_price'] ?></td>
						  <td style="background-color:#3498db"><?php echo $row['qty'] ?></td>
						  <td style="background-color:#2ecc71"><?php echo $row['mfg_received'] ?></td>
						  <td><button class="btn btn-mini" onclick="view_r(<?php echo $row['item_id'] ?>)">VIEW</button></td>
				    </tr>			
<?php					
				}
			}
		}
	}
				
?>