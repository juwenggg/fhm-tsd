<?php
  session_start();
  include("../../connection/connection.php");
  date_default_timezone_set("Asia/Manila");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"||$_SESSION['department']=="accubend"){
	   include("include/cookie.php");
	   include("include/functions.php");
	   $today = date("Y-m-d")
?>
<link rel="stylesheet" href="css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="css/buttons.dataTables.min.css" />
<link href='css/fullcalendar.min.css' rel='stylesheet' />
<link href='css/fullcalendar.print.min.css' rel='stylesheet' media='print' />
    <div class="row-fluid">
		<div class="span7">
		  <div class="widget-box nopadding">
			<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
			  <h5>ESTIMATED DATE FINISH</h5>
			</div>
			<div class="widget-content" >
				<div id="fullcalendar"></div>
			</div>	
		   </div>
		</div>
		<div class="span5">
		  <div class="widget-box">
			<div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
			  <h5>LIST</h5>
			</div>
			<div class="widget-content" id="tbl_schedules" >
					
			</div>	
			</div>
		</div>
	</div>  
    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-flag"></i></span>
			<h5>Delayed Control Number</h5>
        </div>
        <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
				<table class="table table-bordered table-striped" id="etbl">
                  <thead>
                    <tr>
                      <th>CONTROL NUMBER</th>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PERCENTAGE</th>
                      <th>TARGET DATE</th>
                      <th>DAYS DELAYED</th>
                    </tr>
                  </thead>	
                 <tbody>
                 	<?php
						$sql_ctrlnum = "
										SELECT 
										  c.`ctrl_num`,
										  ae.*,
										  s.`so_number`,
										  s.`cust_name`,
										  s.`prject_name`,
										  GROUP_CONCAT(c.item_number) AS item_number,
										  IFNULL(r.total_barcode,0) AS total_barcode,
										  IFNULL(r.total_receive,0) AS total_receive,
										  DATEDIFF(NOW(), ae.`estimated_date`) AS days_delayed 
										FROM
										  accubend_estimated_date_finished ae 
										  LEFT JOIN control_number c 
											ON ae.`control_number` = c.`ctrl_num` 
										  LEFT JOIN so_number s 
											ON c.`so_number` = s.`so_number` 
										  LEFT JOIN ( SELECT 
											r.control_number, 	
											COUNT(r.`barcode`) AS total_barcode,
											SUM(IF(r.`receive_date` != '', 1, 0)) AS total_receive 
										  FROM
											receiving r 
										  GROUP BY r.control_number ) AS r 
											ON c.`ctrl_num` = r.`control_number` 
										WHERE s.`status` = 'pending' 
										GROUP BY c.`ctrl_num`
   
						";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
								$percentage = ($row_so['total_barcode']<1?0:($row_so['total_receive']/$row_so['total_barcode'])*100);
								if($row_so['days_delayed']>=0){
									if($percentage!=100){
					?>
						<tr>
                            	<td><b><?php echo $row_so['ctrl_num']; ?></b></td>
								<td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['item_number']; ?></td>
								<td><?php echo $percentage."%"; ?></td>
								<td><?php echo $row_so['estimated_date']; ?></td>
								<td><?php echo $row_so['days_delayed']; ?></td>
                             </tr>
                   <?php
									}
								}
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
<script src='lib/moment.min.js'></script>
<script src='lib/fullcalendar.min.js'></script>


<script>


		//monthlyProject();
		function getMonthNumber(month){
			switch(month){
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
		function monthlyProject(){
				setInterval(
				function loadProject(){
					var moment = new Date($('#fullcalendar').fullCalendar('getDate'));
					var month  = (moment.getMonth()+1);
					var year = moment.getFullYear();
					$.ajax({
						type:'post',
						url:'process/monthlydata.php',
						data:{month:month,year:year},
						success:function(data){
							$('#tbl_schedules').html(data);
						}
					})			
				}
			,3000)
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
			viewRender: function (view, element) {
				$mo = view.title.valueOf().split(" ")
				var month = getMonthNumber($mo[0]);
				var year = $mo[1];
				
				$.ajax({
					type:'post',
					url:'process/monthlydata.php',
					data:{month:month,year:year},
					success:function($data){
						$('#tbl_schedules').html($data);
					}
				})	
			},
			  events: [
			
			<?php 
				$sql = "
					SELECT 
					  c.`ctrl_num`,
					  ae.*,
					  r.total_barcode,
					  r.total_receive 
					FROM
					  accubend_estimated_date_finished ae 
					  LEFT JOIN control_number c 
						ON ae.`control_number` = c.`ctrl_num` 
					  LEFT JOIN so_number s 
						ON c.`so_number` = s.`so_number` 
					  LEFT JOIN 
					   (SELECT 
							r.`control_number`,
							COUNT(r.`barcode`) AS total_barcode,
							SUM(IF(r.`receive_date` != '', 1, 0)) AS total_receive 
						  FROM
							receiving r 
						  GROUP BY r.`control_number`) r 
						  ON c.`ctrl_num` = r.control_number 
					WHERE s.`status` = 'pending' 
					GROUP BY c.`ctrl_num`
				";
				$query = mysqli_query($con,$sql);
				$count = mysqli_num_rows($query);
				if($count!=0){
					while($row = mysqli_fetch_assoc($query)){
						$total = ($row['total_barcode']<1?0:($row['total_receive']/$row['total_barcode'])*100);
			?>
				{
					id: '<?php echo $row['ctrl_num']; ?>',
					title: '<?php echo 'CTRL : '.$row['ctrl_num'].'\n'.
									   '% :'.number_format($total,2)."%";
							?>',
					start: '<?php echo $row['estimated_date']; ?>',
					color: '<?php 
							$td = strtotime($today);
							$dd = strtotime($row['estimated_date']);
							//echo ($td<$dd?'#2ecc71':'#e74c3c');
								if($total<100){
									if($td>$dd){
										echo '#ff636f';	
									}else{
										echo '#3498db';
									}
								}else{
									echo '#3498db';
								}
							
							?>',
				},
			<?php
					}
				}
				?>				
			
			],
		});
	$(document).ready(function(){
		$('#etbl').DataTable();
	})
		

</script>


<?php
  }else{
	  header("location:../index.php");
  }
?>



