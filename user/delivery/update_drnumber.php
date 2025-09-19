<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Fujihaya</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/uniform.css" />
    <link rel="stylesheet" href="css/select2.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-media.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />

    <style>
    .table tbody tr:hover td,
    .table tbody tr:hover th {
        background-color: #eeeeea;
    }
    </style>
</head>

<body>

    <!--Header-part-->
    <div id="header">
        <h1></h1>
    </div>
    <!--close-Header-part-->


    <!--top-Header-menu-->

    <?php
	include("include/header.php");

?>
    <!--close-top-Header-menu-->

    <!--sidebar-menu-->
    <?php
	include("include/sidebar.php");

?>
    <!--sidebar-menu-->

    <!--main-container-part-->
    <!--main-container-part-->
    <div id="content">
        <!--breadcrumbs-->
        <div id="content-header">

            <?php include("include/home.php")?>
        </div>
        <!--End-breadcrumbs-->

        <!--Action boxes-->
        <div class="container-fluid">

            <!--End-Action boxes-->

            <!--Chart-box-->
            <div class="row-fluid">
                <div class="widget-box">
                    <div class="widget-title bg_lg"><span class="icon"><i class="icon-signal"></i></span>
                        <h5>UPDATE DELIVERY RECEIPT</h5>
                    </div>
                    <div class="row-fluid">
                        <div class="widget-content">
                            <div class="row-fluid">
                                <div class="span12">
								<table class="table table-bordered table-striped data-table">
									<thead>
										<tr>
											<th></th>
											<th>DR NUMBER</th>
											<th>DR DATE</th>
											<th>DR QTY</th>
											<th>SO NUMBER</th>
											<th>CUSTOMER NAME</th>
											<th>PROJECT NAME</th>
											<th>ITEM NUMBER</th>
											<th>ACCOUNTING STATUS</th>
											<th>UPDATE</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$sql = "
                                        SELECT 
                                            d.*,
                                            s.* 
                                        FROM
                                            delivery_receipt AS d 
                                            LEFT JOIN so_number AS s 
                                            ON d.so_number = s.so_number 
                                        WHERE d.is_delivered = 'no' 
                                            AND ctrl_num IS NOT NULL 
                                            
											  ";
										$result_select = mysqli_query($con,$sql);
										if(mysqli_num_rows($result_select)>0){
											while($row_select = mysqli_fetch_assoc($result_select)){
										?>
										<tr id="tr_list<?php echo $row_select['delivery_id']; ?>">
											<td><input type="checkbox" id="chk_drid" value="<?php echo $row_select['delivery_id']; ?>"></td>
											<td id="tbl_drnum<?php echo $row_select['delivery_id']; ?>"><?php echo $row_select['dr_number']; ?></td>
											<td id="tbl_drdate<?php echo $row_select['delivery_id']; ?>"><?php echo $row_select['dr_date']; ?></td>
											<td><?php echo $row_select['dr_qty']; ?></td>
											<td style="background-color:#3498db;color:white"><?php echo $row_select['so_number']; ?></td>
											<td style="background-color:#3498db;color:white"><?php echo $row_select['cust_name']; ?></td>
											<td style="background-color:#3498db;color:white"><?php echo $row_select['prject_name']; ?></td>
											<td style="background-color:#3498db;color:white"><?php echo $row_select['item_number']; ?></td>
											<td><?php echo ($row_select['is_approved']=='yes')?'Approved':'For Approval'; ?></td>
											<td>
												<button class="btn btn-info" data-toggle="modal" data-target="#mdl_dr"
													onclick="updateDr('<?php echo $row_select['delivery_id']; ?>','<?php echo $row_select['dr_number']; ?>','<?php echo $row_select['dr_date']; ?>','<?php echo $row_select['so_number']; ?>'	,'<?php echo $row_select['item_number']; ?>','<?php echo $row_select['dr_qty']; ?>')">
													<span class="icon icon-pencil"></span>
												</button>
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
            </div>
            <div class="row-fluid">
                <div class="widget-box">
                    <div class="row-fluid">
                        <div class="widget-content">
                            <div class="row-fluid">
                                <div class="span12">
                                    <button class="btn btn-primary" id="btn_updatedr">UPDATE DR NUMBER</button>
                                 </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="mdl_dr" class="modal fade">
                <div class="modal-header">
                    <button data-dismiss="modal" class="close" type="button">×</button>
                    <h3>UPDATE DELIVERY RECEIPT</h3>
                </div>
                <div class="modal-body">
                    <div class="control-group">
                        <label class="control-label">DR NUMBER</label>
                        <div class="controls">
                            <input type="hidden" class="span3" id="mdl_drid">
                            <input type="text" class="span3" id="mdl_drnum">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">DR DATE</label>
                        <div class="controls">
                            <input type="date" class="span3" id="mdl_drdate" />
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">SO NUMBER</label>
                        <div class="controls">
                            <input type="text" class="span3" id="mdl_sonum" disabled />
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">ITEM NUMBER</label>
                        <div class="controls">
                            <input type="text" class="span3" id="mdl_item" disabled />
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">QTY</label>
                        <div class="controls">
                            <input type="text" class="span3" id="mdl_qty" disabled />
                        </div>
                    </div>

                </div>
                <div class="modal-footer"> <button class="btn btn-primary" id="btn_update">UPDATE</button> <a
                        data-dismiss="modal" class="btn" href="#">Cancel</a> </div>
            </div>
            <div id="mdl_updatedr" class="modal fade">
                <div class="modal-header">
                    <button data-dismiss="modal" class="close" type="button">×</button>
                    <h3>UPDATE DELIVERY RECEIPT</h3>
                </div>
                <div class="modal-body">
                    <div class="control-group">
                        <label class="control-label">DR NUMBER</label>
                        <div class="controls">
                            <input type="text" class="span3" id="mdl_newdrnum">
                        </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label">DR DATE</label>
                        <div class="controls">
                            <input type="date" class="span3" id="mdl_newdrdate" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer"> <button class="btn btn-primary" id="btn_drselected">UPDATE</button> <a
                        data-dismiss="modal" class="btn" href="#">Cancel</a> </div>
            </div>
            <!---modal-->



            <!--End-breadcrumbs-->
            <hr />

            <!--end-main-container-part-->

            <!--Footer-part-->

            <div class="row-fluid">
                <div id="footer" class="span12"><a href="#">Fujihaya Electric </a> </div>
            </div>

            <!--end-Footer-part-->

            <script src="js/jquery.min.js"></script>
            <script src="js/jquery.ui.custom.js"></script>
            <script src="js/bootstrap.min.js"></script>
            <script src="js/jquery.uniform.js"></script>
            <script src="js/select2.min.js"></script>
            <script src="js/jquery.dataTables.min.js"></script>
            <script src="js/matrix.js"></script>
            <script src="js/matrix.tables.js"></script>
            <script>
            function updateDr(dr_id, dr_number, dr_date, dr_so, dr_item, dr_qty) {
                $('#mdl_drid').val(dr_id);
                $('#mdl_drnum').val(dr_number);
                $('#mdl_drdate').val(dr_date);
                $('#mdl_sonum').val(dr_so);
                $('#mdl_item').val(dr_item);
                $('#mdl_qty').val(dr_qty);
            }

            $(document).ready(function() {
				var table =  $('table').dataTable();
                $('#btn_update').attr('disabled', 'disabled');
                $('#mdl_drnum').keyup(function() {
                    $('#btn_update').removeAttr('disabled');
                })
                $('#mdl_drdate').click(function() {
                    $('#btn_update').removeAttr('disabled');
                })
                $('#btn_update').click(function() {
                    //alert("Hi");
                    var mdl_drid = $('#mdl_drid').val();
                    var mdl_drnum = $('#mdl_drnum').val();
                    var mdl_drdate = $('#mdl_drdate').val();
                    var mdl_sonum = $('#mdl_sonum').val();
                    var mdl_item = $('#mdl_item').val();
                    var mdl_qty = $('#mdl_qty').val();

                    if (mdl_drnum == '') {
                        alert("Please input the dr number");
                    } else if (mdl_drdate == '') {
                        alert("Please input the dr date");
                    } else {
                        $.ajax({
                            type: 'post',
                            url: 'process/updateSingleDr.php',
                            data: {
                                mdl_drid: mdl_drid,
                                mdl_drnum: mdl_drnum,
                                mdl_drdate: mdl_drdate
                            },
                            success: function(data) {
                                if (data == 1) {
                                    alert("Successfully Updated!");
                                    $('#btn_update').attr('data-dismiss', 'modal');
                                    $('#tbl_drnum' + mdl_drid).html(mdl_drnum);
                                    $('#tbl_drdate' + mdl_drid).html(mdl_drdate);

                                }
                            }
                        })
                    }

                })
                $('#btn_updatedr').click(function() {
                    var dr_item = new Array();
					table.$("input:checked").each(function() {
                        dr_item.push($(this).val());
                    });
                    if (dr_item.length <= 0) {
                        alert("Please select delivery receipt!");
                    } else {
                        $('#mdl_updatedr').modal();
                    }
                })
                
                $('#btn_drselected').click(function() {
                    var dr_item = new Array();
                    var mdl_newdrnum = $('#mdl_newdrnum').val();
                    var mdl_newdrdate = $('#mdl_newdrdate').val();
                    table.$("input:checked").each(function() {
                        dr_item.push($(this).val());
                    });
                    if (dr_item.length <= 0) {
                        alert("Please select delivery receipt!");
                    } else if (mdl_newdrnum == '') {
                        alert("Please complete the form!");
                    } else if (mdl_newdrdate == '') {
                        alert("Please complete the form!");
                    } else {
                        var conf = confirm("Are you sure you want to update this ?");
                        if (conf) {
                            $('#btn_drselected').attr('disabled', 'disabled');
                            $.ajax({
                                type: "POST",
                                url: "process/update_drselected.php",
                                data: {
                                    'dr_item[]': dr_item,
                                    mdl_newdrnum: mdl_newdrnum,
                                    mdl_newdrdate: mdl_newdrdate
                                },
                                success: function(data) {
                                    if (data) {
                                        alert("Successfully Updated!");
                                        $('#btn_drselected').removeAttr('disabled');
                                        $('#btn_drselected').html("UPDATE DR NUMBER")
                                        for (i = 0; i <= dr_item.length; i++) {
                                            $('#tbl_drnum' + dr_item[i]).html(mdl_newdrnum);
                                            $('#tbl_drdate' + dr_item[i]).html(
                                                mdl_newdrdate);
                                        }
                                        $('#mdl_updatedr').modal('toggle');
                                    }

                                },
                                beforeSend: function() {
                                    $('#btn_drselected').html("Loading....")
                                    $('#btn_drselected').attr('disabled', 'disabled');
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

</body>

</html>