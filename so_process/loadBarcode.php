<?php
session_start();
include("../connection/connection.php");
include("../include/functions.php");

$so_number = $_POST['so_number'];
$item_number = $_POST['item_number'];
?>


 <table id="bcode" class="table table-bordered" width="100%">
              <thead>
                <tr>
                  <th>BARCODE</th>
                  <th colspan="2">METAL FORMING</th>
                  <th colspan="2">WELDING</th>
                  <th colspan="2">PAINTING</th>
                  <th colspan="2">CONVEYOR</th>
                  <th>FH RECEIVING</th>
                </tr>
                <tr>
                  <th>&nbsp;</th>
                  <th>DATE IN</th>
                  <th>DATE OUT</th>
                  <th>DATE IN</th>
                  <th>DATE OUT</th>
                  <th>DATE IN</th>
                  <th>DATE OUT</th>
                  <th>DATE IN</th>
                  <th>DATE OUT</th>
                  <th>DATE RECEIVED</th>
                </tr>
             </thead>
			 <tbody>
<?php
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
				</tbody>
             </table>     
<script>
	$(document).ready(function(){
		$('#bcode').DataTable();
	})
</script>
	
	
