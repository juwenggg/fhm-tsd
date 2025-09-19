<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
	$sonum =  stripslashes($_POST['sonum']);
	$sonum = mysqli_real_escape_string($con, $sonum);
	$sql = "SELECT 
                i.*,
                ds.`qty` AS delivery_qty,
                ds.`delivery_date` AS target_date,
                ds.`id`,
                ds.`status` ,
                ds.`remarks`
            FROM
                delivery_schedule ds 
                LEFT JOIN item i 
                ON ds.`item_id` = i.`item_id` 
            WHERE i.`so_number` =  '$sonum'";


		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){ ?>
				<tr>
					<td><?php echo $row['so_number']  ?></td>
					<td><?php echo $row['item_number']  ?></td>
                    <td><?php echo strtoupper($row['prod_line']);  ?></td>
                    <td><?php echo $row['panel_desc']  ?></td>
					<td><?php echo $row['section']  ?></td>
					<td><?php echo $row['qty']  ?></td>
					<td><?php echo $row['delivery_qty'];  ?></td>
                    <td><?php echo $row['target_date'];  ?></td>
                    <td><?php echo $row['remarks'];  ?></td>
                    <td>
                        <button class="btn btn-danger" onclick="deleteSched('<?php echo $row['id']; ?>')"><i class="icon icon-trash"></i></button>
                      
                    </td>

				</tr>

<?php	
			}
        }   
	}

	
?>