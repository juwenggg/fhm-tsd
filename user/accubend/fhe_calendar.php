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
			  <h5>FHE TARGET DATE</h5>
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
					url:'process/fhe_monthdata.php',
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
					  c.`date_needed`,
					  IFNULL(r.total_barcode, 0) AS total_barcode,
					  IFNULL(r.total_receive, 0) AS total_receive ,
					  IFNULL(IFNULL(r.total_receive, 0) / IFNULL(r.total_barcode, 0)*100,0.0000) AS perc
					 
					FROM
					  control_number c 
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
						$total = number_format($row['perc']);
						if($row['date_needed']!=''){
							if($total<100){
			?>
					{
					id: '<?php echo $row['ctrl_num']; ?>',
					title: '<?php echo 'CTRL : '.$row['ctrl_num'].'\n'.
									   '% :'.$total."%";
							?>',
					start: '<?php echo $row['date_needed']; ?>',
					color: '<?php 
							$td = strtotime($today);
							$dd = strtotime($row['date_needed']);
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



