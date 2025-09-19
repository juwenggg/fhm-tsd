<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {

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

			.amount {
				background-color: #87d37c;

			}

			.so {
				background-color: #C5EFF7;
			}

			.bill {
				border-radius: 10px;
				padding: 2px;
				margin-left: 9% !important;
				margin-right: 8% !important;
				margin-top: 4% !important;
				letter-spacing: 3px;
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
		<!--main-container-part-->
		<div id="content">
			<!--breadcrumbs-->
			<div id="content-header">

				<?php include("include/home.php") ?>
			</div>
			<!--End-breadcrumbs-->

			<!--Action boxes-->
			<div class="container-fluid">

				<!--End-Action boxes-->

				<div class="row-fluid" style="display: inline-flex;">
					<div class="widget-box span7">
						<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
							<h5>FOR BILLING</h5>
						</div>
						<div class="row-fluid">
							<div class="widget-content">
								<div class="row-fluid">
									<div class="span12">
										<form action="#">
											<div class="control-group">
												<div class="controls">
													<label class="control-label">DATE</label>
													<input type="date" name="date_billed" id="date_billed" placeholder="Date Receive" class="tip-top span12 " data-original-title="Date Billed">
													<label class="control-label">AMOUNT</label>
													<!--dont let comma or negative be inserted-->
													<input type="number" name="amount_num" id="amount_num" min=0 step="0.01" oninput="validity.valid||(value='');" placeholder="AMOUNT" class="tip-top span12 " data-original-title="AMOUNT">
													<label class="control-label">INVOICE</label>
													<input type="text" name="invoice_num" id="invoice_num" placeholder="INVOICE NUMBER" class="tip-top span12 " data-original-title="INVOICE NUMBER">

													<div class="control-group">
														<label class="control-label">Billing Type</label>
														<div class="controls">
															<select id="billtype" name="billtype" class="span12">
																<option value=""></option>
																<option value="proforma">Proforma Billing</option>
																<option value="final">Final Billing</option>
															</select>
														</div>
													</div>



												</div>
											</div>

											<div class="form-actions">
												<input type="button" id="btn_billed" name="btn_billed" class="btn btn-info span10 bill" value="BILLED">
											</div>
										</form>
									</div>

								</div>
							</div>
						</div>
					</div>



				</div>



				<div class="row-fluid">
					<div class="widget-box">
						<div class="widget-content tab-content">
							<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
								<h5>ACCOUNTING LIST</h5>
							</div>
							<ul class="nav nav-tabs">
								<li class="active"><a data-toggle="tab" href="#tab1">SO NUMBER</a></li>
								<li><a data-toggle="tab" href="#tab2">ITEM NUMBERS</a></li>
							</ul>
							<div id="tab1" class="tab-pane active">
								<div class="table table-responsive">
									<table id="mytable1" class="table table-bordered">
								<thead>
											<tr>
												<th></th>
												<th style="background-color:#C5EFF7">SO NUMBER</th>
												<th style="background-color:#C5EFF7">PROJECT NAME</th>
												<th style="background-color:#C5EFF7">CUSTOMER NAME</th>
												<th style="background-color:#C5EFF7">TOTAL QTY</th>
												<th style="background-color:#C5EFF7">TOTAL PRICE</th>
												<th style="background-color:#87d37c;">QTY DELIVERED</th>
												<th style="background-color:#87d37c;">FOR BILLING</th>
												<th style="background-color:#87d37c;">BILLED</th>
												<th style="background-color:#87d37c;">FINAL BILLED</th>
												<th style="background-color:#87d37c;">PROFORMA BILLED</th>
												<th>ITEM NUMBER</th>
											</tr>
										</thead>
										<tbody>
											<?php
											?>
											<?php
											$sql = "
														SELECT 
															s.`so_number`,
															s.cust_name,
															s.prject_name,
															so.so_price,
															so.so_qty,
															dr.item_number,
															dr.dr_total as for_billing,
															dr.total_drqty as dr_qty,
															ifnull(b.final_billed, 0) as final_billed ,
															ifnull(b.proforma_billed, 0) as proforma_billed ,
															ifnull(b.total_billed, 0) as total_billed 
															FROM
															merchandising_dr mdr 
															LEFT JOIN merchandising_task mt 
															ON mdr.so_number = mt.so_number 
															AND mdr.item_number = mt.item_number 
															LEFT JOIN 
															(SELECT 
																i.so_number,
																SUM((i.qty) * (i.unit_price)) AS so_price,
																SUM(i.qty) AS so_qty 
															FROM
																item i 
															WHERE i.item_type = 'm' 
															GROUP BY i.so_number) so 
															ON mdr.so_number = so.so_number 
															LEFT JOIN 
															(SELECT 
																mdr.so_number,
																mdr.item_number,
																SUM(mdr.qty * i.unit_price) AS dr_total,
																sum(mdr.qty) as total_drqty 
															FROM
																merchandising_dr AS mdr 
																JOIN item AS i 
																ON mdr.so_number = i.so_number 
																AND mdr.item_number = i.item_number 
															WHERE i.item_type = 'm' 
																AND mdr.is_delivered = 1 
																AND mdr.is_billed = 0 
																AND i.`status` = 'pending' 
															GROUP BY mdr.so_number) as dr 
															ON mdr.so_number = dr.so_number 
															LEFT JOIN 
															(select 
																mb.`so_number`,
															SUM(IF(mb.`billing_type` = 'final', mb.`amount`,0)) AS final_billed,
															SUM(IF(mb.`billing_type` = 'proforma', mb.`amount`,0)) AS proforma_billed,
															sum(mb.`amount`) as total_billed
															from
																mer_billing mb 

															GROUP BY mb.`so_number`) AS b 
															on mdr.`so_number` = b.so_number 
															LEFT JOIN item i 
															ON mdr.item_number = i.item_number 
															LEFT JOIN so_number s 
															ON mdr.so_number = s.so_number 
															WHERE i.item_type = 'm' 
															AND mdr.is_delivered = 1 
															AND mdr.is_billed = 0 
															AND mt.Status_Start_Date != '0000-00-00' 
															AND mt.Status != 'Completed' 
															AND mt.Department_Id = 7 
															AND i.status = 'pending' 
															AND s.status = 'pending' 
															GROUP BY mdr.so_number 

										";
											$query = $con->query($sql);
											if ($query->num_rows > 0) {
												while ($row = $query->fetch_assoc()) {
											?>
													<tr>
														<td>
															<?php// if ($row['for_billing'] == $row['total_billed']) { ?>

															<?php// } else { ?>
																<!--<div class="controls">
																	<label>
																		<input type="radio" name="radio_items" id="radio_items" />
																	</label>
																</div>-->
															<?php//	} ?>
														</td>
														<td class="so"><?php echo $row['so_number']; //1 
																		?></td>
														<td class="so"><?php echo $row['prject_name']; //2 
																		?></td>
														<td class="so"><?php echo $row['cust_name']; //3
																		?></td>
														<td class="so"><?php echo $row['so_qty']; //total qty 4 
																		?></td>
														<td class="so"><?php echo number_format($row['so_price'], 2); //total price 6 
															?></td>
														<td class="amount"><?php echo $row['dr_qty']; //qty delivered 7
																			?></td>
														<td class="amount"><?php echo number_format($row['for_billing'], 2); //for billing 8

																			?></td>
														<td class="amount"><?php echo number_format($row['total_billed'], 2); //billed 9 
																			?></td>
														<td class="amount"><?php echo number_format($row['final_billed'], 2); // final billed 9 
																			?></td>
														<td class="amount"><?php echo number_format($row['proforma_billed'], 2); //proforma billed 9 
																			?></td>
														<td><button class="btn_item_numbers"><i class="icon icon-eye-open"></i></button></td>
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
								<!--<div class="table table-responsive">
									<table id="mytable2" class="table table-bordered">
									
									</table>
								</div>-->
							</div>
						









						</div>

					</div>
				</div>










				<!--the dynamic data -->
				<div class="row-fluid">
					<div class="widget-box">
						<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
							<h5>DR NUMBER LIST</h5>
						</div>
						<div class="row-fluid">
							<div class="widget-content">
								<div class="row-fluid">
									<div class="span12" id="tr_list">

									</div>


								</div>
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
			<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

			<script>
				//this is the one that will send the tab1 to -> tab2
			$('.btn_item_numbers').click(function() {
					var so_number = $(this).closest('tr').children().eq(1).html()
			//		console.log(so_number);

					$(".nav-tabs li").removeClass("active");

					$('.tab-pane').removeClass("active");
					$(".nav-tabs li:nth-child(2)").addClass("active");
					$("#tab2").addClass("active");
				$('#tab2').load("process_mer/mer_item_number.php?so_number=" + so_number );
				})



				//dynamic function  of the 2nd table
				function viewTransaction(overall, so_number) {
				    $("html, body").animate({
				        scrollTop: $('#tr_list').offset().top
				    }, {
				        duration: 2000,
				        queue: false
				    });
				    $('#tr_list').load('process_mer/mer_dynamic.php?item_number=' + overall + '&so_number=' + so_number);

				    // Add a short delay before adding the event listener
				    //prevent the shaking of the scrolls
				    setTimeout(function() {
				        $(window).on('scroll', function() {
				            $("html, body").stop();
				        });
				    }, 1000); // delay, adjust as needed
				}
					function viewTrans(translist,so_number, table2) {
						$("html, body").stop().animate({
							scrollTop: $('#tr_list').offset().top
						}, 2000);
						$('#tr_list').load('process_mer/mer_trans.php?item_number=' + translist + '&so_number=' + so_number);
						//$('#tr_list').load('process_mer/mer_trans.php?so_number=' + translist + '&table2=' + table2);

						 setTimeout(function() {
				        $(window).on('scroll', function() {
				            $("html, body").stop();
				        });
				    }, 2000); // delay, adjust as needed
				}


				$(document).ready(function() {

					var table1 = $('#mytable1').DataTable({
						"bJQueryUI": true,
						"sPaginationType": "full_numbers",
						"sDom": '<""l>t<"F"fp>'
					});



				/*	var table2 = $('#mytable2').DataTable({
						"bJQueryUI": true,
						"sPaginationType": "full_numbers",
						"sDom": '<""l>t<"F"fp>'
					});
				*/
					$('#btn_billed').click(function() {
						//radio values from the dynamic.php
						var radioValue = $('#tr_list input[name="radio_dy"]:checked').val();
					    if (radioValue) {
					        var values = radioValue.split('|');
					        var soNumber = values[0];
					        var itemNumber = values[1];
					        var drNumber = values[2];
					        var table = 'table1';
					     //   console.log(soNumber, itemNumber, drNumber, table);
					    }

					    if(!radioValue){
					    	Swal.fire({
								icon: "error",
								title: "No Selected Button",
								text: "Please select any row or button! Click the View Item in the table to see the Overall All list below",
							});
					    }


						var myRadioBtns = new Array();
						var isnull = false;
						var date_billed = $('#date_billed').val(); //date
						var amount_num = $('#amount_num').val(); //for amount 
						var invoice_num = $('#invoice_num').val(); //for invoice
						var billtype = $('#billtype').val(); //for bill selection
						//	var item = $('input[name=radio_items]:checked').val();
						var totalbilled = 0,
							forbilling = 0,
							total = 0;
						/*table1.$("input[name=radio_items]:checked").each(function() {
							totalbilled = parseFloat($(this).closest('tr').children().eq(8).html().replace(",", ""));
							forbilling = parseFloat($(this).closest('tr').children().eq(7).html().replace(",", ""));
							myRadioBtns.push({
								table: 'table1',
								so_number: $(this).closest('tr').children().eq(1).html(),
								item_number: $(this).closest('tr').children().eq(2).html(),
								dr_number: $(this).closest('tr').children().eq(3).html()
							});
						});
						*/
						total = totalbilled + parseFloat(amount_num)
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

						var todayDate = new Date(formattedToday);
						var selectedDate = new Date(date_billed);


						   //console.log(radioValue);

							//myRadioBtns
						if (radioValue.length <= 0) {
							Swal.fire({
								icon: "error",
								title: "Error",
								text: "Please select any row or button!",
							});
						} /*else if (!$('input[name=radio_items]:checked').is(':checked')) {
							Swal.fire({
								icon: "error",
								title: "Error",
								text: "Please select item!",
							});
						}*/ else if (date_billed == '') { //for date
							Swal.fire({
								icon: "error",
								title: "Error",
								text: "Date cannot be blank!",
							});
						} else if (amount_num == '') {
							
							Swal.fire({
								icon: "error",
								title: "Error",
								text: "Please input an Amount!",
							});
						}/* else if (total > forbilling) {
							Swal.fire({
								icon: "error",
								title: "Error",
								text: "Please input an Amount!",
							});
						}*/ else if (invoice_num == '') {
							Swal.fire({
								icon: "error",
								title: "Error",
								text: "Please input the Invoice!",
							});
						} else if (billtype == '') {
							Swal.fire({
								icon: "error",
								title: "Error",
								text: "Please select the type of billing!",
							});
						} else if (selectedDate > todayDate) {
							Swal.fire({
								icon: "error",
								title: "Error",
								text: "Invalid Date!",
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
								let data = {
								  myRadioBtns: myRadioBtns,
								  date_billed: date_billed,
								  amount_num: amount_num,
								  invoice_num: invoice_num,
								  billtype: billtype,
								  soNumber: soNumber,
								  itemNumber: itemNumber,
								  drNumber: drNumber,
								  radioValue: radioValue,
								  table: 'table1'
								};

								$.ajax({
								  type: 'post',
								  url: 'process_mer/mer_events.php',
								  data: data,
								  beforeSend: function() {
								  //  console.log(data);
								  //  console.log(soNumber);
								  },
								  success: function(data) {
								    switch (data * 1) {
								      case 1:
								      	    Swal.fire({
                                            icon: 'success',
                                            title: 'Updated',
                                            text: 'The Data has been Saved',
                                            didClose: () => {
                                                location.reload(true);
                                            },
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                location.reload();
                                            }
                                        });
								       // location.reload(true);
								        break;
								      case 2:
								        Swal.fire({
								          icon: "error",
								          title: "Invalid amount!",
								          text: "Check the For Billing and the Amount Input!",
								        });
								        break;
								      default:

								    }//switch
								  }
								});//ajax part


								}

							});//swal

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