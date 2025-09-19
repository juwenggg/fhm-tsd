<div id="user-nav" class="navbar navbar-inverse">
	<ul class="nav">
		<li class="dropdown" id="profile-messages"><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i> <span class="text">Welcome <?php echo ucfirst($_SESSION['username']); ?></span><b class="caret"></b></a>
		</li>

		</li>
		<li class=""><a title="" href="#"><i class="icon icon-cog"></i> <span class="text">Settings</span></a></li>
		<?php
			$sql_duedate = "
			
							SELECT 
								*,
								datediff(etac, NOW()) as duedate 
							FROM
								mer_po 
							WHERE status = 'Pending' 
							and datediff(etac, NOW()) <= 14 
				";
			$query_duedate = $con->query($sql_duedate);
			$count_duedate = $query_duedate->num_rows;
		
?>
		<li class="dropdown" id="menu-messages"><a href="#" data-toggle="dropdown" data-target="#menu-messages" class="dropdown-toggle"><i class="icon icon-envelope"></i> <span class="text">Notification</span><span id="" class="label label-important"><?php 	echo $count_duedate;  ?></span> <b class="caret"></b></a>
			<ul class="dropdown-menu" style="height:500px; overflow-y: auto">
			<?php	
				if ($count_duedate > 0) {
					while ($row_duedate = $query_duedate->fetch_assoc()) {
						$date = strtotime($row_duedate['etac']);
						$formattedDate = date("l, F j", $date);
				?>
						<li><a class="sInbox" title="" href="update_po_status.php?po_number=<?php echo $row_duedate['po_number']; ?>&&due_date=<?php echo $row_duedate['etac'] ?>"><i class="icon-envelope"></i>The po number <?php echo $row_duedate['po_number']; ?> is due on <?php echo $formattedDate; ?>, with <?php echo   $row_duedate['duedate']; ?> day/s remaining. </a></li>
						<li class="divider"></li>
				<?php
					}
				}

				?>
			</ul>
		</li>

		<li class=""><a title="" href="./../logout.php"><i class="icon icon-share-alt"></i> <span class="text">Logout</span></a></li>
	</ul>
</div>

<?php
function getRemainingDaysOfPo($date, $duedate)
{
	$date1 = date_create($date);
	$date2 = date_create($duedate);
	$diff = date_diff($date1, $date2);
	$remaining =  $diff->format("%R%a");

	$begin = new DateTime($date);
	$end = new DateTime($duedate);

	$interval = DateInterval::createFromDateString('1 day');
	$period = new DatePeriod($begin, $interval, $end);
	$count = 0;
	foreach ($period as $dt) {
		$unixTimestamp = strtotime($dt->format("l Y-m-d \n"));
		$dayOfWeek = date("l", $unixTimestamp);
		if ($dayOfWeek == "Sunday") {
			$count++;
		}
	}
	$totalDay =  $remaining - $count;
	return $totalDay;
}
?>
<script>
	load_notif();

	function load_notif() {
		setInterval(
			function loadpage() {
				$.ajax({
					type: 'post',
					url: 'process/countDueDate.php',
					success: function(data) {
						if (data != 0) {
							$('#notif').html(data);
						} else {
							$('#notif').html('')
						}
					}
				})
			}, 2000)
	}
</script>