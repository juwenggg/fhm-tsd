<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
	$sonum =  stripslashes($_POST['sonum']);
	$sonum = mysqli_real_escape_string($con, $sonum);
	$sql = "SELECT 
                i.*,
                IFNULL(ds.total_scheduled, 0) AS total_scheduled 
            FROM
                item i 
                LEFT JOIN 
                (SELECT 
                    ds.*,
                    SUM(ds.`qty`) AS total_scheduled 
                FROM
                    delivery_schedule ds 
                GROUP BY ds.`item_id`) ds 
                ON i.`item_id` = ds.item_id
                
            WHERE i.`status` = 'pending' 
                AND i.`item_type` IS NULL 
                 AND i.`so_number` = '$sonum'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){ ?>
				<tr>
					<td><input type="checkbox" name="check" id="check" value="<?php echo $row['item_id'] ?>"></td>
					<td><?php echo $row['so_number']  ?></td>
					<td><?php echo $row['item_number']  ?></td>
                    <td><?php echo strtoupper($row['prod_line']);  ?></td>
                    <td><?php echo $row['panel_desc']  ?></td>
					<td><?php echo $row['section']  ?></td>
					<td><?php echo $row['qty']  ?></td>
					<td><?php echo $row['total_scheduled'];  ?></td>
                    <td><?php echo $row['delivery_date'];  ?></td>
                
                    <td><?php if($row['total_scheduled']!=$row['qty']){ ?><input type="number" name="itemqty" id="itemqty" placeholder="Qty here.."/><?php } ?></td>
                    <td><?php if($row['total_scheduled']!=$row['qty']){ ?><textarea placeholder="Remarks here.."></textarea><?php } ?></td>
				

				</tr>

<?php	
			}
        }   
	}

	
?>