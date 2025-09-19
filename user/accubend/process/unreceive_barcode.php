<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"||$_SESSION['department']=="accubend1"){
		if(isset($_POST['control_number'])){
			$control_number = $_POST['control_number'];
	?>		
			<table class="table table-bordered data-table1">
              <thead>
                <tr>
                 	<th>#</th>
                    <th>BARCODE</th>
                </tr>
              </thead>
              <tbody>
				<?php
					$sql = "
						SELECT 
						 r.`barcode`
						FROM
						  receiving r 
						  LEFT JOIN 
							(SELECT 
							  b.barcode,
							  IF(b.metal_scan = 'yes', 1, 0) + IF(b.welding_scan = 'yes', 1, 0) + IF(b.painting_scan = 'yes', 1, 0) + IF(b.conveyor_scan = 'yes', 1, 0) AS b_scan,
							  IF(b.`metal_process` = 'yes', 1, 0) + IF(b.`welding_process` = 'yes', 1, 0) + IF(b.`painting_process` = 'yes', 1, 0) + IF(b.`conveyor_process` = 'yes', 1, 0) AS b_process,
							  IFNULL(
								(
								  IF(b.metal_scan = 'yes', 1, 0) + IF(b.welding_scan = 'yes', 1, 0) + IF(b.painting_scan = 'yes', 1, 0) + IF(b.conveyor_scan = 'yes', 1, 0)
								) DIV (
								  IF(b.`metal_process` = 'yes', 1, 0) + IF(b.`welding_process` = 'yes', 1, 0) + IF(b.`painting_process` = 'yes', 1, 0) + IF(b.`conveyor_process` = 'yes', 1, 0)
								),
								0
							  ) AS dividend 
							FROM
							  barcode_destination b 
							WHERE IFNULL(
								(
								  IF(b.metal_scan = 'yes', 1, 0) + IF(b.welding_scan = 'yes', 1, 0) + IF(b.painting_scan = 'yes', 1, 0) + IF(b.conveyor_scan = 'yes', 1, 0)
								) DIV (
								  IF(b.`metal_process` = 'yes', 1, 0) + IF(b.`welding_process` = 'yes', 1, 0) + IF(b.`painting_process` = 'yes', 1, 0) + IF(b.`conveyor_process` = 'yes', 1, 0)
								),
								0
							  ) = 1 ) AS b
							  ON r.`barcode` = b.barcode 
							WHERE r.`receive_date` IS NULL 
							  AND b.dividend = 1 
							  AND r.`control_number` = '$control_number'
					";
					$query = $con->query($sql);
					if($query->num_rows>0){
						$i=1;
						while($row = $query->fetch_assoc()){
					?>
							<tr>
								<td><?php echo $i; ?></td>
								<td><?php echo $row['barcode']; ?></td>
							</tr>
				<?php
							$i++;
						}
					}
				
				?>
			  </tbody>
			</table>  
			<script>
				$('.data-table1').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				})
			</script>
<?php			
		}
	}
?>

	
