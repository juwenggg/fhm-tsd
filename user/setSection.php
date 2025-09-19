
<?php
	session_start();
	include("../connection/connection.php");

	 if($_POST['so_number']==0){
		echo '0';        
	 }else{
		 $so_number =  stripslashes($_POST['so_number']);
		 $sql = "SELECT * from item WHERE so_number = '$so_number' and section is null  and status = 'pending'";
		 
		 $result = mysqli_query($con,$sql);
		 $count = mysqli_num_rows($result);
		 if($count!=0){
			while($row = mysqli_fetch_assoc($result)){
	?>
				<tr>
					<td>
						<input type="checkbox" name="check" id="check" value="<?php echo $row['item_id'] ?>">
					</td>
					<td><?php echo $row['so_number']  ?></td>
                    <td><?php echo $row['item_number']  ?></td>
                    <td><?php echo $row['qty']  ?></td>
                    <td><?php echo $row['section']  ?></td>
                    <td><?php echo $row['lcf']  ?></td>
                    <td><?php echo $row['ium']  ?></td>
                    <td><?php echo $row['panel_desc']  ?></td>
                    <td><?php echo $row['prod_line']  ?></td>
                    <td><?php echo strtoupper($row['eic']);  ?></td>
                    
   			</tr>
	<?php		 
			}
		 }else{
			 echo '0';
		 }
	}
?>
