<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="planner"){
		$so_number = $_GET['so_number'];
		$item_number = $_GET['item_number'];
		$sql = "Select ctrl_num from control_number WHERE item_number = '$item_number' and so_number = '$so_number'";
		$result = mysqli_query($con,$sql);
		$count = mysqli_num_rows($result);
		if($count>0){
			while($row = mysqli_fetch_assoc($result)){
				$control_number = $row['ctrl_num'];
		?>			 
		<?php
			$sql_barcode = "SELECT r.*,p.`isMain` FROM receiving r
					LEFT JOIN parts p ON r.`barcode` = p.`barcode`
					WHERE r.control_number = '$control_number'
					AND r.so_number = '$so_number'";
				$result_barcode = mysqli_query($con,$sql_barcode);
				while($row_barcode = mysqli_fetch_assoc($result_barcode)){
					$data = getMetalData1($con,$row_barcode['barcode']);
					$welding = getWeldingData1($con,$row_barcode['barcode']);
					$painting = getPaintingData1($con,$row_barcode['barcode']);
					$conveyor = getConveyorData1($con,$row_barcode['barcode']);
					
					$details = checkBarcodeDestination($con,$row_barcode['barcode']);
					$combine_detail = checkDetails($con,$row_barcode['barcode']);
			?>
					 <tr <?php if($row_barcode['isMain']=='yes'){?>style="background-color:#e0ecff"<?php } ?>>
					  <td><b><?php echo $row_barcode['barcode'] ?></b></td>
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
						<?php if($row_barcode['isMain']=='yes'){
								  echo "<p style='color:red'>N/A</p>";
							  }else if($details['welding_process']=="yes"){
								echo $welding['start'];
							  }else{
								  echo "<p style='color:red'>N/A</p>";
							  }
						?>		
					  </td>
					  <td>
					  <?php   if($row_barcode['isMain']=='yes'){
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
					  <td><?php echo $row_barcode['receive_date']; ?></td>
					</tr>
				<?php		
				}
				?>
				<?php
			}
		} 

		?>
		
			   
<?php
	}	

	function getMetalData1($con,$barcode){
		$sql = "Select start_date,end_date from metal_forming WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$data['start'] = $rs[0];
		$data['end'] = $rs[1];
		return $data;
	}
	function getWeldingData1($con,$barcode){
		$sql = "Select start_date,end_date from welding WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$data['start'] = $rs[0];
		$data['end'] = $rs[1];
		return $data;
	}
	function getPaintingData1($con,$barcode){
		$sql = "Select start_date,end_date from painting WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$data['start'] = $rs[0];
		$data['end'] = $rs[1];
		return $data;
	}
	function getConveyorData1($con,$barcode){
		$sql = "Select start_date,end_date from conveyor WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$data['start'] = $rs[0];
		$data['end'] = $rs[1];
		return $data;
	}
	function checkBarcodeDestination($con,$barcode){
		$sql = "Select * from barcode_destination WHERE barcode = '$barcode'";
		$qry = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($qry);
		$data['metal_process'] = $rs[2];
		$data['welding_process'] = $rs[4];
		$data['painting_process'] = $rs[6];
		$data['conveyor_process'] = $rs[8];
		return $data;
	}
	function checkDetails($con,$barcode){
		$sql = "SELECT MAX(w.`end_date`)AS latest,
				COUNT(CASE WHEN cp.isFound = 'yes' THEN 1 END)AS FOUND, 
				COUNT(cp.combine_id)AS qty FROM combine_parts cp
				LEFT JOIN welding w ON cp.`barcode_parts` = w.`barcode`
				WHERE cp.barcode_main = '$barcode'";
		$query = mysqli_query($con,$sql);
		$rs = mysqli_fetch_row($query);
		$data['latest'] = $rs[0];
		$data['isFound'] = $rs[1];
		$data['total_qty'] = $rs[2];
		return $data;
	}	
	?>