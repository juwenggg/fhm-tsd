<?php
session_start();
include("../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
	include("include/cookie.php");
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
		<div id="content">
			<div id="content-header">
				<?php include("include/home.php") ?>
			</div>
			<div class="container-fluid">
				<h5>List for BOM</h5>
				<div class="row-fluid">
					<div class="span6">
						<div class="widget-box">

							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>List Of Sales Order</h5>

							</div>
							<div class="widget-content">
								<form action="" method="post" class="form-horizontal">
									<div class="control-group">
										<label class="control-label">SELECT SO NUMBER :</label>
										<div class="controls">
											<select name="so_number" id="so_number" class="span3">
												<option value="">----------------------------------</option>

												<?php
												$sql_getSo = "
															Select 
																i.so_number 
															from
																item i 
																LEFT JOIN so_number s 
																ON i.so_number = s.so_number 
															WHERE i.is_bomUpload = 'no' 
																and s.status = 'pending' 
																and i.status = 'pending' 
																and i.`item_type` is null 
															GROUP BY i.so_number 
												
														";
												$result = mysqli_query($con, $sql_getSo);
												if (mysqli_num_rows($result) > 0) {
													while ($row = mysqli_fetch_assoc($result)) {
														$_SESSION['so_num'] = $row['so_number'];
												?>
														<option value="<?php echo $_SESSION['so_num']; ?>"><?php echo $row['so_number']; ?></option>
												<?php
													}
												}
												?>
											</select>
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">PROJECT NAME</label>
										<div class="controls">
											<span class="add-on bg_lg"></span><input type="text" id="project_name" name="project_name" readonly />
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">CUSTOMER NAME</label>
										<div class="controls">
											<span class="add-on bg_lg"></span><input type="text" id="cust_name" name="cust_name" readonly />
										</div>
									</div>

									<div class="form-actions">
										<button type="button" id="btn_submit" name="btn_submit" class="btn btn-success" disabled>SUBMIT</button>
									</div>
									<p id="errorlogs"></p>
								</form>
							</div>
						</div>
					</div>
					<div class="span6">
						<div class="widget-box">

							<div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
								<h5>EDIT BOM UPLOADED</h5>

							</div>
							<div class="widget-content">
								<form action="" method="post" class="form-horizontal">
									<div class="control-group">
										<label class="control-label">SELECT SO NUMBER :</label>
										<div class="controls">
											<select name="so_number" id="so_number_edit" class="span3">
												<option value="">----------------------------------</option>

												<?php
												$sql_getSo = "
															Select 
																i.so_number 
															from
																item i 
																LEFT JOIN so_number s 
																ON i.so_number = s.so_number 
															WHERE i.is_bomUpload = 'yes' 
																and s.status = 'pending' 
																and i.`status` = 'pending' 
																and i.`item_type` is null 
															GROUP BY i.so_number 
													
												
												
															";
												$result = mysqli_query($con, $sql_getSo);
												if (mysqli_num_rows($result) > 0) {
													while ($row = mysqli_fetch_assoc($result)) {
														$_SESSION['so_num'] = $row['so_number'];
												?>
														<option value="<?php echo $_SESSION['so_num']; ?>"><?php echo $row['so_number']; ?></option>
												<?php
													}
												}
												?>
											</select>
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">PROJECT NAME</label>
										<div class="controls">
											<span class="add-on bg_lg"></span><input type="text" id="project_name_edit" readonly />
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">CUSTOMER NAME</label>
										<div class="controls">
											<span class="add-on bg_lg"></span><input type="text" id="cust_name_edit" readonly />
										</div>
									</div>
									<div class="control-group">
										<label class="control-label">SELECT FILE</label>
										<div class="controls">
											<span class="add-on bg_lg"></span><input type="file" id="pdf_file_edit" name="pdf_file_edit">
										</div>
									</div>
									<div class="form-actions">
										<button type="button" id="btn_update" class="btn btn-info">UPDATE BOM FILE</button>
									</div>
									<p id="errorlogs"></p>
								</form>
							</div>
						</div>
					</div>
				</div>
				<div class="row-fluid">
					<div class="span12">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
								<h5>LIST OF ITEMS</h5>
							</div>
							<div class="widget-content nopadding">
								<table class="table table-bordered table-striped">
									<thead>
										<tr>
											<th></th>
											<th>ITEM NUMBER</th>
											<th>QUANTITY</th>
											<th>SECTION</th>
											<th>LCF</th>
											<th>IUM</th>
											<th>PANEL DESCRIPTION</th>
											<th>PRODUCT LINE</th>
											<th>DATE SUBMITTED</th>
											<th>VIEW FILE</th>
										</tr>
									</thead>

									<tbody id="results">
										<tr>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
											<td></td>
										</tr>
									</tbody>
								</table>


							</div>
							<table>

								<tr>
									<td></td>
									<td id="pdf">Upload PDF File
										<input type="file" id="pdf_file" name="pdf_file">
									</td>

								</tr>
							</table>

						</div>

						<input type="hidden" id="user" value="<?php echo $_SESSION['id']; ?>">
						<input type="button" name="btn_sub" id="btn_sub" class="btn btn-primary" value="SUBMIT">
						<input type="button" name="btn" id="btn" value="SELECT ALL">
						<input type="button" name="btn_des" id="btn_des" value="DESELECT ALL">


						<!---modal-->


					</div>
				</div>
			</div>
		</div>
		</div>
		<!--End-breadcrumbs-->
		<hr />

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

		<script>
			$(document).ready(function() {

				$('#btn').click(function() {
					$('input:checkbox').attr('checked', 'checked');
				})
				$('#btn_des').click(function() {
					$('input:checkbox').removeAttr('checked', 'checked');
				})


				$('#btn_sub').click(function() {
					var user = $('#user').val();
					sonum = $("#so_number").val();
					var pdf_file = $('#pdf_file').val();
					var myCheckboxes = new Array();
					$("input:checked").each(function() {
						myCheckboxes.push(($(this).val()));
					});
					if (pdf_file == 0 || pdf_file == '') {
						alert("File should not be empty!");
					} else if (!$('input:checkbox').is(':checked')) {
						alert("File should not be empty!");
					} else {
						$.ajax({
							url: 'process/uploadBom.php',
							type: "POST",
							cache: false,
							data: {
								sonum: sonum,
								'myCheckboxes[]': myCheckboxes
							},
							success: function(data) {
								if (data.charAt(0) == 1) {
									var file_data = $('#pdf_file').prop('files')[0];
									var form_data = new FormData();
									form_data.append('file', file_data);
									form_data.append('sonum', sonum);
									form_data.append('user', user);
									$.ajax({
										url: 'process/updateBom.php',
										type: "POST",
										contentType: false,
										processData: false,
										cache: false,
										data: form_data,
										success: function(data) {
											if (data == 1) {
												alert('Successfully Submitted!');
												location.reload(true);
												$("#so_number").change();
												$("input:checked").closest('tr').remove();
											} else {
												alert(data);
											}
										},
										beforeSend: function() {
											$('#btn_sub').attr('disabled', 'disabled');
											$('#btn_sub').val("Loading....")
										}
									});
								} else {
									alert(data);
								}
								//alert(data);
							},
							beforeSend: function() {
								$('#btn_sub').attr('disabled', 'disabled');
								$('#btn_sub').val("Loading....")
							}
						});
					}

				})
				$("#so_number").change(function() {
					sonum = $("#so_number").val();
					$('#btn_submit').removeAttr('disabled', 'disabled');
					$('#btn_sub').removeAttr('disabled', 'disabled');
					$('#btn_update').attr('disabled', 'disabled');
					$('#results').html("");
					$.ajax({
						type: "POST",
						url: "process/selectProject.php",
						data: {
							sonum: sonum
						},
						dataType: "json",
						success: function(data) {
							$('#project_name').val(data.project);
							$('#cust_name').val(data.customer);
						}
					})

				})
				$('#btn_submit').click(function() {
					sonum = $("#so_number").val();
					$.ajax({
						type: "POST",
						url: "process/itemForBom.php",
						data: {
							sonum: sonum
						},
						success: function(data) {
							if (data) {
								$('#results').html(data);
							} else {
								alert("No Pending!");
							}
						}
					})
				})
				$("#so_number_edit").change(function() {
					sonum = $("#so_number_edit").val();
					$('#btn_sub').attr('disabled', 'disabled');
					$('#btn_update').removeAttr('disabled', 'disabled');
					$.ajax({
						type: "POST",
						url: "process/selectProject.php",
						data: {
							sonum: sonum
						},
						dataType: "json",
						success: function(data) {
							$('#project_name_edit').val(data.project);
							$('#cust_name_edit').val(data.customer);
						}
					})
				})
				$("#so_number_edit").change(function() {
					var so_number = $("#so_number_edit").val();
					$('#btn_update').removeAttr('disabled', 'disabled');
					$('#btn_sub').attr('disabled', 'disabled');
					$('#results').html("")
					$.ajax({
						type: "POST",
						url: "bom_details.php",
						data: {
							so_number: so_number
						},
						success: function(data) {
							if (data == 0) {} else {
								$('#results').html("");
								$('#results').append(data);
							}

						}
					})

				})
				$('#btn_update').click(function(e) {
					var so_number_edit = $('#so_number_edit').val();
					var pdf_file_edit = $('#pdf_file_edit').val().split('.').pop().toLowerCase();
					var myCheckboxes = new Array();

					$("input:checked").each(function() {
						myCheckboxes.push(($(this).val()));
					});
					if (so_number_edit == "") {
						alert("Please select so number!");
					} else if ($.inArray(pdf_file_edit, ['pdf']) == -1) {
						alert("Invalid file");
					} else if (!$('input:checkbox').is(':checked')) {
						alert("Please select item!");
					} else {
						var c = confirm("Confirm ?")
						if (c == true) {
							$.ajax({
								url: 'process/update_bom.php',
								type: "POST",
								cache: false,
								data: {
									so_number_edit: so_number_edit,
									'myCheckboxes[]': myCheckboxes
								},
								success: function(data) {
									if (data.charAt(0) == 1) {
										var file_data = $('#pdf_file_edit').prop('files')[0];
										var form_data = new FormData();
										form_data.append('file', file_data);
										form_data.append('so_number_edit', so_number_edit);
										$.ajax({
											url: 'process/update_bom_file.php',
											type: "POST",
											contentType: false,
											processData: false,
											cache: false,
											data: form_data,
											success: function(data) {
												alert('Successfully Submitted!');
												$('#so_number_edit').change();
												$('#btn_update').removeAttr('disabled', 'disabled');
												$('#btn_update').html("UPDATE BOM FILE")
												$("input:checked").closest('tr').remove();
											},
											beforeSend: function() {
												$('#btn_update').attr('disabled', 'disabled');
												$('#btn_update').html("Loading.....")
											}
										});
									} else {
										alert(data);
									}
								},
								beforeSend: function() {

									//$('#btn_update').attr('disabled','disabled');
									//$('#btn_update').val("Loading.....")
								}
							});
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