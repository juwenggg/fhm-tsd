<?php
	session_start();
	include("../../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"||isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
		if(isset($_POST['control_number'])){
			if(!empty($_POST['control_number'])){
				$control_number = $_POST['control_number'];
				
			?>
			<table class="table table-bordered table-striped cmb-tbl">
              <thead>
               <tr>
				  <th>#</th>
                  <th>BARCODE</th>
                  <th>START DATE</th>
                  <th>END DATE</th>
                </tr>
              </thead>
              <tbody>
              	
             
<?php			
				
				$sql = "
						SELECT 
						 cp.`barcode_parts`,
						  w.`start_date`,
						  w.`end_date`
						FROM
						  combine_parts cp 
						  LEFT JOIN welding w 
							ON cp.`barcode_parts` = w.`barcode` 
						WHERE cp.barcode_main = '$control_number' 
				";
				$query = $con->query($sql);
				if($query->num_rows>0){
					$i=1;
				while($row = $query->fetch_assoc()){
	?>
				<tr>
					<td><?php echo $i; ?></td>
					<td><?php echo $row['barcode_parts']; ?></td>
					<td><?php echo $row['start_date']; ?></td>
					<td><?php echo $row['end_date']; ?></td>
				</tr>	
<?php	
					$i++;
				}
		?>
				 </tbody>
              </table> 
			  <script>
				$('.cmb-tbl').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				})
			  </script>
<?php	
				}	
			}
		}
	}