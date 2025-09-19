<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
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

				<?php include("include/home.php") ?>
			</div>
			<!--End-breadcrumbs-->

			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span6">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
								<h5>QA FOR TESTING</h5>
							</div>
							<div class="widget-content">
								<form id="qaform" class="form-horizontal">

									<div class="control-group">
										<label class="control-label">Person In Charge</label>
										<div class="controls">
											<input type="text" class="span12 req" id="pic" name="pic" />
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">Transaction Date</label>
										<div class="controls">
											<input type="date" class="span12 req" id="trans_date" name="trans_date" />
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">STATUS</label>
										<div class="controls">
											<select id="sel_status" name="sel_status">
												<option value="good">Good</option>
												<option value="defective">With Issue</option>
											</select>
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">Remarks</label>
										<div class="controls">
											<textarea class="span11" id="remarks" name="remarks"></textarea>
										</div>
									</div>
									<div class="form-actions">
										<button type="button" id="btn_save" class="btn btn-success span12">Save</button>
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
									<li class="active"><a data-toggle="tab" href="#tab1">FOR TESTING / QA</a></li>
									<li><a data-toggle="tab" href="#tab2">TRANSACTION</a></li>
									<li><a data-toggle="tab" href="#tab3">PENDING FOR DR</a></li>
								</ul>
							</div>

							<div class="widget-content tab-content">
								<div id="tab1" class="tab-pane active">
									<div class="table-responsive">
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
													<th style="background-color:#2ecc71;color:white">FPFT NUMBER</th>
													<th style="background-color:#2ecc71;color:white">FPFT DATE</th>
													<th style="background-color:#2ecc71;color:white">FPFT QTY</th>
													<th>INPUT</th>
													<th>TRANSACTION</th>
													<th>ALLOCATED</th>
												</tr>
											</thead>
											<tbody id="results">
												<?php
												/*old where -> WHERE mt.`Department_Id` = 5
														AND mt.`Status_Start_Date` != '0000-00-00'
														AND mt.`Status` != 'Completed'   */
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
															i.`panel_desc`,
															cl.`category_name`,
															IFNULL(qa.qa_qty, 0) AS qa_qty_finished,
															mf.fpft_number,
															mf.fpft_date,
															IFNULL(mf.fpft_qty, 0) AS fpft_qty 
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
														LEFT JOIN 
															(SELECT 
															mq.`so_number`,
															mq.`item_number`,
															SUM(mq.qty) AS qa_qty 
															FROM
															mer_qa mq 
															WHERE mq.qa_status = 'good' 
															GROUP BY mq.`so_number`,
															mq.`item_number`) qa 
															ON mt.`so_number` = qa.so_number 
															AND mt.`item_number` = qa.item_number 
														LEFT JOIN 
															(SELECT 
															mf.`so_number`,
															mf.`item_number`,
															mf.`fpft_status`,
															SUM(mf.qty) AS fpft_qty,
															mf.fpft_date,
															mf.fpft_number 
															FROM
															mer_fpft mf 
															GROUP BY mf.`so_number`,
															mf.`item_number`) mf 
															ON mt.`so_number` = mf.so_number 
															AND mt.`item_number` = mf.item_number 
															WHERE mt.`Department_Id` = 4
															AND mt.`Status` = 'Completed' AND mf.`fpft_status` != 'completed'
																																
							   ";
												$query = mysqli_query($con, $sql);
												$count = mysqli_num_rows($query);
												if ($count != 0) {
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
															<td><?php echo $row['fpft_number'] ?></td>
															<td><?php echo $row['fpft_date'] ?></td>
															<td><?php echo $row['fpft_qty'] ?></td>
															<td><input type="number" class="span12" min=0 oninput="validity.valid||(value='');" onkeypress="return event.charCode>=48 && event.charCode<=57" /></td>
															<td><button class="btn_transact"><i class="icon icon-eye-open"></i></button></td>
															<td><?php echo $row['qa_qty_finished'] ?></td>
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
								<div id="tab3" class="tab-pane">
									<table id="qatable" class="table table-bordered">
										<thead>
											<tr>
												<th></th>
												<th>SO NUMBER</th>
												<th>ITEM NUMBER</th>
												<th>CUSTOMER NAME</th>
												<th>PROJECT NAME</th>
												<th>PANEL DESCRIPTION</th>
												<th>PRODUCT LINE</th>
												<th style="background-color:#2ecc71;color:white">QA IN CHARGE</th>
												<th style="background-color:#2ecc71;color:white">QA DATE</th>
												<th style="background-color:#2ecc71;color:white">QA QTY</th>
												<th>ACTION</th>
											</tr>
										</thead>
										</tbody>
										<?php
										$sql_tested = "
																SELECT 
																	mq.`so_number`,
																	mq.`item_number`,
																	mq.`qa_by`,
																	mq.`qa_date`,
																	SUM(mq.`qty`) as total_tested,
																	s.`so_date`,
																	s.`cust_name`,
																	s.`prject_name`,
																	i.`qty`,
																	i.`prod_line`,
																	i.`panel_desc` 
																FROM
																	mer_qa mq 
																	LEFT JOIN so_number s 
																	ON mq.`so_number` = s.`so_number` 
																	LEFT JOIN item i 
																	ON mq.`so_number` = i.`so_number` 
																	AND mq.`item_number` = i.`item_number` 
																where mq.`dr_status` = 'pending' 
																group by mq.`so_number`,
																	mq.`item_number` 
												
															  ";
										$query_tested = $con->query($sql_tested);
										if ($query_tested->num_rows > 0) {
											while ($row = $query_tested->fetch_assoc()) { ?>
												<tr>
													<td></td>
													<td><?php echo $row['so_number'] ?></td>
													<td><?php echo $row['item_number'] ?></td>
													<td><?php echo $row['cust_name'] ?></td>
													<td><?php echo $row['prject_name'] ?></td>
													<td><?php echo $row['panel_desc'] ?></td>
													<td><?php echo $row['prod_line'] ?></td>
													<td><?php echo ucfirst($row['qa_by']); ?></td>
													<td><?php echo $row['qa_date'] ?></td>
													<td><?php echo $row['total_tested'] ?></td>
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
						</div>
					</div>
				</div>

			</div>






		</div>
		</div>

		<!--End-breadcrumbs-->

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
			function transaction(sonumber, itemnumber) {
				$.ajax({
					type: 'post',
					url: 'process/merchandising.php',
					data: {
						sonumber: sonumber,
						itemnumber: itemnumber,
						process: 2
					},
					success: function(data) {
						$('#tlist').html(data);
					},
					beforeSend: function() {
						$('#tlist').html("Loading...");
					}
				})
			}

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



				$('.btn_transact').click(function() {
					var so_number = $(this).closest('tr').children().eq(1).html()
					var item_number = $(this).closest('tr').children().eq(2).html()
					$(".nav-tabs li").removeClass("active");

					$('.tab-pane').removeClass("active");
					$(".nav-tabs li:nth-child(2)").addClass("active");
					$("#tab2").addClass("active");



					$('#tab2').load("transaction.php?so_number=" + so_number + "&item_number=" + item_number);
				})

				var table = $('#mytable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});

				$('#qatable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});


				$('#sel_status').change(function() { // Listen for changes in the select element
					var selectedOption = $(this).val(); // Get the value of the selected option

					if (selectedOption === 'defective') {
						$('#remarks').addClass('req'); // Add the "req" class to the "Transaction Date" input
					} else {
						$('#remarks').removeClass('req'); // Remove the "req" class if option is not "defective"
					}
				});

				$('#btn_save').click(function() {
					var myCheckboxes = new Array();
					var allFilled = false;
					var hasError = false;
					var errors = "";
					$('.req').each(function() { // Loop through all elements with class "req"
						if ($(this).val() == '') { // Check if the value is empty
							allFilled = true; // If empty, set the flag to false
						}

					});
					table.$("input:checked").each(function() {

						var inputQty = parseInt($(this).closest('tr').children().eq(11).find('input').val());
						var allocated = parseInt($(this).closest('tr').children().eq(13).html());
						var fpftqty = parseInt($(this).closest('tr').children().eq(10).html())

						var total = allocated + inputQty;
						if ($(this).closest('tr').children().eq(11).find('input').val() == "") {

							errors += "Please add qty!" + '\n'
							hasError = true;
							$(this).closest('tr').children().eq(11).find('input').css('background-color', 'red');
						} else if (total > fpftqty) {

							errors += "The total quantity is over versus the item quantity!" + '\n'
							hasError = true;
							$(this).closest('tr').children().eq(11).find('input').css('background-color', 'red');
						} else {
							$(this).closest('tr').children().eq(11).find('input').css('background-color', '');
							myCheckboxes.push({
								so_number: $(this).closest('tr').children().eq(1).html(),
								item_num: $(this).closest('tr').children().eq(2).html(),
								input_qty: $(this).closest('tr').children().eq(11).find('input').val()
							})
						}





					});

					if (allFilled) {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please complete the form!!",
						});
					} else if (hasError) {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: errors,
						});
					} else if (myCheckboxes.length <= 0) {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Please add an item!",
						});
					} else {
						var formData = new FormData($('#qaform')[0]);
						var process = 1;
						var itemArr = JSON.stringify(myCheckboxes);
						formData.append("itemArr", itemArr);
						formData.append("process", process);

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
									processData: false,
									contentType: false,
									data: formData,
									cache: false,
									success: function(data) {
										console.log(data)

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

						});//swal part
					}//else part



					/*if (pic == '' || fpft_date == '' || sel_status == '') {
						alert('Please complete the form!');
					} else if (myCheckboxes.length <= 0) {
						alert('Please select item!');
					} else {

						var c = confirm('Confirm ?');
						if (c == true) {
							$.ajax({
								type: 'post',
								url: 'process/merchandising.php',
								data: {
									myCheckboxes: myCheckboxes,
									pic: pic,
									fpft_date: fpft_date,
									sel_status: sel_status,
									defective_report: defective_report,
									process: 1
								},
								cache: false,
								success: function(data) {
									alert("Successfully Updated!");
									location.reload(true);
								},
								beforeSend: function() {
									$('#btn_save').attr('disabled', 'disabled');
									$('#btn_save').html('Loading......');
								}
							})
						}
					}*/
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