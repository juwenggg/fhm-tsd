<?php
	session_start();
	include("../../connection/connection.php");
		 $sonum =  stripslashes($_POST['sonum']);
		 $sonum = mysqli_real_escape_string($con, $sonum);
		 $sql = "SELECT * FROM item_addendum WHERE so_number = '$sonum'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 while($row = mysqli_fetch_assoc($result)){
?>
		<tr>
			<td><?php echo 	$row['item_number'] ?></td>	
            <td><?php echo 	$row['qty'] ?></td>	
            <td><?php echo 	$row['unit_price'] ?></td>	
            <td><?php echo 	$row['total_price'] ?></td>	
            <td><?php echo 	$row['section'] ?></td>	
            <td><?php echo 	$row['lcf'] ?></td>	
            <td><?php echo 	$row['ium'] ?></td>	
            <td><?php echo 	$row['panel_desc'] ?></td>	
            <td><?php echo 	$row['prod_line'] ?></td>
         </tr>
         
<?php
					
			}
		 }
	?>