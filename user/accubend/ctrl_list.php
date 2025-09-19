<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"||$_SESSION['department']=="accubend1"){
	  include("include/functions.php");
?>
<style>
.table tbody tr:hover td,
.table tbody tr:hover th {
    background-color: #eeeeea;
}

body .modal {
    /* new custom width */
    width: 1400px;
    /* must be half of the width, minus scrollbar on the left (30px) */
    margin-left: -700px;
}

#mdlOrderSheet {
    width: 800px;
    margin-left: -400px;
}
</style>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Barcode Details</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>BARCODE</th>
                            <th colspan="2">METAL FORMING</th>
                            <th colspan="2">WELDING</th>
                            <th colspan="2">PAINTING</th>
                            <th colspan="2">CONVEYOR</th>
                            <th>FH RECEIVING</th>
                        </tr>
                        <tr>
                            <th>&nbsp;</th>
                            <th>DATE IN</th>
                            <th>DATE OUT</th>
                            <th>DATE IN</th>
                            <th>DATE OUT</th>
                            <th>DATE IN</th>
                            <th>DATE OUT</th>
                            <th>DATE IN</th>
                            <th>DATE OUT</th>
                            <th>DATE RECEIVED</th>
                        </tr>
                    </thead>
                    <tbody id="loadBarcodeData">

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="mdlOrderSheet" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">ORDER SHEET</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped ">
                    <thead>
                        <tr>
                            <th>PART NO. FILE NAME</th>
                            <th>QUANTITY</th>
                            <th>ACTUAL RECIEVED</th>
                        </tr>
                    </thead>
                    <tbody id="loadOrder">

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="mdl-combine-parts" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">COMBINED PARTS</h4>
            </div>
            <div class="modal-body">
                <h5>BARCODE : <span id="combine_b"></span></h5>
                <div id="combined_barcode_p">
                </div>
                <table class="table table-bordered table-striped ">
                    <thead>
                        <tr>
                            <th>BARCODE</th>
                            <th>START DATE</th>
                            <th>END DATE</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="row-fluid">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                <h5>LIST OF CONTROL NUMBER</h5>
            </div>
            <div class="widget-content">
                <div class="span12 table-responsive" style="overflow-y:auto">
                    <table class="table table-bordered data-table table-responsive">
                        <thead>
                            <tr>
                                <th>CONTROL NUMBER</th>
                                <th>SO NUMBER</th>
                                <th>ITEM NUMBER</th>
                                <th>RUSH</th>
                                <th>% COMPLETION</th>
                                <th>BARCODE DETAILS</th>
                                <th>ORDER SHEET</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php 
			  	$sql = "
							SELECT
							c.`ctrl_num`,
							c.is_rush,
							c.`so_number`,
							GROUP_CONCAT(i.`item_number`) AS item_number,
							IFNULL(r.total_barcode,0) AS total_barcode,
							IFNULL(r.total_received,0) AS total_receive
							FROM
							control_number c
							LEFT JOIN item i 
							ON c.`item_number` = i.`item_number` AND c.`so_number` = i.`so_number`
							LEFT JOIN (
								SELECT 
							 r.`control_number`,
							 COUNT(r.`barcode`) AS total_barcode,
							 SUM(IF(r.`receive_date` IS NOT NULL,1,0)) AS total_received
							FROM
							receiving r
							GROUP BY r.`control_number` 

							) AS r 
							 ON c.`ctrl_num` = r.control_number
							WHERE 
							i.`status` = 'pending'
							GROUP BY
							c.`ctrl_num`
  
										
				
				";
				$res = mysqli_query($con,$sql);
				while($row = mysqli_fetch_assoc($res)){
						if($row['total_barcode']==0){
							$percent = 0;
						}else{
							$ave =  $row['total_receive']/$row['total_barcode'];
							$percent =  number_format($ave*100,0);
						}
					?>
                            <tr <?php if($row['is_rush']==1){ ?>style="background-color:#ffcccd" <?php } ?>>
                                <td><?php echo $row['ctrl_num'] ?></td>
                                <td><?php echo $row['so_number'] ?></td>
                                <td><?php echo $row['item_number'] ?></td>
                                <td><?php echo $rush_status = ($row['is_rush']==1)?'YES':'NO' ?></td>
                                <td><?php echo $percent;?> %
                                    <span class="pull-right strong">100%</span>
                                    <div class="progress progress-striped active">
                                        <div style="width: <?php echo $percent; ?>%;" class="bar"></div>
                                    </div>
                                </td>
                                <td><input class="btn btn-block" type="button"
                                        onClick="viewDetails('<?php echo $row['ctrl_num'] ?>','<?php echo $row['so_number'] ?>')"
                                        value="VIEW DETAILS"> </td>
                                <td><input class="btn btn-info" type="button"
                                        onClick="viewOrder('<?php echo $row['ctrl_num'] ?>','<?php echo $row['so_number'] ?>')"
                                        value="VIEW DETAILS"></td>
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

<script>
function viewOrder(control_number, so_number) {
    $('#mdlOrderSheet').modal();
    $('#loadOrder').load('loadOrderSheet.php?control_number=' + control_number + '&&so_number=' + so_number)
}

function viewDetails(control_number, so_number) {
    $('#myModal').modal();
    $('#loadBarcodeData').load('loadBArcodeDetails.php?control_number=' + control_number + '&&so_number=' + so_number);
}

function modalCombine(control_number) {

    $('#combine_b').html(control_number);
    $.ajax({
        type: 'post',
        url: 'process/load_combined.php',
        data: {
            control_number: control_number
        },
        success: function(data) {
            $('#combined_barcode_p').html(data);
        },
        beforeSend: function() {
            $('#combined_barcode_p').html("");
            $('#combined_barcode_p').html("Loading...");

        }
    })
    $('#mdl-combine-parts').modal();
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