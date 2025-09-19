<?php
	session_start();
	include("../../../connection/connection.php");


	 $sonum =  stripslashes($_POST['sonum']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT 
			  * 
			FROM
			  item 
			WHERE so_number = '$sonum' 
			  AND is_approve = 'yes' 
			  AND cust_approve = 'no' 
			  AND STATUS != 'cancelled'";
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
				

			
		 	}
		}

	
?>

