<?php
	session_start();
	include("../../connection/connection.php");
	include("include/functions.php");
	
	$control_number = $_GET['control_number'];
	$so_number = $_GET['so_number'];
	
	
	$sql = "Select * from receiving WHERE control_number = '$control_number' and so_number = '$so_number'";
	$result = mysqli_query($con,$sql);
	while($row = mysqli_fetch_assoc($result)){
		$data = getMetalData($con,$row['barcode']);
		$welding = getWeldingData($con,$row['barcode']);
		$painting = getPaintingData($con,$row['barcode']);
		$conveyor = getConveyorData($con,$row['barcode']);
?>
		 <tr>
          <td><b><?php echo $row['barcode'] ?></b></td>
          <td><?php echo $data['start'];?></td>
          <td><?php echo $data['end'];?></td>
          <td><?php echo $welding['start'];?></td>
          <td><?php echo $welding['end'];?></td>
          <<td><?php echo $painting['start'];?></td>
          <td><?php echo $painting['end'];?></td>
          <td><?php echo $conveyor['start'];?></td>
          <td><?php echo $conveyor['end'];?></td>
          <td><?php echo $row['receive_date']; ?></td>
        </tr>
<?php		
	}
	?>