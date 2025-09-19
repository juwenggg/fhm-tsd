<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"||$_SESSION['department']=="accubend1"){
	  include("include/functions.php");
	   include("include/cookie.php");
?>
 <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
          <h5>UNRECEIVED ITEMS</h5>
        </div>
        <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
            	<table class="table table-bordered data-table">
              <thead>
                <tr>
                 	<th>CONTROL NUMBER</th>
                    <th>SO NUMBER</th>
                    <th>ITEM NUMBER</th>
					<th>RUSH</th>
                    <th>BARCODE LIST</th>	
                </tr>
              </thead>
              <tbody>
              <?php 
			  	$sql = "
						SELECT 
						  c.`ctrl_num`,
						  c.`so_number`,
						  GROUP_CONCAT(c.`item_number`) AS item,
						  c.`is_rush` 
						FROM
						  control_number c 
						  LEFT JOIN 
							(SELECT 
							  r.`control_number`,
							  r.`receive_date`,
							  b.dividend 
							FROM
							  receiving r 
							  LEFT JOIN 
								(SELECT 
								  b.barcode,
								  IF(b.metal_scan = 'yes', 1, 0) + IF(b.welding_scan = 'yes', 1, 0) + IF(b.painting_scan = 'yes', 1, 0) + IF(b.conveyor_scan = 'yes', 1, 0) AS b_scan,
								  IF(b.`metal_process` = 'yes', 1, 0) + IF(b.`welding_process` = 'yes', 1, 0) + IF(b.`painting_process` = 'yes', 1, 0) + IF(b.`conveyor_process` = 'yes', 1, 0) AS b_process,
								  IFNULL(
									(
									  IF(b.metal_scan = 'yes', 1, 0) + IF(b.welding_scan = 'yes', 1, 0) + IF(b.painting_scan = 'yes', 1, 0) + IF(b.conveyor_scan = 'yes', 1, 0)
									) DIV (
									  IF(b.`metal_process` = 'yes', 1, 0) + IF(b.`welding_process` = 'yes', 1, 0) + IF(b.`painting_process` = 'yes', 1, 0) + IF(b.`conveyor_process` = 'yes', 1, 0)
									),
									0
								  ) AS dividend 
								FROM
								  barcode_destination b 
								WHERE IFNULL(
									(
									  IF(b.metal_scan = 'yes', 1, 0) + IF(b.welding_scan = 'yes', 1, 0) + IF(b.painting_scan = 'yes', 1, 0) + IF(b.conveyor_scan = 'yes', 1, 0)
									) DIV (
									  IF(b.`metal_process` = 'yes', 1, 0) + IF(b.`welding_process` = 'yes', 1, 0) + IF(b.`painting_process` = 'yes', 1, 0) + IF(b.`conveyor_process` = 'yes', 1, 0)
									),
									0
								  ) = 1) b 
								ON r.`barcode` = b.barcode 
							WHERE r.`receive_date` IS NULL 
							  AND b.dividend = 1 
							GROUP BY r.`control_number`) AS ui 
							ON c.`ctrl_num` = ui.control_number 
						  LEFT JOIN item i 
							ON c.`item_number` = i.`item_number` AND c.`so_number` = i.`so_number`
							
						WHERE ui.dividend = 1 
						  AND i.`status` = 'pending' 
						GROUP BY c.`ctrl_num`   
										
				
				";
				$res = mysqli_query($con,$sql);
				while($row = mysqli_fetch_assoc($res)){
				?>
                	<tr <?php if($row['is_rush']==1){ ?>style="background-color:#ffcccd" <?php } ?>>
                    	<td><?php echo $row['ctrl_num'] ?></td>
                        <td><?php echo $row['so_number'] ?></td>
                        <td><?php echo $row['item'] ?></td>
						<td><?php echo $rush_status = ($row['is_rush']==1)?'YES':'NO' ?></td>
                        <td><input class="btn btn-primary" type="button" onClick="viewDetails('<?php echo $row['ctrl_num'] ?>')" value="VIEW DETAILS"> </td>
                    </tr>
              <?php  	
				}
			  ?>	
              </tbody>
            </table>
            </div>
		  </div>
        </div>
      </div>
    </div>
	<div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
        </div>
        <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
					
					<div class="modal fade" id="mdl-barcode" role="dialog">
						<div class="modal-dialog modal-lg">
						  <div class="modal-content">
							<div class="modal-header">
							  <button type="button" class="close" data-dismiss="modal">&times;</button>
							  <h4 class="modal-title">LIST OF BARCODE</h4>
							</div>
							<div class="modal-body">
								<div class="progress">
								 <div class="bar" ></div>
								</div>
								<div id="mdl-body">
								</div>

							</div>
							<div class="modal-footer">
							  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
							</div>
						  </div>
						</div>
					</div>    
		 </div>
        </div>
      </div>
    </div>
  <hr/>
 </div>
<script>
	$('.data-table').dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"sDom": '<""l>t<"F"fp>'
	})
	function viewDetails(control_number){
		$('.bar').css({width: +0+'%'});
		$.ajax({
			
			xhr: function() {
				var xhr = new window.XMLHttpRequest();
				xhr.addEventListener('progress', function(e) {
					if (e.lengthComputable) {
						var perc = (100 * e.loaded / e.total);
						$('.bar').css({width: +perc+'%'});
						
					}
				});
				return xhr;
			},
			type:'post',
			url:'process/unreceive_barcode.php',
			data:{control_number:control_number},
			success:function(data){
				$('#mdl-body').html(data);
			},beforeSend:function(){
				$('#mdl-body').html('');
			}
			
		})
		
		$('#mdl-barcode').modal();
	}
</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>

