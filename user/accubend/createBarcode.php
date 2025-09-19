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
          <h5>CREATE BAROCDE</h5>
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
                    </tr>
                  </thead>
                 <tbody>
                 
                 
                 	<?php
						$sql_ctrlnum = "
									SELECT 
									  c.*,
									  s.* ,
									  GROUP_CONCAT(c.`item_number`) AS item_number
									FROM
									  control_number c 
									  LEFT JOIN so_number s 
										ON c.so_number = s.so_number 
									WHERE c.isBarcode_Created = '1' 
									  AND s.status = 'pending' 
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
                                <td><a class="btn btn-icon-pg" onClick="createBarcode('<?php echo $row_so['ctrl_num']; ?>')" href="#">CREATE</a></td>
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
   </div>	
<!--End-Chart-box--> 
    <hr/>
<script>
	function createBarcode(ctrl_number){
		
		var c = confirm("Confirm control number : "+ctrl_number);
		if(c==true){
			$.ajax({
				type:'post',
				url:'process/barcodeCreated.php',
				data:{ctrl_number:ctrl_number},
				cache: false,
				success:function(data){
					if(data==1){
						$('#load_body').load('barcode.php?control_number='+ctrl_number);
						alert('Successfully Created');
						//location.reload(true);
						$('tr:contains('+ctrl_number+')').children().hide();
					}else{
						alert(data);
					}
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