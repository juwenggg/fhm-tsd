<?php
	session_start();
	include("../connection/connection.php");


	 $sonum =  stripslashes($_POST['so_number']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT i.*,b.boc_id,b.boc_file FROM item i  LEFT JOIN boc b ON i.item_number = b.item_number and i.so_number = b.so_number WHERE i.so_number = '$sonum' and i.is_bocUpload = 'yes'";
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
                            <td><?php echo $row['send_date'] ?></td>
							<td><a class="btn btn-mini btn-info" id="boc_file<?php echo $row['boc_id'] ?>" onClick="viewBoc('<?php echo $row['boc_id'] ?>')"><?php echo $row['boc_file'] ?></a></td>
<?php						
				echo 	'</tr>';
?>	
									
<?php
		 	}
		}
		
		
		?>
		<script>
		function viewBoc(boc_id){
				var files = $('#boc_file'+boc_id).html();
				window.open("view_boc.php?filename="+files);
		}
		</script>


