<?php
	session_start();
	include("../../connection/connection.php");
?>

<?php
 $mo_number = $_POST['mo_number'];		
  $sql = "select * from mo_component WHERE mo_number = '$mo_number'";
  $result_select = mysqli_query($con,$sql);
  if(mysqli_num_rows($result_select)>0){
	  while($row_select = mysqli_fetch_assoc($result_select)){
?>
  <tr>
		  <td><?php echo $row_select['component_code']; ?></td>
		  <td><?php echo $row_select['component_desc']; ?></td>
		  <td><?php echo $row_select['qty_req']; ?></td>
		  <td><?php echo strtoupper($row_select['pr_number']); ?></td>
          <td><?php echo strtoupper($row_select['po_number']); ?></td>
          <td><?php echo strtoupper($row_select['etac']); ?></td>
		  <td><?php echo strtoupper($row_select['etd']); ?></td>
          <td><?php echo strtoupper($row_select['pdf_file']); ?></td>
          <td><?php echo strtoupper($row_select['remarks']); ?></td>
	 </tr>
<?php
	  }
  }
?>