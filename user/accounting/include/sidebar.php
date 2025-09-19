<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
	<ul>
		<li><a href="index.php"><i class="icon icon-home"></i> <span>DR NUMBER</span><span id="forDr" class="label label-important"></span></a> </li>
		<li><a href="sales_invoice.php"><i class="icon  icon-credit-card"></i> <span>FOR SALES INVOICE</span><span id="forInvoice" class="label label-important"></span></a> </li>
		<li><a href="sales_invoice_list.php"><i class="icon  icon- icon-money"></i> <span>SALES INVOICE LIST</span></a> </li>
		<li><a href="downpayment.php"><i class="icon  icon- icon-money"></i> <span>FOR DOWNPAYMENT</span><span id="dp" class="label label-important"></span></a> </li>
		<li><a href="downpayment_list.php"><i class="icon  icon- icon-money"></i> <span>DOWNPAYMENT LIST</span></a> </li>
		<li class="submenu"> <a href="#"><i class="icon icon-list"></i> <span>MERCHANDISING </span> <span id="MER_TOTAL" class="label label-important"></span></a>
			<ul>
				<li><a href="billed.php">BILLED </a></li>
				<li><a href="down_payment.php"> <span>DOWN PAYMENT </span><span id="MER" class="label label-important"></span></a> </li>
				<li><a href="mer_acc.php"> <span>FOR BILLING </span><span id="BILL" class="label label-important"></span><span id="" class="label label-important"></span></a> </li>
				<li><a href="merchandising_drapproval.php"> <span>DR APPROVAL </span><span id="dr_mer" class="label label-important"></span></a> </li>
			</ul>
		</li>
		<li class="submenu"> <a href="#"><i class="icon icon-tasks"></i> <span>BUSDUCT</span><!--<span id="label_bd" class="label label-important"></span>--></a>
			<ul>
				<li><a href="busduct_whole.php">Busduct Whole Amount</a></li>
				<li><a href="busduct_billing.php">Busduct Amount</a></li>
				<li><a href="busduct_tac.php">Testing and Commissioning</a></li>
				<li><a href="busduct_bonds.php">Bonds/Others</a></li>
				<li><a href="busduct_billed.php">Fully Paid</a></li>
			</ul>
		</li>
		<li><a href="hold_item.php"><i class="icon icon-pause"></i> <span>Hold Item </span> <span class="label label-important"></span></a></li>
		<li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span class="label label-important"></span></a></li>
	</ul>
</div>
<script src="js/jquery.min.js"></script>
<script>
	$(document).ready(function() {
		load_dr();
		load_dp();
		load_mer(); // for count of merchandise
		//countFb();
		checkIfSessionActive();
		countInvoice();
		countBusduct();
		countDr()
		load_mer_total(); //total mer
		load_mer_bill()

		function load_mer_bill() {
			$.ajax({
				type: 'post',
				url: 'process_mer/mer_count_bill.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#BILL').html(data);
					} else {
						$('#BILL').html('')
					}
				}
			})
		}
		function countDr() {
			$.ajax({
				type: 'post',
				url: 'process/countDrApproval.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#dr_mer').html(data);
					} else {
						$('#dr_mer').html('')
					}
				}
			})
		}

		function load_mer_total() {
			$.ajax({
				type: 'post',
				url: 'process_mer/mer_count_total.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#MER_TOTAL').html(data);
					} else {
						$('#MER_TOTAL').html('')
					}
				}
			})
		}

		function load_dr() {

			/*setInterval(
				function a(){*/
			$.ajax({
				type: 'post',
				url: 'process/countDR.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#forDr').html(data);
					} else {
						$('#forDr').html('')
					}
				}
			})
			/*}	
			,2000)*/

		}

		function load_mer() {
			$.ajax({
				type: 'post',
				url: 'process_mer/mer_count.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#MER').html(data);
					} else {
						$('#MER').html('')
					}
				}
			})
		}






		function load_dp() {
			/*setInterval(
				function b(){*/
			$.ajax({
				type: 'post',
				url: 'process/countDp.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#dp').html(data);
					} else {
						$('#dp').html('')
					}
				}
			})
			/*}				
			,2000)*/
		}

		function checkIfSessionActive() {
			/*setInterval(
			function c(){*/
			$.ajax({
				type: 'post',
				url: 'process/check_session.php',
				success: function(data) {
					if (data == 1) {
						window.location = "../../user/logout.php";
					}
				}
			})
			/*}				
			,1000)*/

		}

		function countInvoice() {
			/*setInterval(
				function d(){
				*/
			$.ajax({
				type: 'post',
				url: 'process/countInvoice.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#forInvoice').html(data);
					} else {
						$('#forInvoice').html('')
					}

				}
			})
			/*}				
			,1000)*/
		}

		function countBusduct() {
			/*setInterval(
				function d(){*/
			$.ajax({
				type: 'post',
				url: 'process/busduct.php',
				data: {
					process: 1
				},
				success: function(data) {
					if (data * 1 != 0) {
						$('#label_bd').html(data);
					} else {
						$('#label_bd').html('')
					}

				}
			})
			/*}				
			,1000)*/
		}

		function countFb() {
			/*setInterval(
				function fb(){*/
			$.ajax({
				type: 'post',
				url: 'process/countfb.php',
				data: {
					process: 1
				},
				success: function(data) {
					if (data * 1 != 0) {
						$('#fb1').html(data);
						$('#fb').html(data);
					} else {
						$('#fb').html('')
						$('#fb1').html('')
					}

				}
			})
			/*}				
			,1000)*/
		}

	})
</script>