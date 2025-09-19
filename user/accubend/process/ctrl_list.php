<?php
	session_start();
	include("../../../connection/connection.php");
		 $ctrl_num =  stripslashes($_POST['ctrl_num']);
		 $ctrl_num = mysqli_real_escape_string($con, $ctrl_num);
		 $sql = "Select c.*,i.* from control_number AS c
		 		LEFT JOIN item AS i ON c.item_number = i.item_number and c.so_number = i.so_number
		 WHERE c.ctrl_num = '$ctrl_num' and c.date_accepted !='' GROUP BY i.item_number";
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
                    <td><?php echo getFinishDate($con,$ctrl_num,$row['item_number'],$row['so_number']) ?></td>
                 </tr>	
<?php
			}
		 }
		 
		 
		 function getFinishDate($con,$ctrl,$item,$so){
			 $sql1 = "Select date_finished from accubend_finish_ctrlnum WHERE ctrl_num = '$ctrl' and item_number = '$item' and so_number = '$so'";
			 $result1 = mysqli_query($con,$sql1);
			 $count = mysqli_num_rows($result1);
			 if($count!=0){
			 	$data = mysqli_fetch_row($result1);
				return $data[0];
			 }else{
				 $data = 'Not yet finish';
				 return $data;
			 }
			 
		 }
?>
