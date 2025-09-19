<?php
	session_start();
	include("../../connection/connection.php");

	 if($_POST['ref_number']==0){
		echo '0';        
	 }else{
		 $ref_number =  stripslashes($_POST['ref_number']);
		 $ref_number = mysqli_real_escape_string($con, $ref_number);
		 
		 $sql = "SELECT approved_item.*,item.* FROM approved_item LEFT JOIN item ON approved_item.so_number = item.so_number AND approved_item.item_number = item.item_number WHERE approved_item.ref_num = $ref_number";
		 
		 $result = mysqli_query($con,$sql);
		 $count = mysqli_num_rows($result);
		 if($count!=0){
			while($row = mysqli_fetch_assoc($result)){
	?>
				<tr>
					<td><?php echo $row['so_number']  ?></td>
                    <td><?php echo $row['item_number']  ?></td>
                    <td><?php echo $row['qty']  ?></td>
                    <td><?php echo $row['section']  ?></td>
                    <td><?php echo $row['lcf']  ?></td>
                    <td><?php echo $row['ium']  ?></td>
                    <td><?php echo $row['panel_desc']  ?></td>
                    <td><?php echo $row['prod_line']  ?></td>
                    <td><?php echo $row['date']  ?></td>
                    <td><a class="btn btn-success" href="view_approved.php?filename=<?php echo $row['pdf_file']; ?>"><?php echo $row['pdf_file'] ?></a></td>
   			</tr>
	<?php		 
			}
		 }else{
			 echo '0';
		 }
	}
?>
