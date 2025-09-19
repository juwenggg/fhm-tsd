<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])){

	 $sonum =  stripslashes($_POST['sonum']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT 
			    * 
            FROM
                item 
            WHERE so_number = '$sonum' 
                AND STATUS ='pending'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){ ?>
				<tr>
					<td><input type="checkbox" name="check" id="check" value="<?php echo $row['item_id'] ?>"></td>
					<td><?php echo $row['so_number']  ?></td>
					<td><?php echo $row['item_number']  ?></td>
					<td><?php echo $row['qty']  ?></td>
					<td><?php echo $row['section']  ?></td>
					<td><?php echo $row['lcf']  ?></td>
					<td><?php
												$item_num=$row['item_number'];
												$sonum=$row['so_number'];
												$qry="Select lead_time from item_lead_time where so_number='$sonum' and item_number='$item_num'";
												$res = mysqli_query($con,$qry);
												if(mysqli_num_rows($res)>0){
													while($row1 = mysqli_fetch_assoc($res)){
														if($row1['lead_time']==1){
															echo $row1['lead_time'].' WEEK';
														}else{
															echo $row1['lead_time'].' WEEKS';
														}
													}
												}
												?></td>
					<td><?php echo $row['panel_desc']  ?></td>
					<td><?php echo strtoupper($row['ium']);  ?></td>
					<td><?php echo strtoupper($row['prod_line']);  ?></td>

				</tr>

<?php	
			}
        }   
	}

	
?>