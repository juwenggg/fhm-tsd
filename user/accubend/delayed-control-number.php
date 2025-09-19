<?php
  session_start();
  include("../../connection/connection.php");
  date_default_timezone_set("Asia/Manila");
 if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"||$_SESSION['department']=="accubend"){
	   include("include/cookie.php");
	   include("include/functions.php");
	   $today = date("Y-m-d")
?>

    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-flag"></i></span>
			<h5>Delayed Control Number</h5>
        </div>
        <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
				<table class="table table-bordered  data-table">
                  <thead>
                    <tr>
                      <th>CONTROL NUMBER</th>
                      <th>SO NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>PERCENTAGE</th>
                      <th>TARGET DATE</th>
                      <th>DAYS REMAINING</th>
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
										  r.total_barcode,
										  r.total_receive
										FROM
										  accubend_estimated_date_finished ae 
										  LEFT JOIN control_number c 
											ON ae.`control_number` = c.`ctrl_num` 
										  LEFT JOIN so_number s 
											ON c.`so_number` = s.`so_number` 
										  LEFT JOIN (
											SELECT 
											  r.`control_number`,
											  COUNT(r.`barcode`) AS total_barcode,
											  SUM(IF(r.`receive_date` != '', 1, 0)) AS total_receive 
											FROM
											  receiving r 
											GROUP BY r.`control_number` 
										  )  r
										   ON c.`ctrl_num` = r.`control_number`

										WHERE s.`status` = 'pending' 
										GROUP BY c.`ctrl_num`
									";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
								$percentage = ($row_so['total_barcode']<1?0:($row_so['total_receive']/$row_so['total_barcode'])*100);
								if($percentage<100){
									if(getDaysRemaining($row_so['estimated_date'],$percentage)<=7){
									
					?>
								<tr <?php if(getDaysRemaining($row_so['estimated_date'],$percentage)<=0){?> style="background-color:red;color:white" <?php }?>>
									<td><b><?php echo $row_so['ctrl_num']; ?></b></td>
									<td><?php echo $row_so['so_number']; ?></td>
									<td><?php echo $row_so['item_number']; ?></td>
									<td><?php echo $percentage."%"; ?></td>
									<td><?php echo $row_so['estimated_date']; ?></td>
									<td><?php echo getDaysRemaining($row_so['estimated_date'],$percentage); ?></td>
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
<script>
	$(document).ready(function(){
		$('.data-table').dataTable({
			"bJQueryUI": true,
			"sPaginationType": "full_numbers",
			"sDom": '<""l>t<"F"fp>'
		});
	
	})
</script>

<?php
  }else{
	  header("location:../index.php");
  }
?>


