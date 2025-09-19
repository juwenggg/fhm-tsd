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
					<div class="span8">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
								<h5>FOR DELIVERY</h5>
							</div>
							<div class="widget-content">
								<div class="table-responsive" style="overflow-x:auto; margin-right:15px">
									<table id="mytable" class="table table-bordered">
										<thead>
											<tr>
												<th></th>
												<th>SO NUMBER</th>
												<th>ITEM NUMBER</th>
												<th>ITEM QTY</th>
												<th>ITEM TYPE</th>
												<th>CUSTOMER NAME</th>
												<th>PROJECT NAME</th>
												<th>PANEL DESCRIPTION</th>
												<th>PRODUCT LINE</th>
												<th style="background-color:#2ecc71;color:white">DR NUMBER </th>
												<th style="background-color:#2ecc71;color:white">DR QTY</th>
												<th style="background-color:#2ecc71;color:white">DELIVERY DATE</th>

											</tr>
										</thead>
										<tbody>
											<?php
											$sql = "
													SELECT 
														md.`merchandising_drid`,
														md.`so_number`,
														md.`item_number`,
														md.`qty` as dr_ty,
														md.`delivery_date`,
														md.`dr_number`,
														i.`qty`,
														i.`prod_line`,
														i.`panel_desc`,
														s.`cust_name`,
														s.`prject_name`,
														mt.category_name 
													from
														merchandising_dr md 
														LEFT JOIN item i 
														on md.`so_number` = i.`so_number` 
														and md.`item_number` = i.`item_number` 
														LEFT JOIN so_number s 
														on md.`so_number` = s.`so_number` 
														left join 
														(SELECT 
															mt.`so_number`,
															cl.`category_name` 
														FROM
															merchandising_task mt 
															LEFT JOIN category_lvl cl 
															on mt.`Category_Id` = cl.`categoryID` 
														group by mt.`so_number`) mt 
														on md.`so_number` = mt.so_number 
													where md.`is_delivered` = 0 
														and md.`is_acctg_accepted` = 'yes' 
														AND i.`status` = 'pending' 
														and s.`status` = 'pending' 
												";
											$result = $con->query($sql);

											if ($result->num_rows > 0) {
												while ($row = $result->fetch_assoc()) {
											?>
													<tr>
														<td><input type="checkbox" id="dr" name="dr" value="<?php echo $row['merchandising_drid']; ?>"> </td>
														<td><?php echo $row['so_number'] ?></td>
														<td><?php echo $row['item_number'] ?></td>
														<td><?php echo $row['qty'] ?></td>
														<td><?php echo $row['category_name'] ?></td>
														<td><?php echo $row['cust_name'] ?></td>
														<td><?php echo $row['prject_name'] ?></td>
														<td><?php echo $row['panel_desc'] ?></td>
														<td><?php echo $row['prod_line'] ?></td>
														<td style="background-color:#2ecc71;color:white"><?php echo $row['dr_number'] ?></td>
														<td style="background-color:#2ecc71;color:white"><?php echo $row['dr_ty'] ?></td>
														<td style="background-color:#2ecc71;color:white"><?php echo $row['delivery_date'] ?></td>
													</tr>
											<?php
												}
											}



											?>
										<tbody>
									</table>
								</div>
							</div>
						</div>

					</div>
					<div class="span4">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
								<h5>DELIVERY DATA</h5>
							</div>
							<div class="widget-content">
								<form id="dr_form">
									<div class="control-group">
										<label class="control-label">Date Delivered</label>
										<div class="controls">
											<input type="date" name="ddate" id="ddate" class="span12">
										</div>
									</div>

									<input type="button" name="selectall" id="selectall" value="Select All" class="btn">
									<input type="button" name="desselectall" id="desselectall" value="Desselect All" class="btn">
									<div class="form-actions">
										<button type="button" id="btn_save" class="btn btn-success">Delivered</button>
									</div>
								</form>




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
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script>
			function transaction(sonumber, itemnumber, drnumber) {
				$.ajax({
					type: 'post',
					url: 'process/merchandising.php',
					data: {
						sonumber: sonumber,
						itemnumber: itemnumber,
						drnumber: drnumber,
						process: 10
					},
					success: function(data) {
						$('#tlist').html(data);
					},
					beforeSend: function() {
						$('#tlist').html("Loading...");
					}
				})
			}
			$(document).ready(function() {

				var table = $('#mytable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
				$('#selectall').click(function() {
					//table.$('input:checkbox').attr('checked','checked');
					table.$('input:checkbox').prop('checked', true);
					$.uniform.update();
				})
				$('#desselectall').click(function() {
					table.$('input:checkbox').prop('checked', false);
					$.uniform.update();
				})
				$('#btn_save').click(function() {

					var today = new Date();
					var day = today.getDate();
					var month = today.getMonth() + 1; // January is 0
					var year = today.getFullYear();

					// If day or month are single digit, prepend '0'
					if (day < 10) {
						day = '0' + day;
					}
					if (month < 10) {
						month = '0' + month;
					}

					var formattedToday = year + '-' + month + '-' + day;
					var myCheckboxes = new Array();
					var ddate = $('#ddate').val();
					table.$("input:checked").each(function() {
						myCheckboxes.push($(this).val());
					});
					// Parse the dates
					var todayDate = new Date(formattedToday);
					var selectedDate = new Date(ddate);


					if (ddate == '') {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please select date!",
						});
					} else if (selectedDate > todayDate) {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Invalid Date!",
						});
					} else if (myCheckboxes.length <= 0) {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please add an item!",
						});
					} else {
						Swal.fire({
							title: "Are you sure?",
							text: "You won't be able to revert this!",
							icon: "warning",
							showCancelButton: true,
							confirmButtonColor: "#3085d6",
							cancelButtonColor: "#d33",
							confirmButtonText: "Yes, confirm!"
						}).then((result) => {
							if (result.isConfirmed) {
								$.ajax({
									type: 'post',
									url: 'process/merchandising.php',
									data: {
										myCheckboxes: myCheckboxes,
										ddate: ddate,
										process: 9
									},
									cache: false,
									success: function(data) {
										switch (data.charAt(0)) {
											case '1':
												Swal.fire({
													title: "Success!",
													text: "Successfully Submitted.",
													icon: "success"
												});
												location.reload(true)
												break;
											case '2':
												Swal.fire({
													title: "Error!",
													text: "Please add an item!",
													icon: "success"
												});
												break;
											default:
												Swal.fire({
													title: "Error!",
													text: data,
													icon: "error"
												});

										}


										///alert("Successfully Updated!");
										//location.reload(true);
										$('#btn_save').html('Save');
										$('#btn_save').removeAttr('disabled');
									},
									beforeSend: function() {
										$('#btn_save').attr('disabled', 'disabled');
										$('#btn_save').html('Loading......');
									}
								})
							}

						});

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