<?php
	session_start();
	include("../../../connection/connection.php");
		 $ctrl_num =  stripslashes($_POST['ctrl_num']);
		 $ctrl_num = mysqli_real_escape_string($con, $ctrl_num);
		 $sql = "SELECT  a.date_finished, c.*,i.* from accubend_finish_ctrlnum AS a 
		 LEFT JOIN control_number AS c ON c.ctrl_num = a.ctrl_num and c.item_number = a.item_number
		 INNER JOIN item AS i ON c.so_number = i.so_number and c.item_number = i.item_number 
		 WHERE c.ctrl_num = '$ctrl_num' and c.ctrl_status = 'ok' ";
		 $result = mysqli_query($con,$sql);
		 if(mysqli_num_rows($result)>0){
			while($row = mysqli_fetch_assoc($result)){
?>
				<tr>
                	<td><?php echo $row['so_number'] ?></td>
                    <td><?php echo $row['item_number'] ?></td>
                    <td><?php echo $row['section'] ?></td>
                    <td><?php echo $row['panel_desc'] ?></td>
                    <td><?php echo $row['prod_line'] ?></td>
                    <td><?php echo $row['lcf'] ?></td>
                    <td><?php echo $row['mfg_dateapproved'] ?></td>
                    <td><?php echo $row['date_accepted'] ?></td>
                    <td><?php echo $row['date_finished'] ?></td>
                 </tr>	
<?php
			}
		 }
?>
