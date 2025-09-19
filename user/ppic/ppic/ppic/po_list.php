<?php
  session_start();
  include("../../connection/connection.php");
	 if(isset($_SESSION['username'])&&$_SESSION['department']=="ppic"){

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
	include("include/functions.php");
	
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
                        <h5>LIST OF PO NUMBER</h5>
                    </div>
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="widget-content">
                                <div class="row-fluid">
								<div class="span9"></div> 
								<div class="span3">
                                        <label class="control-label">STATUS</label>
                                        <select id="status" name="status" class="form-control">
											<option value="ordered">ORDERED</option>
											<option value="pd">PARTIAL RECEIVED</option>
											<option value="fd">FULLY RECEIVED</option>
										</select>
                                              <!--  <input type="radio" name="radios" id="ordered" value="ordered" />
                                                ORDERED
                                            
                                                <input type="radio" name="radios" id="pd" value="pd" />
                                                PARTIAL RECEIVED
                                            
                                                <input type="radio" name="radios" id="fd" value="fd" />
                                                FULLY RECEIVED-->
											<button type="submit" class="btn btn-primary" id="btn_update">UPDATE</button>
								</div>



                                    
                                    <table id="mytable" class="table table-bordered table-striped data-table">
                                        <thead>
                                            <tr>
                                                <th width="5%">Select All <input type="checkbox" class="all"></th>
                                                <th>PO NUMBER</th>
                                                <th>ETAC DATE</th>
                                                <th>DAYS REMARKS</th>
                                                <th>FILE</th>
                                                <th width="5%">STATUS</th>
                                                <th>REMARKS</th>
                                                <th width="50%">MO NUMBER</th>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
						$sql = "SELECT * from po_number";
						$result = mysqli_query($con,$sql);
						$count = mysqli_num_rows($result);
						if($count!=0){
							while($row = mysqli_fetch_assoc($result)){
								$stats = $row['status'];
								$po_number = $row['po_number']; 
						?>
                                            <tr id="po_table<?php echo $row['po_number'] ?>">
                                                <td><input class="form-check-input" type="checkbox"
                                                        value="<?=$row['po_number']?>" name="mdl_ponumber"
                                                        id="mdl_ponumber"></td>
                                                <td><input type="text" class="span11" id="mdl_ponum"
                                                        value="<?=$row['po_number'] ?>" /></td>
                                                <td><input type="date" class="span11" id="mdl_etac"
                                                        value="<?= $row['po_dueDate'] ?>" /></td>
                                                <td>
                                                    <?php
										if($stats=='ordered'||$stats=='pd'){ 
											echo getDaysRemaining($today,$row['po_dueDate'])." Days";
										}
									?>
                                                </td>
                                                <td><a class="btn btn-mini"
                                                        onClick="viewPoPdf('<?php echo $row['po_pdfFile'] ?>')"><?php echo $row['po_pdfFile'] ?></a>
                                                </td>
                                                <td>
                                                    <span
                                                        id="tbl_stats<?php echo $row['po_number'] ?>"><?php echo getStatus($row['status']) ?></span>

                                                    <!--<a onClick="updateStatus('<?php echo $row['po_number'] ?>','<?php echo $row['po_dueDate'] ?>','<?php echo $row['status'] ?>','<?php echo $row['remarks']; ?>')" class="btn btn-mini btn-info pull-right">
										<span class="icon icon-pencil"></span>
									</a>-->

                                                </td>
                                                <td><textarea class="span11"
                                                        id="mdl_remarks"><?=$row['remarks']; ?></textarea></td>
                                                <td>
                                                    <?php
										$sql1 = "SELECT mo_number from mo_po WHERE po_number = '$po_number'";
										$rs = mysqli_query($con,$sql1);
										while($r = mysqli_fetch_assoc($rs)){
										?>
                                                    <a class="btn btn-mini"
                                                        onClick="viewMo('<?php echo $r['mo_number'] ?>')"><?php echo $r['mo_number'] ?></a>
                                                    <?php	
										}
									?>
                                                </td>
                                                <td>
                                                    <?php if($stats=='ordered'){ ?>
                                                    <a class="btn btn-danger icon icon-trash"
                                                        onClick="deletePo('<?php echo $row['po_number'] ?>')"></a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php    		
							}
						}
								
						
					
						?>
                                        <tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End-Chart-box-->
            </div>
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-content">
                            <div class="modal fade" id="mdlStatus" role="dialog">
                                <div class="modal-dialog">

                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h4 class="modal-title">UPDATE PO STATUS</h4>
                                        </div>
                                        <div class="modal-body">
                                            <form action="#" class="form-horizontal" id="update_form">
                                                <div class="control-group">
                                                    <label class="control-label">PO NUMBER</label>
                                                    <div class="controls">
                                                        <input type="hidden" class="span11" id="mdl_ponumber" />
                                                        <input type="text" class="span11" id="mdl_ponum" />
                                                    </div>
                                                </div>
                                                <div class="control-group">
                                                    <label class="control-label">ETAC DATE</label>
                                                    <div class="controls">
                                                        <input type="date" class="span11" id="mdl_etac" />
                                                    </div>
                                                </div>
                                                <div class="control-group">
                                                    <label class="control-label">STATUS</label>
                                                    <div class="controls">
                                                        <label>
                                                            <input type="radio" name="radios" id="ordered"
                                                                value="ordered" />
                                                            ORDERED</label>
                                                        <label>
                                                            <input type="radio" name="radios" id="pd" value="pd" />
                                                            PARTIAL RECEIVED</label>
                                                        <label>
                                                            <input type="radio" name="radios" id="fd" value="fd" />
                                                            FULLY RECEIVED</label>

                                                    </div>
                                                </div>
                                                <div class="control-group">
                                                    <label class="control-label">REMARKS</label>
                                                    <div class="controls">
                                                        <textarea class="span11" id="mdl_remarks"></textarea>
                                                    </div>
                                                </div>

                                                <div class="form-actions">
                                                    <button type="submit" class="btn btn-primary span11" id="btn_update"
                                                        disabled>UPDATE</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default"
                                                data-dismiss="modal">Close</button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>

    <!--End-breadcrumbs-->
    <hr />

    <!--end-main-container-part-->

    <!--Footer-part-->

    <div class="row-fluid">
        <div id="footer" class="span12"><a href="#">Fujihaya Electric</a> </div>
    </div>

    <!--end-Footer-part-->

    <script src="js/matrix.js"></script>
    <!--<script src="js/matrix.tables.js"></script>-->
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
    var oTable = $('#mytable').DataTable({
        "bJQueryUI": true,
        "sPaginationType": "full_numbers",
        "sDom": '<""l>t<"F"fp>'
    });


    $('.all').change(function() {
        if ($(this).prop('checked')) {
            oTable.$('input[type="checkbox"]').each(function() {
                $(this).prop('checked', true);
            });
        } else {
            oTable.$('input[type="checkbox"]').each(function() {
                $(this).prop('checked', false);
            });
        }
    });


    function viewpdf(so, items) {
        var files = $('#upload' + so + items).html();
        window.open("view_upload.php?filename=" + files);
    }

    function viewPoPdf(po_files) {
        window.open("viewPo_pdf.php?filename=" + po_files);
    }

    function viewMo(mo_number) {
        window.open("mo.php?mo_number=" + mo_number);
    }

    function deletePo(po_number) {
        var conf = confirm("Are you sure you want to delete po number " + po_number + " ?");
        if (conf == true) {
            $.ajax({
                type: "post",
                url: "process/delete_ponumber.php",
                data: {
                    po_number: po_number
                },
                success: function(data) {
                    if (data == 1) {
                        alert("Successfully Deleted");
                        location.reload(true);
                    }
                    //alert(data);

                }

            })
        }
    }

    function updateStatus(po_number, etac_date, status, remarks) {
        $('#mdl_ponumber').val(po_number)
        $('#mdl_ponum').val(po_number)
        $('#mdl_etac').val(etac_date);
        $('#mdl_remarks').val(remarks);
        switch (status) {
            case 'ordered':
                $('#ordered').attr('checked', 'checked')
                break;
            case 'pd':
                $('#pd').attr('checked', 'checked')
                break;
            case 'fd':
                $('#fd').attr('checked', 'checked')
                break;

        }
        //$('#ordered').prop('checked','checked')
        $('#mdlStatus').modal();

    }
    $(document).ready(function() {
        $('#btn_update').click(function() {
            var item = new Array();
            var err = false;
            var stats = $('#status').val();
            oTable.$('input[name=mdl_ponumber]:checked').each(function() {
                var mdl_ponumber = $(this).val();
                var mdl_ponum = $(this).closest('tr').children().eq(1).find('input').val();
                var mdl_etac = $(this).closest('tr').children().eq(2).find('input').val();
                var mdl_remarks = $(this).closest('tr').children().eq(6).find('textarea').val();
                item.push({
                    mdl_ponumber: mdl_ponumber,
                    mdl_ponum: mdl_ponum,
                    mdl_etac: mdl_etac,
                    mdl_remarks: mdl_remarks,
                    stats: stats
                });
                if (mdl_etac == '' || mdl_ponum == '') {
                    err = true;
                }
            })

            var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
            var firstDate = new Date();
            var secondDate = new Date(mdl_etac);

            var diffDays = Math.round(Math.abs((secondDate.getTime() - firstDate.getTime()) / (
            oneDay)));
            var days_res;

            if (err) {
                alert("Please complete the form");
            } else if (item.length == 0) {
                alert("Select PO");
            } else if (stats == undefined) {
                alert("Please select status");
            } else {
                console.log(item);
                var conf = confirm("Are you sure want to update this ?");
                if (conf) {

                    $.ajax({
                        type: "post",
                        url: "process/update_po.php",
                        data: {
                            item: item
                        },
                        success: function(data) {
                            if (data == 1) {
                                alert("Successfully Updated!");
                                if (firstDate > secondDate) {
                                    days_res = "-" + diffDays;
                                } else {
                                    days_res = diffDays;
                                }
                                /*$('#po_table'+mdl_ponumber).children().eq(0).html(mdl_ponum)
                                if(stats!='fd'){
                                	$('#po_table'+mdl_ponumber).children().eq(4).html("");
                                }else{
                                	$('#po_table'+mdl_ponumber).children().eq(4).html(getstats(stats))
                                }
                                $('#po_table'+mdl_ponumber).children().eq(1).html(mdl_etac)
                                
                                $('#tbl_stats'+mdl_ponumber).html(days_res)
                                $('#mdlStatus').modal('toggle');
                                */
                                location.reload();
                            } else {
                                alert(data);
                            }
                        }

                    })
                }

            }



        })

        function getstats(status) {
            var stats;
            switch (status) {
                case 'ordered':
                    stats = "ORDERED";
                    break;
                case 'pd':
                    stats = "PARTIALLY RECEIVED";
                    break;
                case 'fd':
                    stats = "FULLY RECEIVED";

                    break;

            }
            return stats;
        }

    })
    </script>
    <?php

}else{
	  header("location:../index.php");
  }
?>

</body>

</html>