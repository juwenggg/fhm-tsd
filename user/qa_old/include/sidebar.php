<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
	<ul>
		<li><a href="index.php"><i class="icon icon-home"></i> <span>Manufacturing Status</span></a> </li>
		<li><a href="fpft.php"><i class="icon  icon-legal"></i> <span>For FPFT</span></a> </li>
		<li>
			<a href="fpft_testing.php">
				<i class="icon icon-pause"></i>
				<span>FPFT For Testing </span>
				<?php
				// Count rows in item_part_header table
				$query = "SELECT COUNT(*) as count FROM item_part_header WHERE qa_status = 'pending'";
				$result = mysqli_query($con, $query);
				$row = mysqli_fetch_assoc($result);
				$count = $row['count'];

				// Display count if there are rows
				if ($count > 0) {
					echo '<span class="label label-important" style="background-color:rgb(255, 103, 86); color: white;">' . $count . '</span>';
				}
				?>
			</a>
		</li>
		<li><a href="missing_materials.php"><i class="icon  icon-question-sign"></i> <span>Missing Material</span></a> </li>
		<li><a href="fpft_solist.php"><i class="icon  icon-trash"></i> <span>DELETE FPFT</span></a> </li>
		<li><a href="merchandising_fpft.php"><i class="icon  icon-cog"></i> <span>Merchandising</span><span id="m"
					class="label label-important"></span></a> </li>
		<li><a href="defective.php"><i class="icon  icon-warning-sign"></i> <span>With Issue</span><span id="issue"
					class="label label-important"></span></a> </li>
		<li><a href="control_number.php"><i class="icon  icon-list-alt"></i> <span>Edit Control Number</span></a> </li>
		<li><a href="hold_item.php"><i class="icon icon-pause"></i> <span>Hold Item </span> <span
					class="label label-important"></span></a></li>
		<li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span
					class="label label-important"></span></a></li>
	</ul>
</div>
<script src="js/jquery.min.js"></script>
<script>
	checkIfSessionActive();
	load_M();
	load_mer_issue();//for issue list of number by  
	function checkIfSessionActive() {
		setInterval(
			function loadIfActive() {
				$.ajax({
					type: 'post',
					url: 'process/check_session.php',
					success: function (data) {
						if (data == 1) {
							window.location = "../../user/logout.php";
						}
					}
				})
			}, 1000)
	}

	function load_M() {
		setInterval(
			function loadM() {
				$.ajax({
					type: 'post',
					url: 'process/merchandising_counter.php',
					data: {
						process: 1
					},
					success: function (data) {
						if (data * 1 != 0) {
							$('#m').html(data);
						} else {
							$('#m').html('')
						}
					}
				})
			}, 2000)
	}




	function load_mer_issue() { //for the mer QA issue
		$.ajax({
			type: 'post',
			url: 'process/issue_counter.php',
			success: function (data) {
				if (data * 1 != 0) {
					$('#issue').html(data);
				} else {
					$('#issue').html('')
				}
			}
		})
	}
</script>