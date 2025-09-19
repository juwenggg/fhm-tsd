<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="tsdhead"){

	 $sonum =  stripslashes($_POST['sonum']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT 
			  * 
			FROM
			  item 
			WHERE so_number = '$sonum' 
			  AND is_approve = 'no' 
			  AND STATUS !='cancelled'
			  AND item_type IS NULL;
			";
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


<?php				
				echo 	'</tr>';
			
			
		 	}
		 }
	}

	
?>
