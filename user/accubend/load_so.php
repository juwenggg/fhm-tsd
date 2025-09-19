<?php
	session_start();
	include("../../connection/connection.php");
?>

<?php
	
						$sql = "Select c.so_number,s.* from control_number c LEFT JOIN so_number s ON c.so_number = s.so_number  WHERE c.is_assign = '1' and  s.status='pending' GROUP BY s.so_number";
						$result_select = mysqli_query($con,$sql);
						if(mysqli_num_rows($result_select)>0){
							while($row_select = mysqli_fetch_assoc($result_select)){
								$so_number = $row_select['so_number'];
						?>
                        <tr>
                        		<td><?php echo $row_select['so_number']; ?></td>
                                <td><?php echo $row_select['prject_name']; ?></td>
                                <td><?php echo $row_select['cust_name']; ?></td>
                                <td><?php echo ucfirst($row_select['status']); ?></td>
                               
                                <td>
                                <center>
                                	<a href="viewSO.php?so_number=<?php echo $so_number; ?>" class="btn btn-info ">View Item  <span id="vso" class="label label-important">
                                	<?php
										$sql = "SELECT COUNT(c.ctrl_num) FROM control_number c LEFT JOIN assign_ctrl a ON C.ctrl_num = a.ctrl_number WHERE c.so_number = '$so_number' and  c.is_assign = '1' AND  c.ctrl_status = 'pending' AND a.is_finished = 'yes'  ";
										$result =  mysqli_query($con,$sql);
										$row = mysqli_fetch_row($result);
										echo $row[0];
									
									?>
                             	</span></a>
                                </center>
                                </td>
                        </tr>
                   <?php
				   			}
						}else{
							echo 'No Pending SO';
						}
					?>
					
                    

<script>
	//a();
	function a(){
		var cellText;
		$('#mytable tr td:first-child').each(function() {
			  var cellText = $(this).html(); 
			  $.ajax({
				  url:"process/countCtrl.php",
				  data:{cellText:cellText},
				  type:'POST',
				  success: function(data){
					  alert(data);
					  //$('#results').html("");
				  }
			  });
		});
		
		
	}
</script>