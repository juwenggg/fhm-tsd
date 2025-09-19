<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
	  include("include/functions.php");
	   include("include/cookie.php");
?>
<div class="row-fluid">
    <div class="widget-box">
        <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
            <h5>LIST OF CONTROL NUMBER IN ITEM</h5>
        </div>
        <div class="widget-content">
            <div class="row-fluid">
                <div class="span12 table-responsive" style="overflow-y:auto">
                    <table id="tbl_update" class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>SO NUMBER</th>
                                <th>ITEM NUMBER</th>
                                <th>CONTROL NUMBER</th>
                                <th>TARGET DATE</th>
                                <th>FHE DATE NEEDED</th>
                                <th>ASSIGNED TO</th>
                                <th>DATE ASSIGNED</th>
                                <th>DATE RE - ASSIGNED</th>
                                <th>REASON</th>
                                <th>MACHINE</th>
                                <th>RUSH</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
						$sql_ctrlnum = "
									SELECT 
									  a.*,
									  c.is_rush,
									  c.items,
									  c.date_needed ,
									  ae.estimated_date
									FROM
									  assign_ctrl a 
									  LEFT JOIN 
										(SELECT 
										  c.`ctrl_num`,
										  c.`date_needed`,
										  c.`is_rush`,
										  GROUP_CONCAT(c.`item_number`) AS items 
										FROM
										  control_number c 
										  LEFT JOIN so_number s 
											ON c.`so_number` = s.`so_number` 
										WHERE s.`status` = 'pending' 
										GROUP BY c.ctrl_num) AS c 
										ON a.`ctrl_number` = c.ctrl_num 
									  LEFT JOIN accubend_estimated_date_finished ae 
										ON a.`ctrl_number` = ae.`control_number` 
									WHERE a.`is_finished` = 'no' 
									GROUP BY a.`ctrl_number`
									ORDER BY - c.`date_needed` DESC,
									  c.`date_needed` DESC 
										

								
						";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
								$ctrl = $row_so['ctrl_number'];
						?>
                            <tr <?php if($row_so['is_rush']==1){ ?>style="background-color:#ffcccd" <?php } ?>>
                                <td><?php echo $row_so['so_number']; ?></td>
                                <td><?php echo $row_so['items'] ?> </td>
                                <td><?php echo $row_so['ctrl_number']; ?></td>
                                <td style="background-color:#2ecc71;color:white">
                                    <b><?php echo $row_so['estimated_date']; ?></b></td>
                                <td style="background-color:#2ecc71;color:white">
                                    <b><?php echo $row_so['date_needed']; ?></b></td>
                                <td><?php echo ucfirst($row_so['assign_to']); ?></td>
                                <td><?php echo $row_so['assign_date']; ?></td>
                                <td><?php echo $row_so['date_reassign']; ?></td>
                                <td><?php echo $row_so['remarks']; ?></td>
                                <td><?php echo strtoupper($row_so['machine']); ?></td>
                                <td><?php echo $rush_status = ($row_so['is_rush']==1)?'YES':'NO' ?></td>
                                <td><input type="button"
                                        onclick="finish('<?php echo $row_so['ctrl_number'] ?>','<?php echo $row_so['so_number'] ?>')"
                                        id="finish" class="btn" value="FINISH" />
                                    <a class="btn btn-info"
                                        onclick="updateAssign('<?php echo $row_so['ctrl_number'] ?>','<?php echo $row_so['so_number'] ?>','<?php echo $row_so['assign_to']; ?>','<?php echo $row_so['machine']; ?>','<?php echo $row_so['estimated_date']; ?>','<?php echo $row_so['totalsheet']; ?>')">UPDATE</a>
                                </td>
                            </tr>
                            <?php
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
                            <form class="form-accept form-horizontal">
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
                                            <input type="radio" name="machine" id="tc2020" value="tc2020" />
                                            TC2020</label>
                                        <label>
                                            <input type="radio" name="machine" id="amada1" value="amada1" />
                                            AMADA 1</label>
                                        <label>
                                            <input type="radio" name="machine" id="amada2" value="amada2" />
                                            AMADA 2</label>
                                        <label>
                                            <input type="radio" name="machine" id="tailift" value="tailift" />
                                            TAILIFT</label>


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
                                    <label class="control-label">Reason</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="reason"
                                            name="reason" />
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
function finish(control_number, so_number) {
    var conf = confirm("Confirm finish on control number " + control_number + " ?");
    if (conf) {
        $.ajax({
            type: 'post',
            url: 'process/finished.php',
            data: {
                control_number: control_number,
                so_number: so_number
            },
            success: function(data) {
                if (data == 1) {
                    $('tr:contains(' + control_number + ')').children().hide('slow');
                }
            },
            beforeSend: function() {
                $('#finish' + control_number).attr('disabled', 'disabled');
                $('#finish' + control_number).val("Loading...")
            }

        })
    }
}

function updateAssign(ctrl_num, so_num, pic, machine, edate, sheet) {
    $('#ctrl_num').val(ctrl_num);
    $('#so_num').val(so_num);
    $('#person').val(pic);
    $('#edate').val(edate);
    $('#sheet').val(sheet)
    switch (machine) {
        case 'tc2020':
            $('#tc2020').attr('checked', 'checked')
            break;
        case 'amada1':
            $('#amada1').attr('checked', 'checked')
            break;
        case 'amada2':
            $('#amada2').attr('checked', 'checked')
            break;
        case 'tailift':
            $('#tailift').attr('checked', 'checked')
            break;
    }
    $('#modal-estimated-date').modal();
}
$(document).ready(function() {
    $('.data-table').dataTable({
        "bJQueryUI": true,
        "sPaginationType": "full_numbers",
        "sDom": '<""l>t<"F"fp>'
    });
    $('#btn_accept').click(function() {
        var e_control_number = $('#ctrl_num').val();
        var person = $('#person').val();
        var sheet = $('#sheet').val();
        var edate = $('#edate').val();

        var isInput = false;
        /*$('.form-accept input[type="text"],input[type="date"]').each(function(){
        	$(this).each(function(){
        		if($(this).val()==''){
        			isInput = true;
        		}
        	})
        })*/
        if (person == '') {
            alert("Please complete the form!");
        } else if (sheet == '') {
            alert("Please complete the form!");
        } else if (edate == '') {
            alert("Please complete the form!");
        } else if (!$('input[name=machine]:checked').is(':checked')) {
            alert("Please complete the form!");
        } else {
            var conf = confirm("Are you sure you want to update this?");
            if (conf) {
                $.ajax({
                    type: 'POST',
                    url: 'process/updateAssign.php',
                    data: $('.form-accept').serialize(),
                    success: function(data) {
                        if (data == 1) {
                            alert("Successfully Updated!")
                            $('tr:contains(' + e_control_number + ')').closest('tr')
                                .children().eq(3).html($('#edate').val());
                            $('tr:contains(' + e_control_number + ')').closest('tr')
                                .children().eq(4).html($('#person').val());
                            $('tr:contains(' + e_control_number + ')').closest('tr')
                                .children().eq(7).html($('#reason').val());
                            $('tr:contains(' + e_control_number + ')').closest('tr')
                                .children().eq(8).html($('input[name=machine]:checked')
                                .val());
                        } else {
                            alert(data);
                        }
                        $('#modal-estimated-date').modal('toggle');

                    }
                })
            }
        }
    })
})
</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>