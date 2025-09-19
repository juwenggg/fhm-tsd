<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
		 $sonum =  stripslashes($_POST['sonum']);
		 $sonum = mysqli_real_escape_string($con, $sonum);
		 $sql = "SELECT * FROM control_number WHERE so_number='$sonum' GROUP BY ctrl_num";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
		 while($row = mysqli_fetch_assoc($result)){
				$ctrl = $row['ctrl_num'];
?>
						<tr id="header<?php echo $row['ctrl_num']; ?>">
                     			<td><?php echo $row['so_number'] ?></td>
                                <td>
									<?php
									$sql1 = "Select item_number from  control_number WHERE ctrl_num = '$ctrl'";
									$query = mysqli_query($con,$sql1);
									$count = mysqli_num_rows($query);
									$counter = 1;
									while($rows = mysqli_fetch_assoc($query)){
										echo $rows['item_number'];
										echo ($count!=$counter)?' , ':' ';
										$counter++;
									}
									
									?>
								</td>
                                <td><?php echo $row['ctrl_num'] ?></td>
                                <td><?php echo getStatus(($row['status'])) ?></td>
                                <td><?php echo strtoupper(getName($con,$row['user_id'])); ?></td>
                                <td><a class="btn btn-success" href="view_upload.php?filename=<?php echo $row['dwg']; ?>"><?php echo $row['dwg'] ?></a><br>
                                	<a class="btn btn-success" href="view_upload2.php?filename=<?php echo $row['dwg1']; ?>"><?php echo $row['dwg1'] ?></a><br>
                                    <?php if($row['dwg2']!=''){ ?>
                                    	<a class="btn btn-success" href="view_upload3.php?filename=<?php echo $row['dwg2']; ?>"><?php echo $row['dwg2'] ?></a>
                                    <?php } ?>
                                
                                </td>
                                <td><a class="btn btn-info" href="download_dxf.php?filename=<?php echo $row['dxf_file']; ?>">download</a></td>
                   				<td><?php echo $row['date'] ?></td>
                                <td><?php echo $row['rcvd_by'] ?></td>
                                <td><?php echo $row['date_accepted'] ?></td>
                                <td	>
                                <?php if($row['rcvd_by']==""||$row['rcvd_by']=='NULL'){
											if($_SESSION['id']==$row['user_id']){ 
												if($row['is_approved']=="no"){
									?>
										<button class="btn btn-danger icon icon-trash" onclick="deleteControl('<?php echo $row['ctrl_num']; ?>')"></button>
										<button class="btn btn-info icon icon-pencil" onclick="update_control('<?php echo $row['ctrl_num']; ?>')"></button>
                                	<?php } 
									}else{
										
									}
								}?>
                                 </td>
                     		</tr>
                            <tr id="footer<?php echo $row['ctrl_num']; ?>"> 
                            	<th>Approved By: </th>
                                <td colspan="3"><b><?php echo strtoupper(getName($con,$row['mfg_approvedBY'])) ?></b></td>
                                <th>Date Approved: </th>
                                <td colspan="2"><b><?php echo strtoupper($row['mfg_dateapproved']) ?></b></td>
                                <th>Manufacturing Remarks</th>
                                <td colspan="5"<b><?php echo strtoupper($row['mfg_remarks']) ?></b></td>
                          </tr> 
			
<?php						
			}	
		
		}
	}
		
			function getName($con,$id){
				$sql1 = "SELECT username from user WHERE user_id = '$id' ";
				$result1 = mysqli_query($con,$sql1);
				$data = mysqli_fetch_row($result1);
				return $data[0];
			}
			function getStatus($status){
				switch($status){
					case "P": $data = "PARTIAL";
							  break;
					case "C": $data = "COMPLETE";
							  break;		  
					case "CP": $data = "COMPLETION OF PARTIAL";
							  break;		
					case "DR": $data = "DESIGN REVISION";
							  break;	
					case "MR": $data = "MTG. REWORK";
							  break;
					case "MM": $data = "MFG. MISPLACED";
							  break;
					case "RP": $data = "REPAINT";
							  break;
					case "ME": $data = "MFG. ERROR";
							  break;
					case "CE": $data = "CAD ERROR";
							  break;
				}
				return $data;
			}
		?>
	<script>
		function deleteControl(control_number){
			var conf= confirm("Confirm deleting of control number "+control_number+" ?")
			if(conf){
				$.ajax({
					type:'post',
					url:'process/deleteCtrl.php',
					data:{control_number:control_number},
					success:function(data){
						if(data==1){
							alert("Successfully Deleted")
							$('#header'+control_number).hide();
							$('#footer'+control_number).hide();
						}else{
							alert(data);
						}
					}
				})
				
			}
		}
		
	</script>
	
	
	
	