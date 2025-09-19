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
            <h5>LIST CONTROL NUMBER</h5>
        </div>
        <div class="widget-content">
            <div class="row-fluid">
                <div class="span12">
                    <table class="table table-bordered table-striped data-table">
                        <thead>
                            <tr>
                                <th>SO NUMBER</th>
                                <th>ITEM NUMBER</th>
                                <th>CONTROL NUMBER</th>
                                <th>DRAWING</th>
                                <th>DXF FILE</th>
                                <th>DRAW BY</th>
                                <th>DRAWING STATUS</th>
                                <th>DATE UPLOADED</th>
                                <th style="background-color:#2ecc71;color:white">DATE NEEDED</th>
                                <th>MFG DATE APPROVED</th>
                                <th>REMARKS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
						$sql_ctrlnum = "
										SELECT 
										  c.*,
										  GROUP_CONCAT(c.`item_number`) AS item_number ,
										  u.`username` AS cad
										FROM 
										  control_number c 
										  LEFT JOIN so_number s 
											ON c.so_number = s.so_number 
										  LEFT JOIN USER u 
										  ON 
										  c.`user_id` = u.`user_id`  
										WHERE (c.rcvd_by = '' 
											OR c.rcvd_by IS NULL) 
										  AND c.is_approved = 'yes' 
										  AND s.status = 'pending' 
										  AND is_rush = '0' 
										GROUP BY c.ctrl_num 
										ORDER BY -c.`date_needed` DESC, c.`date_needed` DESC   
									";
						$result_ctrlnum = mysqli_query($con,$sql_ctrlnum);
						if(mysqli_num_rows($result_ctrlnum)>0){
							while($row_so = mysqli_fetch_assoc($result_ctrlnum)){
					?>
                            <tr>
                                <td><b><?php echo $row_so['so_number']; ?></b></td>
                                <td><?php echo $row_so['item_number']; ?></td>
                                <td><b><?php echo $row_so['ctrl_num']; ?></b></td>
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
                                <td><a class="btn btn-info"
                                        href="../download_dxf.php?filename=<?php echo $row_so['dxf_file']; ?>">download</a>
                                </td>
                                <td><?php echo strtoupper($row_so['cad']); ?></td>
                                <td><?php echo getStatus($row_so['status']); ?></td>
                                <td><?php echo $row_so['date']; ?></td>
                                <td style="background-color:#2ecc71;color:white"><?php echo $row_so['date_needed']; ?>
                                </td>
                                <td><?php echo $row_so['mfg_dateapproved']; ?></td>
                                <td><?php echo $row_so['remarks']; ?></td>
                                <td><input type="button" class="btn btn-info" value="APPROVE"
                                        onclick="approveControl('<?php echo $row_so['ctrl_num'] ?>','<?php echo $row_so['ctrl_id'] ?>')" /><input
                                        type="button" class="btn btn-danger" value="DISAPPROVE"
                                        onclick="disapproveControl('<?php echo $row_so['ctrl_num'] ?>')" /></td>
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
                    <div id="myModal" class="modal hide">
                        <div class="modal-header">
                            <button data-dismiss="modal" class="close" type="button">×</button>
                            <h5 class="modal-title">DISAPPROVE CONTROL NUMBER</h5>
                        </div>
                        <div class="modal-body">
                            <div class="control-group">
                                <label class="control-label">CONTROL NUMBER</label>
                                <div class="controls">
                                    <span class="add-on bg_lg"></span><input type="text" id="n_control_number"
                                        class="span12" readonly />
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label">REMARKS</label>
                                <div class="controls">
                                    <span></span><input type="text" id="remarks" class="span12" />
                                    <p id="uploaderror"></p>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="button" id="btn_disapprove" class="btn btn-success">DISAPPROVE</button>
                            </div>
                        </div>
                    </div>
                    <div id="modal-estimated-date" class="modal hide">
                        <div class="modal-header">
                            <button data-dismiss="modal" class="close" type="button">×</button>
                            <h5 class="modal-title">ESTIMATED FINISH DATE</h5>
                        </div>
                        <div class="modal-body">
                            <form class="form-accept">

                                <div class="control-group">
                                    <label class="control-label">CONTROL NUMBER</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="e_control_number"
                                            name="e_control_number" class="span12" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">DATE</label>
                                    <div class="controls">
                                        <span></span><input type="date" id="edate" name="edate" class="span12" />
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="button" id="btn_accept" class="btn btn-success">ACCEPT</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr />
    <script>
    function approveControl(control) {
        var conf = confirm("Are you sure you want to approve control number " + control + "?");
        if (conf) {
            $.ajax({
                type: 'POST',
                url: 'process/accept_ctrlnum.php',
                data: {
                    control: control
                },
                success: function(data) {
                    if (data == 1) {
                        alert("Successfully Approved")
                        $('tr:contains(' + control + ')').children().hide();
                    }
                }
            })
        }

        /**/

    }

    function disapproveControl(control) {
        $('#n_control_number').val(control);
        $('#myModal').modal();

    }
    $(document).ready(function() {
        $('#btn_disapprove').click(function(e) {
            e.preventDefault();
            var control_number = $('#n_control_number').val();
            var remarks = $('#remarks').val();
            if (remarks == '') {
                alert("Remarks are required!");
            } else {
                var conf = confirm("Are you sure you want to disapprove control number " +
                    control_number + "?");
                if (conf) {
                    $.ajax({
                        type: 'POST',
                        url: 'process/disapprove_ctrlnum.php',
                        data: {
                            control_number: control_number,
                            remarks: remarks
                        },
                        success: function(data) {
                            if (data == 1) {
                                $('#myModal').modal('toggle');
                                alert("Successfully Disapproved")
                                $('tr:contains(' + control_number + ')').children().hide();
                            }
                        }
                    })
                }
            }
        })
        $('#btn_accept').click(function() {
            var e_control_number = $('#e_control_number').val();
            var isInput = false;
            $('.form-accept input').each(function() {
                $(this).each(function() {
                    if ($(this).val() == '') {
                        isInput = true;
                    }
                })
            })
            if (isInput) {
                alert("Please complete the form!");
            } else {
                var conf = confirm("Are you sure you want to approve control number ?");
                if (conf) {
                    $.ajax({
                        type: 'POST',
                        url: 'process/accept_ctrlnum.php',
                        data: $('.form-accept').serialize(),
                        success: function(data) {
                            if (data == 1) {
                                alert("Successfully Approved")
                                $('tr:contains(' + e_control_number + ')').children()
                            .hide();
                            } else {
                                alert("Control number was already exist!");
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