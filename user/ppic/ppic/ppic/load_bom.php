<?php
	session_start();
	include("../../connection/connection.php");
?>

<?php
 $so_number = $_GET['so_number'];
 $item_number = $_GET['item_number'];		
  $sql = "select * from bom WHERE item_number ='$item_number' and so_number = '$so_number' and is_accept = 'yes' and is_moCreated = 'yes' ";
  $result_select = mysqli_query($con,$sql);
  if(mysqli_num_rows($result_select)>0){
	  while($row_select = mysqli_fetch_assoc($result_select)){
?>
 	 <tr>
		  <td><a id="bom_file<?php echo $row_select['bom_id'] ?>" onClick="viewBom('<?php echo $row_select['bom_id'] ?>')" class="btn btn-info btn-mini"><?php echo $row_select['bom_file']; ?></a></td>
		  <td><?php echo $row_select['bom_date']; ?></td>
		  <td><?php echo strtoupper($row_select['isAdd_Dec']); ?></td>
	</tr>
<?php
	  }
  }
?>
<script>
	function viewBom(boc_id){
			var files = $('#bom_file'+boc_id).html();
			window.open("view_bom.php?filename="+files);
	}
	
</script>