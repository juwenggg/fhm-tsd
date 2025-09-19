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
					<div class="span6">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
								<h5>FOR DELIVERY</h5>
							</div>
							<div class="widget-content">
								<form id="dr_form">
									<div class="control-group">
										<label class="control-label">Delivery Date</label>
										<div class="controls">
											<input type="date" name="ddate" id="ddate" class="span12 req">
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">DR NUMBER</label>
										<div class="controls">
											<input type="text" name="drnum" id="drnum" class="span12 req">
										</div>
									</div>
									<div class="form-actions">
										<button type="button" id="btn_save" class="btn btn-success">Confirm</button>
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
									<li class="active"><a data-toggle="tab" href="#tab1">MERCHANDISING LIST FOR SCHEDULE AND DR</a></li>
									<li><a data-toggle="tab" href="#tab2">TRANSACTION</a></li>
									<li><a data-toggle="tab" href="#tab3">FOR ACCTG DR APPROVAL</a></li>
								</ul>
							</div>
							<div class="widget-content tab-content" style="overflow-x:auto; margin-right:15px">
								<div id="tab1" class="tab-pane active">
									<div class="table-responsive">
										<table id="mytable" class="table table-bordered table-striped">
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
													<th style="background-color:#2ecc71;color:white">QA QTY</th>
													<th style="background-color:#2ecc71;color:white">QA DATE</th>
													<th>DR QTY</th>
													<th>DR QTY COMPLETED</th>
													<th>ACTION</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$sql = "
													SELECT 
														mt.`so_number`,
														mt.`item_number`,
														mt.`Status_Start_Date`,
														d.`Dept_Name`,
														s.`so_date`,
														s.`cust_name`,
														s.`prject_name`,
														cl.`category_name`,
														i.`qty`,
														i.`prod_line`,
														i.`panel_desc`,
														mq.total_qa,
														mq.qa_date,
														IFNULL(mdr.total_dr, 0) as total_dr 
													FROM
														merchandising_task mt 
														left join department d 
														on mt.`Department_Id` = d.`Dept_id` 
														LEFT JOIN so_number s 
														ON mt.`so_number` = s.`so_number` 
														LEFT JOIN item i 
														ON mt.`so_number` = i.`so_number` 
														AND mt.`item_number` = i.`item_number` 
														LEFT JOIN category_lvl cl 
														ON mt.`Category_Id` = cl.`categoryID` 
														left join 
														(SELECT 
															mq.`so_number`,
															mq.`item_number`,
															sum(mq.`qty`) as total_qa ,
															MIN(mq.`qa_date`) as qa_date
														FROM
															mer_qa mq 
														GROUP BY mq.`so_number`,
															mq.`item_number`) mq 
														on mt.`so_number` = mq.so_number 
														and mt.`item_number` = mq.item_number 
														LEFT JOIN 
														(SELECT 
															md.`so_number`,
															md.`item_number`,
															sum(md.`qty`) as total_dr 
														FROM
															merchandising_dr md 
														group by md.`so_number`,
															md.`item_number`) mdr 
														on mt.`so_number` = mdr.so_number 
														and mt.`item_number` = mdr.item_number 
													where mt.`Department_Id` = 6 
														and mt.`Status_Start_Date` != '0000-00-00' 
														and mt.`Status` != 'Completed' 
										";
												$result = $con->query($sql);
												$count = mysqli_num_rows($result);
												if ($result->num_rows > 0) {
													while ($row = $result->fetch_assoc()) {
														if ($row['total_qa'] != $row['total_dr']) {
												?>
															<tr>
																<td><input type="checkbox"></td>
																<td><?php echo $row['so_number'] ?></td>
																<td><?php echo $row['item_number'] ?></td>
																<td><?php echo $row['qty'] ?></td>
																<td><?php echo $row['category_name'] ?></td>
																<td><?php echo $row['cust_name'] ?></td>
																<td><?php echo $row['prject_name'] ?></td>
																<td><?php echo $row['panel_desc'] ?></td>
																<td><?php echo $row['prod_line'] ?></td>
																<td style="background-color:#2ecc71;color:white"><?php echo $row['total_qa']; ?></td>
																<td style="background-color:#2ecc71;color:white"><?php echo $row['qa_date']; ?></td>

																<td><input type="number" id="" class="span12" /></td>
																<td><?php echo $row['total_dr'] ?></td>
																<td><button class="btn_transact"><i class="icon icon-eye-open"></i></button></td>

															</tr>
												<?php
														}
													}
												}



												?>
											<tbody>
										</table>
									</div>
								</div>
								<div id="tab2" class="tab-pane">
								</div>
								<div id="tab3" class="tab-pane">
									<div class="table-responsive">
										<table id="mytable" class="table table-bordered table-striped">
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
													<th>DR QTY</th>
													<th>DR QTY COMPLETED</th>
													<th>ACTION</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$sql = "
														SELECT 
															md.`so_number`,
															md.`item_number`,
															SUM(md.`qty`) AS dr_qty,
															MAX(md.`delivery_date`) AS delivery_date,
															s.`cust_name`,
															s.`prject_name`,
															i.`qty`,
															i.`panel_desc`,
															i.`prod_line`,
															mt.category_name 
														FROM
															merchandising_dr md 
															LEFT JOIN so_number s 
															ON md.`so_number` = s.`so_number` 
															LEFT JOIN item i 
															ON md.`so_number` = i.`so_number` 
															AND md.`item_number` = i.`item_number` 
															LEFT JOIN 
															(SELECT 
																mt.`so_number`,
																mt.`item_number`,
																cl.`category_name` 
															FROM
																merchandising_task mt 
																LEFT JOIN category_lvl cl 
																ON mt.`Category_Id` = cl.`categoryID` 
															WHERE mt.`Department_Id` = 6 
															GROUP BY mt.`so_number`,
																mt.`item_number`) mt 
															ON md.`so_number` = mt.so_number 
															AND md.`item_number` = mt.item_number 
														WHERE md.`is_acctg_accepted` = 'no' 
															AND s.`status` = 'pending' 
															AND i.`status` = 'pending' 
														GROUP BY md.`so_number`,
															md.`item_number` 
										";
												$result = $con->query($sql);
												$count = mysqli_num_rows($result);
												if ($result->num_rows > 0) {
													while ($row = $result->fetch_assoc()) {
												?>
															<tr>
																<td></td>
																<td><?php echo $row['so_number'] ?></td>
																<td><?php echo $row['item_number'] ?></td>
																<td><?php echo $row['qty'] ?></td>
																<td><?php echo $row['category_name'] ?></td>
																<td><?php echo $row['cust_name'] ?></td>
																<td><?php echo $row['prject_name'] ?></td>
																<td><?php echo $row['panel_desc'] ?></td>
																<td><?php echo $row['prod_line'] ?></td>
																<td style="background-color:#2ecc71;color:white"><?php echo $row['dr_qty']; ?></td>
																<td style="background-color:#2ecc71;color:white"><?php echo $row['delivery_date']; ?></td>

																<td><button class="btn_transact"><i class="icon icon-eye-open"></i></button></td>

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

			
			$(document).ready(function() {
				var table = $('#mytable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});

				$('.btn_transact').click(function() {
					var so_number = $(this).closest('tr').children().eq(1).html()
					var item_number = $(this).closest('tr').children().eq(2).html()
					$(".nav-tabs li").removeClass("active");

					$('.tab-pane').removeClass("active");
					$(".nav-tabs li:nth-child(2)").addClass("active");
					$("#tab2").addClass("active");



					$('#tab2').load("transaction.php?so_number=" + so_number + "&item_number=" + item_number);
				})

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
						var allocated = parseInt($(this).closest('tr').children().eq(12).html());
						var fpftqty = parseInt($(this).closest('tr').children().eq(9).html())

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
						var formData = new FormData($('#dr_form')[0]);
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