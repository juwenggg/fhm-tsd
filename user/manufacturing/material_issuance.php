<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "mfg") {
	include('include/functions.php');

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

			body .modal {
				/* new custom width */
				width: 1400px;
				/* must be half of the width, minus scrollbar on the left (30px) */
				margin-left: -700px;
			}

			body #mdlOrderSheet {
				width: 800px;
				margin-left: -400px;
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

		?>
		<!--sidebar-menu-->

		<!--main-container-part-->
		<div id="content">
			<!--breadcrumbs-->
			<div id="content-header">

				<div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>

			</div>
			<!--End-breadcrumbs-->

			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span6">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
								<h5>FPFT Details</h5>
							</div>
							<div class="widget-content">
								<form action="#" class="form-horizontal" id="fpftForm">
									<div class="control-group">
										<label class="control-label">FPFT Number</label>
										<div class="controls">
											<input type="hidden" id="fpft_id" name="fpft_id" class="span12" />
											<input type="text" id="fpft_num" name="fpft_num" class="span12" />
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">Date Transferred</label>
										<div class="controls">
											<input type="date" id="fpft_date" name="fpft_date" class="span12" />
										</div>
									</div>
									<div class="form-actions">
										<button type="button" id="btn_save" class="btn btn-success span6">Save</button>
										<button type="button" id="btn_update" class="btn span6">Update</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<div class="row-fluid">

					<div class="span12">
						<div class="widget-box">
							<div class="widget-title">

								<ul class="nav nav-tabs">
									<li class="active"><a data-toggle="tab" href="#tab1">FOR FPFT</a></li>
									<li><a data-toggle="tab" href="#tab2">PENDING FOR QA</a></li>
								</ul>
							</div>
							<div class="widget-content tab-content">
								<div id="tab1" class="tab-pane active">
									<table id="mytable" class="table table-bordered">
										<thead>
											<tr>
												<th></th>
												<th>SO NUMBER</th>
												<th>ITEM NUMBER</th>
												<th>ITEM TYPE</th>
												<th>CUSTOMER NAME</th>
												<th>PROJECT NAME</th>
												<th>PANEL DESCRIPTION</th>
												<th>PRODUCT LINE</th>
												<th>QTY</th>
												<th>Trasnferred Date</th>

											</tr>
										</thead>
										<tbody id="results">
											<?php
											$i = 0;
											$total = 0;
											$sql = "
													SELECT 
														s.`so_number`,
														s.`so_date`,
														s.`cust_name`,
														s.`prject_name`,
														mt.`item_number`,
														mt.`Status_Start_Date`,
														i.`qty`,
														i.`prod_line`,
														i.`panel_desc` ,
														cl.`category_name`
													FROM
														merchandising_task mt 
														LEFT JOIN department d 
														ON mt.department_id = d.`Dept_id` 
														LEFT JOIN so_number s 
														ON mt.`so_number` = s.`so_number` 
														LEFT JOIN item i 
														ON mt.`so_number` = i.`so_number` 
														AND mt.`item_number` = i.`item_number` 
														LEFT JOIN category_lvl cl
														ON mt.`Category_Id` = cl.`categoryID`  
													WHERE mt.`Department_Id` = 4 
														AND mt.`Status` != 'completed' 
														AND mt.`Status_Start_Date` != '0000-00-00' 
														AND s.`status` = 'pending' 
														AND i.`status` = 'pending' 
							   					";
											$query = $con->query($sql);
											if ($query->num_rows > 0) {
												while ($row = mysqli_fetch_assoc($query)) {
											?>
													<tr>
														<td><input type="checkbox"> </td>
														<td><?php echo $row['so_number'] ?></td>
														<td><?php echo $row['item_number'] ?></td>
														<td><?php echo $row['category_name'] ?></td>

														<td><?php echo $row['cust_name'] ?></td>
														<td><?php echo $row['prject_name'] ?></td>

														<td><?php echo $row['panel_desc'] ?></td>
														<td><?php echo $row['prod_line'] ?></td>
														<td><?php echo $row['qty'] ?></td>
														<td><?php echo $row['Status_Start_Date'] ?></td>
													</tr>
											<?php

													$i++;
												}
											}
											?>
										</tbody>
									</table>
								</div>
								<div id="tab2" class="tab-pane">
									<table id="pendingtable" class="table table-bordered">
										<thead>
											<tr>
												<th>SO NUMBER</th>
												<th>ITEM NUMBER</th>
												<th>ITEM TYPE</th>
												<th>CUSTOMER NAME</th>
												<th>PROJECT NAME</th>
												<th>PANEL DESCRIPTION</th>
												<th>PRODUCT LINE</th>
												<th>QTY</th>
												<th>FPFT NUMBER</th>
												<th>FPFT DATE</th>
												<th>ACTION</th>
											</tr>
										</thead>
										<tbody id="results">
											<?php
											$i = 0;
											$total = 0;
											$sql = "
													SELECT 
														mf.*,
														s.`cust_name`,
														s.`prject_name`,
														i.`panel_desc`,
														i.`prod_line` ,
														cl.`category_name`
													FROM
														mer_fpft mf 
													LEFT JOIN so_number s 
														ON mf.`so_number` = s.`so_number` 
													LEFT JOIN item i 
														ON mf.`so_number` = i.`so_number` 
														AND mf.`item_number` = i.`item_number` 
													LEFT JOIN merchandising_task mt 
														ON mf.`so_number` = mt.`so_number` 
														AND mf.`item_number` = mt.`item_number` 
													LEFT JOIN category_lvl cl
														ON mt.`Category_Id` = cl.`categoryID`  
													WHERE mf.`fpft_status` = 'pending' 
														AND s.`status` = 'pending' 
														AND i.`status` = 'pending' 
														AND mt.`Department_Id` = 4
											
							   					";
											$query = $con->query($sql);
											if ($query->num_rows > 0) {
												while ($row = mysqli_fetch_assoc($query)) {
											?>
													<tr>
														<td><?php echo $row['so_number'] ?></td>
														<td><?php echo $row['item_number'] ?></td>
														<td><?php echo $row['category_name'] ?></td>

														<td><?php echo $row['cust_name'] ?></td>
														<td><?php echo $row['prject_name'] ?></td>

														<td><?php echo $row['panel_desc'] ?></td>
														<td><?php echo $row['prod_line'] ?></td>
														<td><?php echo $row['qty'] ?></td>
														<td><?php echo $row['fpft_number'] ?></td>
														<td><?php echo $row['fpft_date'] ?></td>
														<td><button class="btn btn-danger btn-del" data-delfpft="<?php echo $row['id'] ?>"><i class="icon icon-trash"></i></button><button class="btn btn btn-edit" data-editfpft="<?php echo $row['id'] ?>"><i class="icon icon-pencil"></i></button></td>
													</tr>
											<?php

													$i++;
												}
											}
											?>
										</tbody>
									</table>
								</div>
								<!-- Modal -->

							</div>
						</div>

					</div>

				</div>

			</div>
		</div>



		<!--end-main-container-part-->

		<!--Footer-part-->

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
			function deleteT(id) {
				var conf = confirm("Are you sure you want to delete this?");
				if (conf) {
					$.ajax({
						type: 'post',
						url: 'process/merchandising.php',
						data: {
							id: id,
							process: 3
						},
						success: function(data) {
							alert("Successfully Deleted");
							location.reload(true);
						}

					})
				}
			}
			$(document).ready(function() {
				var table = $('#mytable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});


				$('#btn_update').click(function() {
					var fpft_num = $('#fpft_num').val()
					var fpft_id = $('#fpft_id').val();
					var fpft_date = $('#fpft_date').val()



					if ($('#fpft_id').val() == "") {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please select item!",
						});
					} else if (fpft_num == "") {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please add FPFT number!",
						});
					} else if (fpft_date == "") {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please add FPFT date!",
						});
					} else {
						Swal.fire({
							title: "Are you sure?",
							text: "You won't be able to revert this!",
							icon: "warning",
							showCancelButton: true,
							confirmButtonColor: "#3085d6",
							cancelButtonColor: "#d33",
							confirmButtonText: "Yes, delete it!"
						}).then((result) => {
							if (result.isConfirmed) {
								$.ajax({
									type: 'post',
									url: 'process/merchandising.php',
									data: {
										process: 2,
										fpft_num: fpft_num,
										fpft_date: fpft_date,
										fpft_id: fpft_id
									},
									success: function(data) {
										Swal.fire({
											title: "Deleted!",
											text: "Your file has been deleted.",
											icon: "success"
										});
										location.reload(true);
										console.log(data)

									},
									beforeSend: function() {
										//$('#btn_update').attr('disabled', 'disabled');
										//$('#btn_update').html('Loading......');
									}
								})
							}

						});

					}

				})

				$('.btn-edit').click(function() {
					var editid = $(this)

					$('#fpft_id').val(editid.data('editfpft'))
					$('#fpft_num').val(editid.closest('tr').children().eq(8).html())
					$('#fpft_date').val(editid.closest('tr').children().eq(9).html())
				})
				$('.btn-del').click(function() {
					var delid = $(this)
					//alert(delid.data('delfpft'))
					//delid.closest('tr').remove();.
					Swal.fire({
						title: "Are you sure?",
						text: "You won't be able to revert this!",
						icon: "warning",
						showCancelButton: true,
						confirmButtonColor: "#3085d6",
						cancelButtonColor: "#d33",
						confirmButtonText: "Yes, delete it!"
					}).then((result) => {
						if (result.isConfirmed) {
							$.ajax({
								type: 'post',
								url: 'process/merchandising.php',
								data: {

									delid: delid.data('delfpft'),
									process: 3
								},
								success: function(data) {
									Swal.fire({
										title: "Success!",
										text: "Successfully Updated",
										icon: "success"
									})
									location.reload(true);

								},
								beforeSend: function() {
									$('#btn_save').attr('disabled', 'disabled');
									$('#btn_save').html('Loading......');
								}
							})
						}

					});
				})
				$('#pendingtable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
				$('#btn_save').click(function() {
					var myCheckboxes = new Array();
					var fpft_num = $('#fpft_num').val();
					var fpft_date = $('#fpft_date').val();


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
					// Parse the dates
					var todayDate = new Date(formattedToday);
					var selectedDate = new Date(fpft_date);


					table.$("input:checked").each(function() {
						myCheckboxes.push({
							so_number: $(this).closest('tr').children().eq(1).html(),
							item_num: $(this).closest('tr').children().eq(2).html(),
							qty: $(this).closest('tr').children().eq(8).html(),
						});
					});
					if (fpft_num == '') {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please add FPFT number!",
						});
					} else if (fpft_date == '') {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please add FPFT date!",
						});
					}else if (selectedDate > todayDate) {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Invalid Date!",
						});
					} else if (myCheckboxes.length <= 0) {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please select item number!",
						});
					} else {
						Swal.fire({
							title: "Are you sure?",
							text: "You won't be able to revert this!",
							icon: "warning",
							showCancelButton: true,
							confirmButtonColor: "#3085d6",
							cancelButtonColor: "#d33",
							confirmButtonText: "Yes"
						}).then((result) => {
							if (result.isConfirmed) {
								console.log(myCheckboxes)
								$.ajax({
									type: 'post',
									url: 'process/merchandising.php',
									data: {
										myCheckboxes: myCheckboxes,
										fpft_num: fpft_num,
										fpft_date: fpft_date,
										process: 1
									},
									success: function(data) {
										Swal.fire({
											title: "Success!",
											text: "Successfully Submitted",
											icon: "success"
										})
										location.reload(true);
										$('#btn_save').removeAttr('disabled');
										$('#btn_save').html('Save');
									},
									beforeSend: function() {
										$('#btn_save').attr('disabled', 'disabled');
										$('#btn_save').html('Loading......');
									}
								})

							}
						});
						/*var c = confirm('Confirm ?');
						if (c == true) {
							console.log(myCheckboxes)
							$.ajax({
								type: 'post',
								url: 'process/merchandising.php',
								data: {
									myCheckboxes: myCheckboxes,
									mis_num: mis_num,
									mis_date: mis_date,
									process: 1
								},
								success: function(data) {
									alert("Successfully Updated!");
									location.reload(true);
									$('#btn_save').removeAttr('disabled');
									$('#btn_save').html('Save');
								},
								beforeSend: function() {
									$('#btn_save').attr('disabled', 'disabled');
									$('#btn_save').html('Loading......');
								}
							})
						}*/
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