<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

	//var_dump($_GET); // dump the entire $_GET array
	//var_dump($_GET['bo_type']); // dump the value of the bo_type key


	//use GET to call them instead of POST
	$so_number = $_GET['so_number'];
	$item_number = $_GET['item_number'];
	$bo_type = $_GET['bo_type']; //if boc / bom or both
	//naka switch case too dalawang case at isang default
	switch ($bo_type) {
		case 'boc':
?>
			<h4>SO NUMBER: <?php echo $so_number ?></h4>
			<h4>ITEM NUMBER: <?php echo $item_number ?></h4>
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>FILE NAME</th>
						<th>TYPE</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sql_boc = "SELECT * FROM boc_mer WHERE so_number = '$so_number' AND item_number = '$item_number'";
					$res_boc = $con->query($sql_boc);
					if ($res_boc->num_rows > 0) {
						while ($row = $res_boc->fetch_assoc()) {
							$bo_id = $row['mer_boc_id'];
					?>
							<tr>
								<td>
									<a class="btn btn-mini btn-info" id="boc_file<?php echo $row['mer_boc_file'] ?>" onClick="viewBoc(<?php echo $row['mer_boc_id'] ?>, '<?php echo $row['mer_boc_file'] ?>','boc')">
										<?php echo $row['mer_boc_file'] ?>
									</a>

								</td>
								<td><?php echo $row['bo'] ?></td>
							</tr>
					<?php
						}
					}
					?>
				</tbody>
			</table>

		<?php
			break;
		case 'bom':
		?>
			<h4>SO NUMBER: <?php echo $so_number ?></h4>
			<h4>ITEM NUMBER: <?php echo $item_number ?></h4>
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>FILE NAME</th>
						<th>TYPE</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sql_bom = "SELECT * FROM bom_mer WHERE so_number = '$so_number' AND item_number = '$item_number'";
					$res_bom = $con->query($sql_bom);
					if ($res_bom->num_rows > 0) {
						while ($row = $res_bom->fetch_assoc()) {
							$bo_id = $row['mer_bom_id'];
					?>
							<tr>
								<td>
									<a class="btn btn-mini btn-info" id="bom_file<?php echo $row['mer_bom_file'] ?>" onClick="viewBom(<?php echo $row['mer_bom_id'] ?>, '<?php echo $row['mer_bom_file'] ?>','bom')">
										<?php echo $row['mer_bom_file'] ?>
									</a>

								</td>
								<td><?php echo $row['bo'] ?></td>
							</tr>
					<?php
						}
					}
					?>
				</tbody>
			</table>
		<?php
			break;
		default:
		?>
			<h4>SO NUMBER: <?php echo $so_number ?></h4>
			<h4>ITEM NUMBER: <?php echo $item_number ?></h4>
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>FILE NAME</th>
						<th>TYPE</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sql_both = "SELECT 
						    mer_boc_id AS bo_id,
						    mer_boc_file AS bo_file,
						    bo AS bo_type,
						    'boc' AS source
						  FROM boc_mer 
						  WHERE so_number = '$so_number' AND item_number = '$item_number'

						  UNION ALL

						  SELECT 
						    mer_bom_id AS bo_id,
						    mer_bom_file AS bo_file,
						    bo AS bo_type,
						    'bom' AS source
						  FROM bom_mer 
						  WHERE so_number = '$so_number' AND item_number = '$item_number'
						";
					$res_both = $con->query($sql_both);
					if ($res_both->num_rows > 0) {
						while ($row = $res_both->fetch_assoc()) {
							$bo_id = $row['bo_id'];
							$bo_file = $row['bo_file'];
							$bo_type = $row['bo_type'];
							$source = $row['source']; // 'boc' or 'bom'

					?>
							<tr>
								<td>
									<a class="btn btn-mini btn-info" id="file<?php echo $bo_file ?>" onClick="viewBoth(<?php echo $bo_id ?>, '<?php echo $bo_file ?>')">
										<?php echo $bo_file ?>
									</a>

								</td>
								<td><?php echo $source ?></td>
							</tr>
					<?php
						}
					}
					?>
				</tbody>

		<?php
			break;
	}
		?>

	<?php
}
	?>