<?php
	session_start();
	include("../../connection/connection.php");


	 $sonum =  stripslashes($_POST['sonum']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT * FROM item WHERE so_number = '$sonum'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){
				echo  '<tr class="even gradeA">';
?>
							<td>
								<?php if($row['is_dp_received']=="yes"||$row['item_type']=="m") { ?> 
											<input type="checkbox" name="check" id="check" value="<?php echo $row['item_number'] ?>">
								<?php } ?>
                            </td>
							<td><?php echo $row['item_number'] ?></td>
                            <td><?php echo $row['qty'] ?></td>
                            <td><?php echo $row['section'] ?></td>
                            <td><?php echo $row['lcf'] ?></td>
							<td><?php
									$item_num=$row['item_number'];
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
                            <td><?php echo $row['ium'] ?></td>
                            <td><?php echo $row['panel_desc'] ?></td>
                            <td><?php echo $row['prod_line'] ?></td>
                            <td><?php echo $row['send_date'] ?></td>
							<td></td>
							<td><button class="btn f-icon" onclick="btn_comment('<?=$row['so_number']?>','<?=$row['item_number']?>',this)"><i class="fas fa-comment-dots"></i></button></td>
<?php						
				echo 	'</tr>';
?>	
									
<?php
		 	}
		}
		function checkDp($con,$so,$item){
			$sql = "SELECT is_dp_received from approved_item WHERE so_number = '$so' and item_number = '$item'";
			$query = mysqli_query($con,$sql);
			$data = mysqli_fetch_row($query);
			
			return $data[0];
		}
?>

