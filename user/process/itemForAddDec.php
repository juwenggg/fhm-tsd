<?php
	session_start();
	include("../../connection/connection.php");


	 $sonum =  stripslashes($_POST['sonum']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT i.* FROM item i
	 		left join boc b ON b.item_number = i.item_number and b.so_number = i.so_number 
  	 		 WHERE i.so_number = '$sonum' and i.is_bocUpload = 'yes' and b.is_accept = 'yes' and is_moCreated = 'yes'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){
				echo  '<tr class="even gradeA">';
?>
							<td><input type="checkbox" name="check" id="check" value="<?php echo $row['item_number'] ?>">
                            </td>
							<td><?php echo $row['item_number'] ?></td>
                            <td><?php echo $row['qty'] ?></td>
                            <td><?php echo $row['section'] ?></td>
                            <td><?php echo $row['lcf'] ?></td>
                            <td><?php echo $row['ium'] ?></td>
                            <td><?php echo $row['panel_desc'] ?></td>
                            <td><?php echo $row['prod_line'] ?></td>
                            <td><?php echo $row['send_date'] ?></td>
<?php				
				echo 	'</tr>';
?>	
									
<?php
			
		 	}
		}

	
?>

