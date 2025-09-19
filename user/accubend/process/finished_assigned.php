<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	?>
		<table class="table table-bordered data-table1">
			<thead>
                    <tr>
                      <th>CONTROL NUMBER</th>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>DATE ACCEPTED</th>
                      <th>DATE ASSIGNED TO PROGRAMMER</th>
                      <th>DATE FINISHED BY PROGRAMMER</th>
					  <th>MACHINE</th>
					  <th>PERSON IN CHARGE</th>
					  <th>DAYS INTERVAL</th>
                    </tr>
            </thead>
			<tbody>	  
<?php	
		
		$sql = "
				SELECT 
				  c.`ctrl_num`,
				  c.`so_number`,
				  GROUP_CONCAT(c.`item_number`) as item_number,
				  c.`date_accepted` ,
				  ac.`assign_date`,
				  ac.`date_finished`,
				  ac.`machine`,
				  ac.`assign_to`,
				  DATEDIFF(ac.`date_finished`,ac.`assign_date`) as days_interval
				FROM
				  control_number c 
				  LEFT JOIN so_number s 
					ON c.`so_number` = s.`so_number` 
				  LEFT JOIN assign_ctrl ac
				   ON c.`ctrl_num` = ac.`ctrl_number`  
				WHERE  ac.`date_finished` IS NOT NULL
				GROUP BY c.`ctrl_num`   
		";
		$query = $con->query($sql);
		if($query->num_rows>0){
			while($row = $query->fetch_assoc()){
		?>
			<tr>
				<td><?php echo $row['ctrl_num']; ?></td>
				<td><?php echo $row['so_number']; ?></td>
				<td><?php echo $row['item_number']; ?></td>
				<td><?php echo $row['date_accepted']; ?></td>
				<td><?php echo $row['assign_date']; ?></td>
				<td><?php echo $row['date_finished']; ?></td>
				<td><?php echo $row['machine']; ?></td>
				<td><?php echo ucfirst($row['assign_to']); ?></td>
				<td><?php echo $row['days_interval']; ?></td>
			</tr>
	<?php	
			}
		}
	?>
			</tbody>
		</table>
		<script>
			$(document).ready(function(){
				$('.data-table1').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
			})
		</script>
<?php
	}
?>	