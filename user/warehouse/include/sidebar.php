	<!-- some new icons -->
	<link rel="stylesheet" href="../font/bootstrap-icons.min.css">
	<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
		<ul>
			<!--<li><a href="index.php"><i class="icon icon-home"></i> <span>MIS Releasing</span><span id="mr" class="label label-important"></span></a> </li>
			<li><a href="merchandising_rfd.php"><i class="icon icon-truck"></i> <span>Merchandising RFD</span><span id="rfd" class="label label-important"></span></a> </li>
			<li><a href="released.php"><i class="icon icon-tasks"></i> <span>Released List</span></a> </li>
			<li><a href="qa_testing.php"><i class="icon icon-fire"></i> <span>Qa Testing</span><span id="qt" class="label label-important"></span></a> </li>
			<li><a href="rr.php"><i class="icon icon-check"></i> <span>Receiving Report</span><span id="rr" class="label label-important"></span></a> </li>
			<li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span class="label label-important"></span></a></li>
			<li><a href="rrlog.php"><i class="icon icon-tasks"></i> <span>RR Logs</span><span id="rr" class="label label-important"></span></a> </li>-->
			<li class="submenu"> <a href="#"><i class="icon icon-tasks"></i> <span>Busduct</span> <span id="label_bd" class="label label-important"></span></a>
				<ul>
					<li><a href="busduct_receiving.php">For Receiving</a></li>
					<li><a href="receive_list.php">Received List</a></li>
				</ul>

			</li>


			<li><a href="mer_warehouse.php"><i class="bi bi-list" style="font-size:150%;-webkit-text-stroke-width: 1px;"></i> <span>Merchandising RR</span><span id="WARE" class="label label-important"></span></a> </li>
			<li><a href="material_issuance.php"><i class="icon icon-tasks"></i> <span>FPFT</span><span id="mis" class="label label-important"></span></a> </li>
			<li><a href="mer_track.php"><i class="icon icon-tasks"></i> <span>Merchandising Tracking</span><span id="mis" class="label label-important"></span></a> </li>
			<li><a href="mer_issue.php"><i class="icon icon-tasks"></i> <span>ISSUE ITEM</span><span id="ISSUE" class="label label-important"></span></a></li>
			<li><a href="stock_allocation.php"><i class="icon icon-tasks"></i> <span>STOCK ALLOCATION</span><span id="sa" class="label label-important"></span></a> </li>
			<!--<i class="icon icon-tasks"></i>-->
		</ul>

	</div>
	<script src="js/jquery.min.js"></script>
	<script>
		checkIfSessionActive();
		load_mer_ware(); //count new data or tab1 data of warehouse of merchandising
		//countOrdered();
		//countrr();
		load_mer_issue();
		countMr();
		countQa();
		countRfd();
		load_mis();
		load_sa()
		function load_sa() {
			$.ajax({
				type: 'post',
				url: 'process/merchandising_counter2.php',
				data: {
					process: 2
				},
				success: function(data) {
					if (data * 1 != 0) {
						$('#sa').html(data);
					} else {
						$('#sa').html('')
					}
				}
			})
		}

		function load_mis() {
			$.ajax({
				type: 'post',
				url: 'process/merchandising_counter2.php',
				data: {
					process: 1
				},
				success: function(data) {
					if (data * 1 != 0) {
						$('#mis').html(data);
					} else {
						$('#mis').html('')
					}
				}
			})
		}

		function checkIfSessionActive() {
			setInterval(
				function loadIfActive() {
					$.ajax({
						type: 'post',
						url: 'process/check_session.php',
						success: function(data) {
							if (data == 1) {
								window.location = "../../user/logout.php";
							}
						}
					})
				}, 1000)
		}

		function load_mer_ware() { //for the warehouse merchandising
			$.ajax({
				type: 'post',
				url: 'process_mer/mer_count_mere.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#WARE').html(data);
					} else {
						$('#WARE').html('')
					}
				}
			})
		}


		function load_mer_issue() { //for the ppic merchandising
			$.ajax({
				type: 'post',
				url: 'process_mer/mer_count_issue.php',
				success: function(data) {
					if (data * 1 != 0) {
						$('#ISSUE').html(data);
					} else {
						$('#ISSUE').html('')
					}
				}
			})
		}



		/*function countOrdered(){
				setInterval(
				function loadOrdered(){
					$.ajax({
						type:'post',
						url:'process/busduct.php',
						data:{process:1},
						success:function(data){
							if(data*1!=0){
								$('#label_bd').html(data);
							}else{
								$('#label_bd').html('')
							}
						}
					})			
				}
			,1000)
			} */
		/*	function countrr(){
			setInterval(
			function loadRr(){
				$.ajax({
					type:'post',
					url:'process/merchandising_counter.php',
					data:{process:1},
					success:function(data){
						if(data*1!=0){
							$('#rr').html(data);
						}else{
							$('#rr').html('')
						}
					}
				})			
			}
		,1000)
		}	
*/

		function countMr() {
			setInterval(
				function loadMr() {
					$.ajax({
						type: 'post',
						url: 'process/merchandising_counter.php',
						data: {
							process: 2
						},
						success: function(data) {
							if (data * 1 != 0) {
								$('#mr').html(data);
							} else {
								$('#mr').html('')
							}
						}
					})
				}, 1000)
		}

		function countQa() {
			setInterval(
				function loadQa() {
					$.ajax({
						type: 'post',
						url: 'process/merchandising_counter.php',
						data: {
							process: 3
						},
						success: function(data) {
							if (data * 1 != 0) {
								$('#qt').html(data);
							} else {
								$('#qt').html('')
							}
						}
					})
				}, 1000)
		}

		function countRfd() {
			setInterval(
				function loadRfd() {
					$.ajax({
						type: 'post',
						url: 'process/merchandising_counter.php',
						data: {
							process: 4
						},
						success: function(data) {
							if (data * 1 != 0) {
								$('#rfd').html(data);
							} else {
								$('#rfd').html('')
							}
						}
					})
				}, 1000)
		}
	</script>