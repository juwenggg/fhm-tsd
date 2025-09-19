<?php
session_start();
include("../connection/connection.php");
include("../include/functions.php");

$so_number = $_POST['so_number'];
$item_number = $_POST['item_number'];

$sql = "Select * from bom WHERE item_number = '$item_number' and so_number = '$so_number' and isAdd_Dec = 'yes'";
$result = mysqli_query($con,$sql);
$count = mysqli_num_rows($result);
if($count>0){
	while($row = mysqli_fetch_assoc($result)){
?>
        <tr>
            <td><a href='#' id="boc<?php echo $row['bom_file']?>"  class="btn" onClick="bomfiles('<?php echo $row['bom_file']?>')"><?php echo $row['bom_file'] ?></a></td>
            <td><?php echo $row['bom_date'] ?></td>
            <td><?php echo strtoupper(getName($con,$row['bom_user'])); ?></td>    
        </tr>
<?php
	}
} 

?>
<script>

function bomfiles(bom_file){
	window.open("so_process/view_bom.php?filename="+bom_file);
}


</script>