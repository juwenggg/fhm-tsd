<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
	  include("include/cookie.php");
	  include("include/functions.php");
?>

<div class="row-fluid">
    <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
            <h5>LIST OF CONTROL NUMBER IN ITEM</h5>
        </div>
        <div class="widget-content">
            <div class="row-fluid">
                <div class="span12 table-responsive" style="overflow-y:auto ">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>SO NUMBER</th>
                                <th>CUSTOMER NAME</th>
                                <th>PROJECT NAME</th>
                                <th>CONTROL NUMBER</th>
                                <th>ITEM NUMBER</th>
                                <th>DRAWING</th>
                                <th>DXF FILE</th>
                                <th>DRAW BY</th>
                                <th>DRAWING STATUS</th>
                                <th>DATE UPLOADED</th>
                                <th style="background-color:#2ecc71;color:white">DATE NEEDED</th>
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
										  s.so_number,
										  s.cust_name,
										  s.prject_name,
										  GROUP_CONCAT(c.`item_number`) AS item_number,
										  GROUP_CONCAT(i.`prod_line`) AS prod_line,
										  u.`username` AS cad 
										FROM
										  control_number c 
										  LEFT JOIN so_number s 
											ON c.so_number = s.so_number 
										  LEFT JOIN USER u 
											ON c.`user_id` = u.`user_id` 
										  LEFT JOIN item i 
											ON c.`item_number` = i.`item_number` 
											AND c.`so_number` = i.`so_number` 
										WHERE c.new_ctrl = 'no' 
										  AND c.is_assign = '0' 
										  AND s.status = 'pending' 
										  AND i.`status` = 'pending'
										GROUP BY c.ctrl_num 
										ORDER BY - c.`date_needed` DESC,
										  c.`date_needed` DESC    
								";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						$error = '';
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
								if($row_so['rcvd_by']!=""&&$row_so['is_approved']=='yes'){
									$ctrl_num = $row_so['ctrl_num'];
								
						?>
                            <tr <?php if($row_so['is_rush']==1){ ?>style="background-color:#ffcccd" <?php } ?>>
                                <td><b><?php echo $row_so['so_number']; ?></b></td>
                                <td><b><?php echo $row_so['cust_name']; ?></b></td>
                                <td><b><?php echo $row_so['prject_name']; ?></b></td>
                                <td><b><?php echo strtoupper($row_so['ctrl_num']); ?></b></td>
                                <td><?php echo $row_so['item_number']; ?></td>

                                <td>
                                    <a class="btn btn-success"
                                        href="../view_upload.php?filename=<?php echo $row_so['dwg']; ?>"><?php echo $row_so['dwg'] ; ?></a>
                                    <?php if($row_so['dwg1']!=''){ ?>
                                    <a class="btn btn-success"
                                        href="../view_upload2.php?filename=<?php echo $row_so['dwg1']; ?>"><?php echo $row_so['dwg1'] ; ?></a>
                                    <?php } ?>
                                    <?php if($row_so['dwg2']!=''){ ?>
                                    <a class="btn btn-success"
                                        href="../view_upload3.php?filename=<?php echo $row_so['dwg2']; ?>"><?php echo $row_so['dwg2'] ; ?></a>
                                    <?php } ?>
                                </td>
                                <td><a class="btn btn"
                                        href="../download_dxf.php?filename=<?php echo $row_so['dxf_file']; ?>"><i
                                            class="icon icon-download-alt"></a></td>
                                <td><?php echo strtoupper($row_so['cad']); ?></td>
                                <td><?php echo getStatus($row_so['status']); ?></td>
                                <td><?php echo $row_so['date']; ?></td>
                                <td style="background-color:#2ecc71;color:white;font-size:15px"><?php echo $row_so['date_needed']; ?>
                                </td>
                                <td><?php echo $row_so['remarks']; ?></td>
                                <td><?php echo $rush_status = ($row_so['is_rush']==1)?'YES':'NO' ?></td>
                                <td><a class="btn btn-icon-pg"
                                        onclick="approveControl('<?php echo $row_so['ctrl_num'] ?>','<?php echo $row_so['so_number'] ?>','<?php echo $row_so['date_needed']; ?>','<?php echo $row_so['prod_line']; ?>')"><i
                                            class="icon-user"></i></a></td>
                            </tr>
                            <?php
								}else{
									$error = "You must accept the control number!";
								}
				   			}
						}else{
							echo 'No control number';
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
        <div class="widget-content">
            <div class="row-fluid">
                <div class="span12">

                    <div id="modal-estimated-date" class="modal hide">
                        <div class="modal-header">
                            <button data-dismiss="modal" class="close" type="button">×</button>
                            <h5 class="modal-title">ASSIGN CONTROL NUMBER</h5>
                        </div>
                        <div class="modal-body">
                            <form action="#" class="form-accept form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">Control Number</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="ctrl_num"
                                            name="ctrl_num" readonly class="span12" />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">So Number</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="so_num" name="so_num"
                                            readonly class="span12" />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">PERSON IN CHARGE :</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="person" name="person"
                                            class="span12" />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">MACHINE :</label>
                                    <div class="controls">
                                        
                                        <label>
                                            <input type="radio" name="machine" value="amada1" />
                                            AMADA 1</label>
                                        <label>
                                            <input type="radio" name="machine" value="amada2" />
                                            AMADA 2</label>
                                            <label>
                                        <input type="radio" name="machine" value="amada3" />
                                            AMADA3</label>    
                                        <label>
                                            <input type="radio" name="machine" value="tailift" />
                                            TAILIFT</label>


                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">PRODUCT LINE</label>
                                    <div class="controls">
                                        <textarea class="span11" id="prodline" readonly></textarea>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">FHE DATE NEEDED</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="date" id="dateneeded"
                                            name="dateneeded" class="span12" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">SHEET :</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="number" id="sheet" name="sheet"
                                            class="span3" />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">ESTIMATED FINISH DATE</label>
                                    <div class="controls">
                                        <input type="date" id="edate" name="edate" class="span12" />
                                    </div>
                                </div>

                        </div>
                        </form>
                        <div class="modal-footer"> <a class="btn btn-primary" id="btn_accept">Confirm</a> <a
                                data-dismiss="modal" class="btn" href="#">Cancel</a> </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr />
</div>


<script>
function approveControl(control, so_number, dateneeded, prod_line) {
    /*$('.form-accept input').each(function(){
    	$(this).each(function(){
    		$(this).val('')
    	})
    })*/
    $('#ctrl_num').val(control);
    $('#so_num').val(so_number);
    $('#dateneeded').val(dateneeded);
    $('#prodline').val(prod_line);
    $('#modal-estimated-date').modal();
}

function popOver(ctrlnum) {
    $('#example' + ctrlnum).popover();
}
$(document).ready(function() {
    $('.table').DataTable();

    function countA() {
        $.ajax({
            type: "POST",
            url: "process/countA.php",
            success: function(data) {
                $('#totala').val(data)
            }
        })
    }
    $('#btn_accept').click(function() {
        var e_control_number = $('#ctrl_num').val();
        var so_num = $('#so_num').val();
        var person = $('#person').val();
        var sheet = $('#sheet').val();
        //var machine = $('input[name="machine"]:checked').val();
        var edate = $('#edate').val();
        var isInput = false;
        $('.form-accept input[type="text"],input[type="date"]').each(function() {
            $(this).each(function() {
                if ($(this).val() == '') {
                    isInput = true;
                }
            })
        })
        if (person == '') {
            alert("Please complete the form!");
        } else if (sheet == '') {
            alert("Please complete the form!");
        } else if (edate == '') {
            alert("Please complete the form!");
        } else if (!$('input[name=machine]:checked').is(':checked')) {
            alert("Please complete the form!");
        } else {
            var conf = confirm("Are you sure you want to approve control number ?");
            if (conf) {
                //$('tr:contains('+e_control_number+')').closest('tr').hide();
                //alert($('input[name=radios]:checked').val())
                $.ajax({
                    type: 'POST',
                    url: 'process/insert_assign.php',
                    data: $('.form-accept').serialize(),
                    success: function(data) {
                        if (data == 1) {
                            alert("Successfully Approved")
                            $('tr:contains(' + e_control_number + ')').closest('tr').hide()
                        } else {
                            alert("Control number was already exist!");
                        }
                        $('#modal-estimated-date').modal('toggle');

                    }
                })

            }
        }
    })

    $


})
</script>

<?php
  }else{
	  header("location:../index.php");
  }
?>