<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "delivery") {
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
			<h1><a href="index.php">Dashbaord</a></h1>
		</div>
		<!--close-Header-part-->


		<!--top-Header-menu-->

		<?php
		include("include/header.php");
		include("include/functions.php")

		?>
		<!--close-top-Header-menu-->

		<!--sidebar-menu-->
		<?php
		include("include/sidebar.php");

		?>
		<!--sidebar-menu-->

		<!--main-container-part-->
		<div id="content">
			<!--breadcrumbs-->
			<div id="content-header">

				<?php
				include('include/home.php');

				?>
			</div>



			<div class="container-fluid">
				<div class="row-fluid">
					<div class="widget-box">
						<div class="widget-title">
							<ul class="nav nav-tabs">
								<li class="active"><a data-toggle="tab" href="#tab1">DELIVERED MERCHANDISING</a></li>
								<li><a data-toggle="tab" href="#tab2">TRANSACTION</a></li>
							</ul>
						</div>
						<div class="widget-content tab-content" style="overflow-x:auto; margin-right:15px">
							<div id="tab1" class="tab-pane active">
								<div class="table-responsive">
									<table id="mytable" class="table table-bordered table-striped">
										<thead>
											<tr>
												<th>SO NUMBER</th>
												<th>ITEM NUMBER</th>
												<th>ITEM QTY</th>
												<th>ITEM TYPE</th>
												<th>CUSTOMER NAME</th>
												<th>PROJECT NAME</th>
												<th>PANEL DESCRIPTION</th>
												<th>PRODUCT LINE</th>
												<th style="background-color:#2ecc71;color:white">DELIVERED QTY</th>
												<th>ACTION</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$sql = "
														SELECT 
															md.`so_number`,
															md.`item_number`,
															SUM(md.`qty`) AS total_delivered,
															i.`qty`,
															i.`panel_desc`,
															i.`prod_line`,
															s.`cust_name`,
															s.`prject_name`,
															mt.category_name 
														FROM
															merchandising_dr md 
															LEFT JOIN item i 
															ON md.`so_number` = i.`so_number` 
															AND md.`item_number` = i.`item_number` 
															LEFT JOIN so_number s 
															ON md.`so_number` = s.`so_number` 
															LEFT JOIN 
															(SELECT 
																mt.`so_number`,
																mt.`item_number`,
																cl.`category_name` 
															FROM
																merchandising_task mt 
																LEFT JOIN category_lvl cl 
																ON mt.`Category_Id` = cl.`categoryID` 
															GROUP BY mt.`so_number`,
																mt.`item_number`) mt
																ON md.`so_number` = mt.so_number AND md.`item_number` = mt.item_number
														WHERE md.`is_delivered` = 1 
															AND i.`status` = 'pending' 
															AND s.`status` = 'pending' 
														GROUP BY md.`so_number`,
															md.`item_number`
													";
											$query = $con->query($sql);
											if ($query->num_rows > 0) {
												while ($row = $query->fetch_assoc()) {
											?>
													<tr>
														<td><?php echo $row['so_number'] ?></td>
														<td><?php echo $row['item_number'] ?></td>
														<td><?php echo $row['qty'] ?></td>
														<td><?php echo $row['category_name'] ?></td>
														<td><?php echo $row['cust_name'] ?></td>
														<td><?php echo $row['prject_name'] ?></td>
														<td><?php echo $row['panel_desc'] ?></td>
														<td><?php echo $row['prod_line'] ?></td>
														<td style="background-color:#2ecc71;color:white"><?php echo $row['total_delivered'] ?></td>
														<td><button class="btn_transact"><i class="icon icon-eye-open"></i></button></td>

													</tr>
											<?php
												}
											}

											?>
										</tbody>

									</table>
								</div>
							</div>
							<div id="tab2" class="tab-pane">
							</div>
						</div>
					</div>
				</div>




			</div>
		</div>
		<!--End-breadcrumbs-->



		<div class="row-fluid">
			<div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
		</div>

		<!--end-Footer-part-->

		<script src="js/jquery.min.js"></script>
		<script src="js/jquery.ui.custom.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="js/jquery.uniform.js"></script>
		<script src="js/select2.min.js"></script>
		<script src="js/jquery.dataTables.min.js"></script>
		<script src="js/matrix.js"></script>
		<script src="js/matrix.tables.js"></script>
		<script>
			$(document).ready(function() {
				var table = $('#mytable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});

				$('.btn_transact').click(function() {
					var so_number = $(this).closest('tr').children().eq(0).html()
					var item_number = $(this).closest('tr').children().eq(1).html()
					$(".nav-tabs li").removeClass("active");

					$('.tab-pane').removeClass("active");
					$(".nav-tabs li:nth-child(2)").addClass("active");
					$("#tab2").addClass("active");



					$('#tab2').load("delivered_transaction.php?so_number=" + so_number + "&item_number=" + item_number);
				})
			})
		</script>
	</body>

	</html>
<?php

} else {
	header("location:../index.php");
}
?>