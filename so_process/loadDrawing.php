<?php
	session_start();
	include("../connection/connection.php");
	include("../include/functions.php");
?>

<?php
 $so_number = $_POST['so_number'];
 $item_number = $_POST['item_number'];

 $sql = "SELECT * from control_number WHERE item_number = '$item_number' and so_number = '$so_number'";
 $query = mysqli_query($con,$sql);
 $count = mysqli_num_rows($query);
 if($count!=0){
	 while($row = mysqli_fetch_assoc($query)){
?>

	<tr>
		<td><a href="#" onClick="viewDwg1('<?php echo  $row['dwg1']  ?>')" class="btn"><?php echo  $row['dwg1']  ?></a></td>
		<td><a href="#" onClick="viewDwg('<?php echo $row['dwg']  ?>')" class="btn"><?php echo $row['dwg']  ?></a></td>
		<td><?php if($row['dwg2']!=''){
			?>
				<a href="#" onClick="viewDwg2('<?php echo $row['dwg2']  ?>')" class="btn"><?php echo $row['dwg2'] ?></a>
			<?php
			}?>
		</td>
	</tr>
	<?php
	 }
 }
 ?>
<script>
function viewApproved(approved_file){
	 var files = approved_file;
	 window.open("so_process/viewApproved.php?filename="+files);
}
function viewDwg(approved_file){
	 var files = approved_file;
	 window.open("so_process/viewDwg.php?filename="+files);
}
function viewDwg1(approved_file){
	 var files = approved_file;
	 window.open("so_process/viewDwg1.php?filename="+files);
}
function viewDwg2(approved_file){
	 var files = approved_file;
	 window.open("so_process/viewDwg2.php?filename="+files);
}

</script>