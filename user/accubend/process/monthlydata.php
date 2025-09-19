<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"||$_SESSION['department']=="accubend"){
		$month = $_POST['month'];
		$year = $_POST['year'];
	?>
		<style>
		label, input, button, select, textarea {
			font-size: 14px;
			font-weight: normal;
			line-height: 20px;
			margin-bottom: 18px;
		}
	</style>
		<div class="table-responsive">
		<table class="table table-bordered table-striped" id="tbl_list">
                  <thead>
                    <tr>
                      <th>CONTROL NUMBER</th>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PERCENTAGE</th>
                      <th>TARGET DATE</th>
                    </tr>
                  </thead>	
                 <tbody>	  
<?php	
		
		$sql = "
				SELECT 
				  c.`ctrl_num`,
				  ae.*,
				  s.`so_number`,
				  s.`cust_name`,
				  s.`prject_name`,
				  GROUP_CONCAT(c.item_number) AS item_number,
				  IFNULL(r.total_barcode, 0) AS total_barcode,
				  IFNULL(r.total_receive, 0) AS total_receive ,
				  ae.`estimated_date`
				FROM
				  accubend_estimated_date_finished ae 
				  LEFT JOIN control_number c 
					ON ae.`control_number` = c.`ctrl_num` 
				  LEFT JOIN so_number s 
					ON c.`so_number` = s.`so_number` 
				  LEFT JOIN 
					(SELECT 
					  r.control_number,
					  COUNT(r.`barcode`) AS total_barcode,
					  SUM(IF(r.`receive_date` != '', 1, 0)) AS total_receive 
					FROM
					  receiving r 
					GROUP BY r.control_number) AS r 
					ON c.`ctrl_num` = r.`control_number` 
				WHERE s.`status` = 'pending' 
				AND MONTH(ae.`estimated_date`) = '$month' AND YEAR(ae.`estimated_date`) = '$year'
				GROUP BY c.`ctrl_num`    
		";
		$query = $con->query($sql);
		if($query->num_rows>0){
			while($row = $query->fetch_assoc()){
				$percentage = ($row['total_barcode']<1?0:($row['total_receive']/$row['total_barcode'])*100);
		?>
			<tr>
                <td><b><?php echo $row['ctrl_num']; ?></b></td>
				<td><?php echo $row['so_number']; ?></td>
                <td><?php echo $row['item_number']; ?></td>
				<td><?php echo number_format($percentage,2)."%"; ?></td>
				<td><?php echo $row['estimated_date']; ?></td>
			</tr>
	<?php	
			}
		}
	?>
			</tbody>
		</table>
		</div>
		<script>
			$(document).ready(function(){
				$('#tbl_list').DataTable({
					"searching": false,
					dom: 'Bfrtip',
					buttons: [
						'copyHtml5',
						'excelHtml5',
						'csvHtml5',
						'pdfHtml5'
					]
				});
			})
		</script>
<?php
	}
?>	