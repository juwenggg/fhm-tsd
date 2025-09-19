<?php
	session_start();
	include("../connection/connection.php");
	$sonum =  stripslashes($_POST['so_number']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT ai.*,i.* from approved_item ai
			 LEFT JOIN item i ON ai.item_number = i.item_number and ai.so_number = i.so_number
			 WHERE ai.so_number = '$sonum' and i.cust_approve = 'yes' and ai.isSet = 'no' ";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){
				echo  '<tr class="even gradeA">';
?>
							<td>
								<input type="checkbox" name="check" id="check" value="<?php echo $row['item_number'] ?>">
							</td>
							<td><?php echo $row['item_number'] ?></td>
                            <td><?php echo $row['qty'] ?></td>
                            <td><?php echo $row['section'] ?></td>
                            <td><?php echo $row['lcf'] ?></td>
                            <td><?php echo $row['ium'] ?></td>
                            <td><?php echo $row['panel_desc'] ?></td>
                            <td><?php echo $row['prod_line'] ?></td>
 <?php						
				echo 	'</tr>';

		 	}
		}


