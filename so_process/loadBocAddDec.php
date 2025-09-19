<?php
session_start();
include("../connection/connection.php");
include("../include/functions.php");

$so_number = $_POST['so_number'];
$item_number = $_POST['item_number'];

$sql = "Select * from boc WHERE item_number = '$item_number' and so_number = '$so_number' and isAdd_Dec = 'yes'";
$result = mysqli_query($con,$sql);
$count = mysqli_num_rows($result);
if($count>0){
	while($row = mysqli_fetch_assoc($result)){
?>
        <tr>
            <td><a href="#" id="boc<?php echo $row['boc_file']?>"  class="btn" onClick="bocfiles('<?php echo $row['boc_file']?>')"><?php echo $row['boc_file'] ?></a></td>
            <td><?php echo $row['boc_date'] ?></td>
            <td><?php echo strtoupper(getName($con,$row['boc_user'])); ?></td>    
        </tr>
<?php
	}
} 

?>
<script>

function bocfiles(boc_file){
	window.open("so_process/view_boc.php?filename="+boc_file);
}


</script>