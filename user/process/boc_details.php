<?php
	session_start();
	include("../../connection/connection.php");


	 $sonum =  stripslashes($_POST['so_number']);
	 $sonum = mysqli_real_escape_string($con, $sonum);
	 $sql = "SELECT * FROM item WHERE so_number = '$sonum' and is_bocUpload = 'yes'";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 	while($row = mysqli_fetch_assoc($result)){
				echo  '<tr class="even gradeA">';
?>
							<td>
								<?php if(checkDp($con,$sonum,$row['item_number'])=="yes") { ?> 
								<input type="checkbox" name="check" id="check" value="<?php echo $row['item_number'] ?>">
								<?php } ?>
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
		function checkDp($con,$so,$item){
			$sql = "SELECT is_dp_received from approved_item WHERE so_number = '$so' and item_number = '$item'";
			$query = mysqli_query($con,$sql);
			$data = mysqli_fetch_row($query);
			
			return $data[0];
		}
		?>
		<script>
		function viewBoc(boc_id){
				var files = $('#boc_file'+boc_id).html();
				window.open("../view_boc.php?filename="+files);
		}
		</script>
?>

