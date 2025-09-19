<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "delivery") {
	date_default_timezone_set("Asia/Manila");
	$today = date("Y-m-d");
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
		<link rel="stylesheet" href="css/fullcalendar.css" />
		<link href='css/fullcalendar.min.css' rel='stylesheet' />
		<link href='css/fullcalendar.print.min.css' rel='stylesheet' media='print' />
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
								<h5>DELIVERY SCHEDULE LIST</h5>
							</div>
							<div class="widget-content">
								<div id="fullcalendar"></div>
							</div>
						</div>

					</div>
					<div class="span6">
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
								<h5>LIST OF SCHEDULE</h5>
							</div>
							<div class="widget-content" style="overflow-x:auto; margin-right:15px">
								<table id="mytable" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th>DR NUMBER</th>
											<th>DELIVERY DATE</th>
											<th>QTY</th>
										</tr>
									</thead>
									<tbody id="tlist">
									<tbody>
								</table>

							</div>
						</div>
						<div class="widget-box">
							<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
								<h5>DR LIST</h5>
							</div>
							<div class="widget-content" style="overflow-x:auto; margin-right:15px">
								<table class="table table-bordered table-striped">
									<thead>
										<tr>
											<th>DR NUMBER</th>
											<th>DELIVERY DATE</th>
											<th>SO NUMBER</th>
											<th>ITEM NUMBER</th>
											<th>QTY</th>
										</tr>
									</thead>
									<tbody id="drbody">
									<tbody>
								</table>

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
		<script src='js/moment.min.js'></script>
		<script src='js/fullcalendar.min.js'></script>
		<script>
			function getMonthNumber(month) {
				switch (month) {
					case 'January':
						return 1;
						break;
					case 'February':
						return 2;
						break;
					case 'March':
						return 3;
						break;
					case 'April':
						return 4;
						break;
					case 'May':
						return 5;
						break;
					case 'June':
						return 6;
						break;
					case 'July':
						return 7;
						break;
					case 'August':
						return 8;
						break;
					case 'September':
						return 9;
						break;
					case 'October':
						return 10;
						break;
					case 'November':
						return 11;
						break;
					case 'December':
						return 12;
						break;
				}
			}

			// Prepare the dates
			var date = new Date();
			var d = date.getDate();
			var m = date.getMonth();
			var y = date.getFullYear();

			$('#fullcalendar').fullCalendar({
				header: {
					left: 'prev,next',
					center: 'title',
				},
				editable: true,
				eventLimit: true, // allow "more" link when too many events
				selectable: true,
				selectHelper: true,
				viewRender: function(view, element) {
					$mo = view.title.valueOf().split(" ")
					var month = getMonthNumber($mo[0]);
					var year = $mo[1];

					$.ajax({
						type: 'post',
						url: 'process/merchandising.php',
						data: {
							month: month,
							year: year,
							process: 7
						},
						success: function(data) {
							$('#tlist').html(data);
							table.destroy();
							table = $('#mytable').dataTable({
								"bJQueryUI": true,
								"sPaginationType": "full_numbers",
								"sDom": '<""l>t<"F"fp>'
							});
						}
					})
				},
				events: [

					<?php
					$sql = "
					SELECT 
						  md.* 
						FROM
						  merchandising_dr md 
						where md.`is_delivered` = 0   
					GROUP BY md.dr_number	
				";
					$query = mysqli_query($con, $sql);
					$count = mysqli_num_rows($query);
					if ($count != 0) {
						while ($row = mysqli_fetch_assoc($query)) {

					?> {
								id: '<?php echo $row['merchandising_drid']; ?>',
								title: '<?php echo 'DR NUMBER : ' . $row['dr_number']; ?>',
								start: '<?php echo $row['delivery_date']; ?>',
								color: '<?php
										$td = strtotime($today);
										$dd = strtotime($row['delivery_date']);
										if ($td > $dd) {
											echo '#ff636f';
										} else {
											echo '#3498db';
										}
										?>',
							},
					<?php
						}
					}
					?>

				]
			});

			function drlist(drnumber) {
				$.ajax({
					type: 'post',
					url: 'process/merchandising.php',
					data: {
						drnumber: drnumber,
						process: 8
					},
					success: function(data) {
						$('#drbody').html(data);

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
					var myCheckboxes = new Array();

					var ddate = $('#ddate').val();
					table.$("input:checked").each(function() {
						myCheckboxes.push({
							so_number: $(this).closest('tr').children().eq(1).html(),
							item_num: $(this).closest('tr').children().eq(4).html(),
							monumber: $(this).val()
						});
					});
					if (ddate == '') {
						alert('Please select date!');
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
									ddate: ddate,
									process: 2
								},
								cache: false,
								success: function(data) {
									alert('Successfully UpdateD!')
									location.reload(true);
								},
								beforeSend: function() {
									$('#btn_save').attr('disabled', 'disabled');
									$('#btn_save').html('Loading......');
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