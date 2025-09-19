<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
	 $sonum =  stripslashes($_POST['sonum']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT ai.*,i.* from approved_item ai
			 LEFT JOIN item i ON ai.item_number = i.item_number and ai.so_number = i.so_number
			 WHERE ai.so_number = '$sonum' and i.cust_approve = 'yes' and ai.isSet = 'no'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){
				//$data = getItemDetails($con,$sonum,$row['item_number']);
				echo  '<tr class="even gradeA">'
?>
							<td>
								<input type="checkbox" name="check" id="check" value="<?php echo $row['item_number'] ?>">
                            </td>
                            <td><?php echo $row['item_number'] ?></td>
                            <td><?php echo $row['qty'] ?></td>
                            <td><?php echo $row['section']; ?></td>
                            <td><?php echo $row['lcf'] ?></td>
                            <td><?php echo $row['ium'] ?></td>
                            <td><?php echo $row['panel_desc'] ?></td>
                            <td><?php echo $row['prod_line'] ?></td>
							<td><?php echo $row['eic'] ?></td>							


<?php				
				echo 	'</tr>';
			
			
		 	}
		 }
	}

	function getItemDetails($con,$so,$item){
		$sql = "Select section,lcf,ium,panel_desc,prod_line,qty from item WHERE item_number = '$item' and so_number = '$so'";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		$row['section'] = $data[0];
		$row['lcf'] = $data[1];
		$row['ium'] = $data[2];
		$row['panel_desc'] = $data[3];
		$row['prod_line'] = $data[4];
		$row['qty'] = $data[5];
		return $row;
	}
	function checkDp($con,$so,$item){
		$sql = "Select is_dp_received from approved_item WHERE so_number = '$so' and item_number = '$item'";
		$query = mysqli_query($con,$sql);
		$data = mysqli_fetch_row($query);
		return $data[0];
	}
	
?>
