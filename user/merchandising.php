<?php
session_start();
include("../connection/connection.php");
date_default_timezone_set("Asia/Manila");
$today = date("Y-m-d");
if (isset($_SESSION['username']) && $_SESSION['department'] == "admin") {

?>

	<!DOCTYPE html>
	<html lang="en">

	<head>
		<title>Fujihaya</title>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
		<link rel="stylesheet" href="css/uniform.css" />
		<link rel="stylesheet" href="css/select2.css" />
		<link rel="stylesheet" href="css/matrix-style.css" />
		<link rel="stylesheet" href="css/matrix-media.css" />
		<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
		<style>
			.table tbody tr:hover td,
			.table tbody tr:hover th {
				background-color: #eeeeea;
			}
		</style>
	</head>

	<body>

		<!--Header-part-->
		<div id="header">
			<h1></h1>
		</div>
		<!--close-Header-part-->


		<!--top-Header-menu-->

		<?php
		include("include/header.php");

		?>
		<!--close-top-Header-menu-->

		<!--sidebar-menu-->
		<?php
		include("include/sidebar.php");
		function getUser($con, $userid)
		{
			$sql_checkSo = "Select username from user  WHERE user_id = '$userid'";
			$result = mysqli_query($con, $sql_checkSo);
			$row = mysqli_fetch_row($result);
			echo $row[0];
		}
		function getDeliveryWeek($con, $so, $items)
		{
			$sql_checkSo = "Select edw,delivery_date from item  WHERE item_number ='$items' and so_number = '$so'";
			$result = mysqli_query($con, $sql_checkSo);
			$row = mysqli_fetch_row($result);
			echo $row[0] . 'th Week (' . $row[1] . ' )';
		}
		function checkifHasMo($con, $so, $item)
		{
			$sql = "
				SELECT
					m.* 
				FROM
					mo_number m
				WHERE   
				  m.`so_number` = '$so'
				  AND m.`item_number` = '$item'
				";
			$query  = $con->query($sql);
			return $query->num_rows;
		}
		?>
		<!--sidebar-menu-->

		<!--main-container-part-->
		<div id="content">
			<!--breadcrumbs-->
			<div id="content-header">
				<?php include("include/home.php") ?>
			</div>
			<!--End-breadcrumbs-->

			<!--Action boxes-->
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span12">
						<div class="widget-box">
							<div class="widget-title">
								<!--	<ul class="nav nav-tabs">
					  <li class="active"><a data-toggle="tab" id="tab_boc" href="#tab1">BOC</a></li>
					  <li><a data-toggle="tab" id="tab_bom" href="#tab2">BOM</a></li>
					</ul>-->
							</div>
							<div class="widget-content tab-content">
								<!--<div id="tab1" class="tab-pane active">-->
								<table id="mytable" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th>SO NUMBER</th>
											<th>PROJECT NAME</th>
											<th>CUSTOMER NAME</th>
											<th>ITEM NUMBER</th>
											<th>PANEL<br> DESCRIPTION </th>
											<th>CATEGORY</th>
											<th>QTY</th>
											<th>UNIT PRICE</th>
											<th>TOTAL PRICE</th>
											<th>DP DATE</th>
											<th>CURRENT<br>DEPARTMENT</th>
										</tr>
									</thead>
									<tbody>
										<?php
										/*
SELECT 
i.so_number,
s.prject_name,
s.cust_name,
i.item_number,
i.panel_desc,
i.category_item,
i.qty,
i.unit_price,
i.dp_date,
mer_pos
FROM item i
LEFT JOIN so_number s ON i.so_number = s.so_number
LEFT JOIN (
SELECT 
d.dept_name AS mer_pos, 
mt.so_number,
mt.item_number,
MAX(mt.status_start_date) AS main_stat
FROM merchandising_task mt
LEFT JOIN department d ON mt.department_id = d.dept_id
WHERE mt.status != 'Completed'
GROUP BY mt.so_number,mt.item_number
) mer_pos ON i.so_number = mer_pos.so_number AND i.item_number = mer_pos.item_number
WHERE i.item_type = 'm'
*/

										$sql = "SELECT
										i.so_number,
										s.prject_name,
										s.cust_name,
										i.panel_desc,
										i.category_item,
										i.qty,
										i.unit_price,
										i.dp_date, 
										    mt.so_number,
										    mt.item_number,
										    MAX(mt.department_id) AS deptname,
										    d.dept_name,
										    main.main_stat
										FROM
										    merchandising_task mt
										JOIN
										(
										    SELECT 
										        mm.so_number,
										        mm.item_number,
										        mm.department_id,
										        dd.dept_name,
										        MAX(mm.status_start_date) AS main_stat
										    FROM
										        merchandising_task mm
										    LEFT JOIN
											department dd ON mm.department_id = dd.dept_id
										    WHERE
										        mm.status_end_date = '0000-00-00'
										    GROUP BY
										        mm.so_number,
										        mm.item_number
										) main ON mt.so_number = main.so_number AND mt.item_number = main.item_number AND mt.status_start_date = main.main_stat
										LEFT JOIN
										    department d ON  mt.department_id = d.dept_id
										LEFT JOIN item i ON mt.so_number = i.so_number AND mt.item_number = i.item_number
										LEFT JOIN so_number s ON mt.so_number = s.so_number
										WHERE
										    mt.status!= 'Completed' AND mt.status_end_date = '0000-00-00' AND main_stat != '0000-00-00' AND i.item_type = 'm'
										GROUP BY mt.so_number,mt.item_number, main.main_stat";
										$result = mysqli_query($con, $sql);
										if ($result->num_rows > 0) {
											while ($row = $result->fetch_assoc()) {
												$qty = $row['qty'];
												$price = $row['unit_price'];
												$total = $qty * $price;
												$dept = $row['deptname'];
										?>
												<tr>
													<td><?php echo $row['so_number']; ?></td>
													<td><?php echo $row['prject_name']; ?></td>
													<td><?php echo $row['cust_name']; ?></td>
													<td><?php echo $row['item_number']; ?></td>
													<td><?php echo $row['panel_desc']; ?></td>
													<td><?php echo $row['category_item']; ?></td>
													<td><?php echo $row['qty']; ?></td>
													<td><?php echo $row['unit_price']; ?></td>
													<td><?php echo number_format(($total), 2) ?></td>
													<td><?php echo $row['dp_date']; ?></td>
													<td><?php
														switch ($dept) {
															case '1':
																echo "TSD";
																break;
															case '2':
																echo "Purchasing";
																break;
															case '3':
																echo "Warehouse";
																break;
															case '4':
																echo "FTFP";
																break;
															case '5':
																echo "QA";
																break;
															case '6':
																echo "Delivery";
																break;
															case '7':
																echo "Accounting";
																break;
															default:
																echo "Department Unknown";
																break;
														}

														?></td>
												</tr>
										<?php
											}
										}
										?>
									<tbody>
								</table>
								<!--	</div> -->


							</div>
						</div>
					</div>

					<!-- -->
				</div>
			</div>

			<!--End-breadcrumbs-->
			<hr />
		</div>

		<!--Footer-part-->

		<div class="row-fluid">
			<div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
		</div>

		<!--end-Footer-part-->

		<script src="js/matrix.js"></script>
		<script src="js/matrix.tables.js"></script>
		<script src="js/jquery.min.js"></script>
		<script src="js/jquery.ui.custom.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/jquery.uniform.js"></script>
		<script src="js/select2.min.js"></script>
		<script src="js/jquery.dataTables.min.js"></script>
		<script src="js/bootstrap.min.js"></script>


		<script>
			function viewpdf(boc_file) {
				window.open("view_upload.php?filename=" + boc_file);
			}

			function accept(so, items, boc_id) {
				var so_number = so;
				var item_number = items;
				var conf = confirm("Confirm boc in so number " + so + " and item number " + items + " ?");
				if (conf) {

					$.ajax({
						type: 'post',
						url: 'process/updateBoc.php',
						data: {
							so_number: so_number,
							item_number: item_number
						},
						success: function(data) {
							if (data == 1) {
								alert("Successfully Accepted!");
								$('#tbl_data' + boc_id).hide('slow');
							}
						}

					})
				}


			}
			$(document).ready(function() {
				$('#tab_boc').click(function() {
					$('#btn_acceptbom').attr('disabled', 'disabled')
					$('#btn_accept').removeAttr('disabled')
				})
				$('#tab_bom').click(function() {
					$('#btn_accept').attr('disabled', 'disabled')
					$('#btn_acceptbom').removeAttr('disabled')
				})
				var table = $('#mytable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
				var bomtable = $('#bomtable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
				$('#btn_accept').click(function() {
					var myCheckboxes = new Array();

					table.$("input:checked").each(function() {
						myCheckboxes.push(($(this).val()));
					});

					if (!table.$('input:checkbox').is(':checked')) {
						alert('Please BOC!')
					} else {
						var c = confirm('Confirm ?');
						if (c == true) {
							$.ajax({
								type: 'post',
								url: 'process/accept.php',
								data: {
									'myCheckboxes[]': myCheckboxes,
									process: 1
								},
								cache: false,
								success: function(data) {
									alert('Successfully Accepted!')
									location.reload(true);
								}
							})
						}
					}
				})
				$('#btn_acceptbom').click(function() {
					var myCheckboxes = new Array();

					bomtable.$("input:checked").each(function() {
						myCheckboxes.push(($(this).val()));
					});

					if (!bomtable.$('input:checkbox').is(':checked')) {
						alert('Please BOM!')
					} else {
						var c = confirm('Confirm ?');
						if (c == true) {
							$.ajax({
								type: 'post',
								url: 'process/accept.php',
								data: {
									'myCheckboxes[]': myCheckboxes,
									process: 2
								},
								cache: false,
								success: function(data) {
									alert('Successfully Accepted!')
									location.reload(true);
								}
							})
						}
					}
				})
			})
		</script>
	<?php

} else {
	header("location:../index.php");
}
	?>

	</body>

	</html>