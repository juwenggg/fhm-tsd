<?php
	session_start();
	include("../../connection/connection.php");


	 $sonum =  stripslashes($_POST['sonum']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT * from disapprove_items WHERE so_number = '$sonum'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){
				$so_number = $row['so_number'];
				$item_number = $row['item_number'];
				 $sql1 = "SELECT * from item WHERE so_number = '$so_number' and item_number = '$item_number'";
				 $result1 = mysqli_query($con,$sql1);
				 while($row1 = mysqli_fetch_assoc($result1)){
					echo  '<tr class="even gradeA">';
?>
							<td><?php echo $row1['item_number']?></td>
                            <td><?php echo $row1['qty']?></td>
                            <td><?php echo $row1['section']?></td>
                            <td><?php echo $row1['lcf']?></td>
                            <td><?php echo $row1['ium']?></td>
                            <td><?php echo $row1['panel_desc']?></td>
                            <td><?php echo $row1['prod_line']?></td>
                            <td><?php echo $row['date_disapprove']?></td>
                            <td><?php echo $row['remarks']?></td>
<?php				
					echo 	'</tr>';
				 }
			
		 	}
		 }

	
?>

