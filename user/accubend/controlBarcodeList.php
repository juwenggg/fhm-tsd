<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend1"){
	  include("include/cookie.php");
	   include("include/functions.php");

?>

    <div class="row-fluid">
      <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-barcode"></i></span>
          <h5>PENDING CONTROL NUMBER LIST</h5>
        </div>
            <div class="row-fluid">
   	  <div class="widget-content" >
          <div class="row-fluid">
            <div class="span12">
            <table class="table table-bordered data-table">
                  <thead>
                    <tr>
                      <th>SO NUMBER</th>
                      <th>CUSTOMER NAME</th>
                      <th>PROJECT NAME</th>
                      <th>CONTROL NUMBER</th>
                      <th>ITEM NUMBER</th>
                      <th>DRAWING</th>
                      <th>DRAW BY</th>
                      <th>DRAWING STATUS</th>
                      <th>DATE UPLOADED</th>
                      <th>REMARKS</th>
					  <th>RUSH</th>
                      <th>ACTION</th>
                      <th></th>
                    </tr>
                  </thead>
                 <tbody>
                 
                 
                 	<?php
						$sql_ctrlnum = "
									SELECT 
									  c.*,
									  s.*,
									  GROUP_CONCAT(c.`item_number`) AS item_number,
									  ac.`is_finished`,
									  p.isSet 
									FROM
									  control_number c 
									  LEFT JOIN so_number s 
										ON c.so_number = s.so_number
									  LEFT JOIN item i 
										ON c.`item_number` = i.`item_number` AND c.`so_number` = i.`so_number`   
									  LEFT JOIN assign_ctrl ac 
										ON c.`ctrl_num` = ac.`ctrl_number` 
									  LEFT JOIN 
										(SELECT 
										  p.`control_number`,
										  p.`isSet` 
										FROM
										  parts p 
										WHERE p.`isSet` = 'no' 
										GROUP BY p.`control_number`) p 
										ON c.`ctrl_num` = p.control_number 
									WHERE c.ctrl_status = 'pending' 
									  AND c.isBarcode_Created = '0' 
									  AND s.status = 'pending' AND i.`status` = 'pending'
									GROUP BY c.ctrl_num 
								";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
								if($row_so['rcvd_by']!=""&&$row_so['is_approved']=='yes'){
									$ctrl_num = $row_so['ctrl_num'];
								
						?>
                        	<tr <?php if($row_so['is_rush']==1){ ?>style="background-color:#ffcccd" <?php } ?>>
                            	<td><b><?php echo $row_so['so_number']; ?></b></td>
                                <td><b><?php echo $row_so['cust_name']; ?></b></td>
                                <td><b><?php echo $row_so['prject_name']; ?></b></td>
                                <td><b><?php echo $row_so['ctrl_num']; ?></b></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td>
                                	<a class="btn btn-success" href="../view_upload.php?filename=<?php echo $row_so['dwg']; ?>"><?php echo $row_so['dwg'] ; ?></a>
                                    <?php if($row_so['dwg1']!=''){ ?>
                                	<a class="btn btn-success" href="../view_upload2.php?filename=<?php echo $row_so['dwg1']; ?>"><?php echo $row_so['dwg1'] ; ?></a>
                                    <?php } ?>
                                    <?php if($row_so['dwg2']!=''){ ?>
                                	<a class="btn btn-success" href="../view_upload3.php?filename=<?php echo $row_so['dwg2']; ?>"><?php echo $row_so['dwg2'] ; ?></a>
                                    <?php } ?>
                                </td>
                                <td><?php echo strtoupper(getName($con,$row_so['user_id'])); ?></td>
                                <td><?php echo strtoupper($row_so['status']); ?></td>
                                <td><?php echo $row_so['date']; ?></td>
                                <td><?php echo $row_so['remarks']; ?></td>
								<td><?php echo $rush_status = ($row_so['is_rush']==1)?'YES':'NO' ?></td>
                                <td><a class="btn btn-block btn-icon-pg" onClick="viewBarcode('<?php echo $row_so['ctrl_num']; ?>')" href="#">View</a></td>
                                <td>
                                <?php if($row_so['is_finished']=='yes'){
										if($row_so['isSet']=='no'){
									?>
                                			<a class="btn btn-primary btn-icon-pg" id="release<?php echo $row_so['ctrl_num']; ?>" onClick="release('<?php echo $row_so['ctrl_num']; ?>')" href="#">Release</a>
                                <?php
										}
								 } 
								?>
                                </td>
                            </tr>
                   <?php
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
<!--End-Chart-box--> 
  </div>
    
<script>
	function viewBarcode(ctrl_number){
		$('#load_body').load('barcode.php?control_number='+ctrl_number);	
	}
	function release(ctrl_number){
		var conf = confirm("Are you sure you want to release the control number"+ctrl_number+" ?");
		if(conf==true){
			$.ajax({
				type:'POST',
				url:'process/setRelease.php',
				data:{ctrl_number:ctrl_number},
				success:function(data){
					alert("Successfully Released!");
					$('#release'+ctrl_number).hide('slow');
							
				}
			})	
		}
		
	}
	$('.data-table').dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"sDom": '<""l>t<"F"fp>'
	});
</script>

<?php
  }else{
	  header("location:../index.php");
  }
?>

