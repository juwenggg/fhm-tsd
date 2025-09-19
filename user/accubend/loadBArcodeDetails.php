<?php
	session_start();
	include("../../connection/connection.php");
	include("include/functions.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"||isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
	$control_number = $_GET['control_number'];
	$so_number = $_GET['so_number'];
	
	
	
	$sql = "SELECT r.*,p.`isMain` FROM receiving r
			LEFT JOIN parts p ON r.`barcode` = p.`barcode`
			WHERE r.control_number = '$control_number'
			AND r.so_number = '$so_number'";
	$result = mysqli_query($con,$sql);
	while($row = mysqli_fetch_assoc($result)){
		$data = getMetalData($con,$row['barcode']);
		$welding = getWeldingData($con,$row['barcode']);
		$painting = getPaintingData($con,$row['barcode']);
		$conveyor = getConveyorData($con,$row['barcode']);
		$details = checkBarcodeDestination($con,$row['barcode']);
		
		$combine_detail = checkDetails($con,$row['barcode']);
?>
		 <tr <?php if($row['isMain']=='yes'){?>style="background-color:#e0ecff"<?php } ?>>
			  <td>
					<?php if($row['isMain']=='yes'){?>
						<a onclick="modalCombine('<?php echo $row['barcode'] ?>')" href="#">
						<b><?php echo $row['barcode'] ?></b>
						</a>
					<?php }else{ ?>
							<b><?php echo $row['barcode'] ?></b>
					<?php } ?>
					
					
			   </td>
			  <td>
				<?php if($details['metal_process']=="yes"){
						echo $data['start'];
				}else{
						echo "<p style='color:red'>N/A</p>";
				}
				?>
			  </td>
			  <td>
				<?php if($details['metal_process']=="yes"){
						echo $data['end'];
					  }else{
						  echo "<p style='color:red'>N/A</p>";
					  }
				?>				  
			  </td>
			  <td>
				<?php if($row['isMain']=='yes'){
						  echo "<p style='color:red'>N/A</p>";
					  }else if($details['welding_process']=="yes"){
						echo $welding['start'];
					  }else{
						  echo "<p style='color:red'>N/A</p>";
					  }
				?>		
			  </td>
			  <td>
			  <?php   if($row['isMain']=='yes'){
						  if($combine_detail['isFound']==$combine_detail['total_qty']){
							  echo $combine_detail['latest'];
						  }
					  }else if($details['welding_process']=="yes"){
						echo $welding['end'];
					  }else{
						  echo "<p style='color:red'>N/A</p>";
					  }
				?>		
			  
			  </td>
			  <td>
				<?php if($details['painting_process']=="yes"){
						echo $painting['start'];
					  }else{
						  echo "<p style='color:red'>N/A</p>";
					  }
				?>		
			  </td>
			  <td>
					<?php if($details['painting_process']=="yes"){
						echo $painting['end'];
					  }else{
						 echo "<p style='color:red'>N/A</p>";
					  }
				?>		
			  
			  </td>
			  <td>
				<?php if($details['conveyor_process']=="yes"){
						echo $conveyor['start'];
					  }else{
						  echo "<p style='color:red'>N/A</p>";
					  }
				?>		
			  </td>
			  <td>
				<?php if($details['conveyor_process']=="yes"){
						echo $conveyor['end'];
					  }else{
						 echo "<p style='color:red'>N/A</p>";
					  }
				?>		
			  </td>
			  <td><?php echo $row['receive_date']; ?></td>
			</tr>

<?php		
	}
	}
	?>