<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
	if (isset($_GET['item_number']) && isset($_GET['so_number'])) {
	$so_number = $_GET['so_number'];
	$item_number = $_GET['item_number'];
		//   $table2 = $_GET['table2'];
?>

		<?php
		$sql = "
				SELECT 
				*
				FROM mer_billing WHERE so_number = '$so_number' AND item_number = '$item_number'
";
		$result = $con->query($sql);
		if ($result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$so_h = $row['so_number'];
			}
		?>
			<H3 data-so="<?php echo $so_h ?>"> SO NUMBER : <?php echo $so_h ?></H3>
		<?php
		}
		?>

	<h3>ITEM NUMBER :<?php echo $item_number ?></h3>	

		<div class="row-fluid " style="display: inline-flex;">
			<div class="widget-box span4">
				<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
					<h5>FORM UPDATE</h5>
				</div>
				<div class="row-fluid">
					<div class="widget-content">
						<div class="row-fluid">

							<form class="form_update">
								<div class="control-group">
									<div class="controls">
										<label for="h_id" hidden></label>
										<input type="hidden" name="h_id" id="h_id" class="req">
										<br>
										<label class="control-label">DATE</label>
										<input type="date" name="billdate" id="billdate" class="tip-top span12  req" data-original-title="Date Billed">

										<label class="control-label">AMOUNT</label>
										<!--dont let comma or negative be inserted-->
										<input type="number" name="amount" id="amount" min=0 step="0.01" oninput="validity.valid||(value='');" placeholder="AMOUNT" class="tip-top span12 req" data-original-title="AMOUNT">
										<label class="control-label">INVOICE</label>
										<input type="text" name="invoice_number" id="invoice_number" placeholder="INVOICE NUMBER" class="tip-top span12 req" data-original-title="INVOICE NUMBER">


										<div class="control-group">
											<label class="control-label">Billing Type</label>

											<div class="controls">
												<select name="billing_type" id="billing_type" class="span12 req">
													<option value=""></option>
													<option value="proforma">Proforma Billing</option>
													<option value="final">Final Billing</option>
												</select>
											</div>
										</div>
									</div>
								</div>

								<div class="form-actions">
									<input type="button" id="btn_update" name="btn_update" class="btn btn-info span10 bill" value="UPDATE">
								</div>
							</form>

						</div>
					</div>
				</div>
			</div>

			<div class="row-fluid span10">
				<div class="widget-box ">
					<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
						<h5>BILLING TABLE</h5>
					</div>
					<div class="row-fluid">
						<div class="widget-content">
							<div class="row-fluid">

								<table id="mytable" class="table table-bordered table-striped">
									<thead>

										<tr>
											<th></th>
											<th>INVOICE NUMBER</th>
											<th>DR NUMBER</th>
											<th>DATE BILLED</th>
											<th>AMOUNT</th>
											<th>BILLING TYPE</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$sql = "
												SELECT 
												*
												FROM mer_billing WHERE so_number = '$so_number' AND item_number = '$item_number'
											";
										$result = $con->query($sql);
										if ($result->num_rows > 0) {
											while ($row = $result->fetch_assoc()) {
												$stat = $row['billing_type'];
												//$dr = $row['dr_number'];
										?>
												<tr id="trans<?php echo $i; ?>">
													<td>
														<?php if ($stat === 'proforma') { ?>
															<div class="controls">
																<label>
																	<input type="radio" name="radio_items" id="radio_items" class="radio_btn" value="<?php echo $row['id']; ?>" /> 
																	<!-- data-dr-number="<?php// echo $dr; ?>" data-item-number="<?php// echo $row['item_number']; ?>" -->
																	<!--<input type="radio" name="radio_items" id="radio_items" class="radio_btn" value="<?php // echo $row['id']; ?>" />-->
																</label>
															</div>
														<?php } ?>
													</td>
													<td><?php echo $row['invoice_number'] //1 ?></td>
													<td><?php echo $row['dr_number'] //2 ?></td>
													<td><?php echo $row['date_billed'] //3 ?></td>
													<td><?php echo $row['amount']//4 ?></td>
													<td><?php echo $row['billing_type']//5 ?></td>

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
				<!--<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>-->

		<!--downloaded package ni swal too dawala -->
        <link rel="stylesheet" href="../sweetalert2/sweetalert2.min.css">
        <script src="../sweetalert2/sweetalert2.all.min.js"></script>




				<script>
					/*var radios = document.getElementsByClassName("radio_btn");


					// dont use var or const to many issue 
					for (let i = 0; i < radios.length; i++) {
						radios[i].addEventListener("change", function() {
							var selected = document.querySelector("input[name='radio_items']:checked");
							if (selected) {
								var id = selected.value;
								var h_id = document.getElementById("h_id");
								//for invoice
								var invoElement = document.getElementById("invo_" + id);
								var invoValue = invoElement.innerText;
								//for date
								var datedbElement = document.getElementById("date_" + id);
								var datedbValue = datedbElement.innerText;
								//for amount
								var amountElement = document.getElementById("amo_" + id);
								var amountValue = amountElement.innerText;
								//for what type of bill
								var billtypeElement = document.getElementById("bt_" + id);
								var billtypeValue = billtypeElement.innerText;


								var invoice_number = document.getElementById("invoice_number");
								var billdate = document.getElementById("billdate");
								var amount = document.getElementById("amount");
								var billing_type = document.getElementById("billing_type");


								h_id.value = id;
								invoice_number.value = invoValue;
								billdate.value = datedbValue;
								amount.value = amountValue;
								billing_type.value = billtypeValue;

							}
						});
					}*/



					$(document).ready(function() {
						//pang auto lagay sa form
						$("input[name=radio_items]").change(function() {
							var bill = $(this).val();

							$.ajax({
								url: 'process_mer/check_billing.php',
								type: 'POST',
								data: {
									bill: bill
								},
								dataType: 'json',
								success: function(data) {
									$('#h_id').val(bill);
									$('#billdate').val(data.date_billed);
									$('#amount').val(data.amount);
									$('#invoice_number').val(data.invoice_number);
									$('#billing_type').val(data.billing_type);

								}

							});



						})
						$('#btn_update').click(function() {
							var h_id = $('#h_id').val();
							var datebill = $('#billdate').val();
							var amount = $('#amount').val();
							var invoice_number = $('#invoice_number').val();
							var billing_type = $('#billing_type').val();
							var allFieldsFilled = true;

							// Loop through each input field in the form
							$(".req").each(function() {
								// Check if the input field is empty
								if ($(this).val() === "") {
									// If any input field is empty, set the flag to false
									allFieldsFilled = false;
									$(this).css({
										'background-color': 'red'
									});
								} else {
									$(this).css({
										'background-color': ''
									});
								}
							});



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
							var selectedDate = new Date(datebill);

							if (!allFieldsFilled) {
								Swal.fire({
									icon: "error",
									title: "Error",
									text: "Please complete the form!",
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
									//	console.log($(".form_update").serialize() + "&so_number=" + $('h3').data('so'));
						 			//console.log($(".form_update").serialize() + "&so_number=" + $('h3').data('so') + "&dr_number=" + $('input.radio_btn:checked').closest('tr').children().eq(2).html() + "&item_number=" + $('input.radio_btn:checked').data('itemNumber') );
									// data: $(".form_update").serialize() + "&so_number=" + $('h3').data('so') + "&dr_number=" + $('input.radio_btn:checked').closest('tr').children().eq(2).html() + "&item_number=" + $('input.radio_btn:checked').data('itemNumber'),
										$.ajax({
									    type: 'post',
									    url: 'process_mer/form_update.php',
									        data: $(".form_update").serialize() + "&so_number=" + $('h3').data('so'),

									    success: function(data) {
									        switch (data * 1) {
									            case 1:
									                location.reload(true);
									                break;
									            case 2:
									                Swal.fire({
									                    icon: "error",
									                    title: "Error",
									                    text: "Invalid amount!",
									                });
									               
									                break;
									            default:
									            	//do nothing here
									        }
									    }
									});//ajax
									}

								});//swal


							}


						});
					});
				</script>





















		<?php
	}
}
		?>

		<script type="text/javascript">
			$(document).ready(function() {
				//only for pagination
				var table = $('#mytable').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"sDom": '<""l>t<"F"fp>'
				});
			});
		</script>