<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
	  include("include/cookie.php");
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
</head>

<body>
    <style>
    .modal {
        overflow: visible;
    }

    .modal-body {
        overflow-y: visible !important;
    }
    </style>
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
    <div id="content">
        <!--breadcrumbs-->
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>

        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>LIST OF SALES ORDER</h5>
                        </div>
                        <div class="widget-content">
                            <table class="table table-bordered table-striped data-table">
                                <thead>
                                    <tr>
                                        <th>SO NUMBER</th>
                                        <th>CUSTOMER NAME</th>
                                        <th>PROJECT NAME</th>
                                        <th>SALES ORDER DATE</th>
                                        <th>SALES ENGINEER</th>
                                        <th>PROJECT TYPE</th>
                                        <th>DELETE</th>
                                        <th>EDIT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
							$sql = "SELECT 
							s.*,
							se.*,
							pt.* ,
							i.send_date
						  FROM
							so_number s 
							LEFT JOIN item i 
							  ON s.so_number = i.so_number 
							LEFT JOIN sales_engineer se 
							  ON s.sales_incharge = se.id 
							LEFT JOIN project_type pt 
							  ON s.project_type = pt.pt_id 
						  WHERE s.status = 'pending' AND i.`status` = 'pending'
						  GROUP BY s.so_number ";
							$query = mysqli_query($con,$sql);
							$count = mysqli_num_rows($query);
							if($count!=0){
								while($row = mysqli_fetch_assoc($query)){
									$name=$row['firstname'].' '.$row['lastname'];
						?>
                                    <tr>
                                        <td>
                                            <span
                                                id="span_so<?php echo $row['so_number']; ?>"><?php echo $row['so_number']; ?></span>
                                            <?php if($row['send_date']==""){ ?>
												<a onClick="editSoNumber('<?php echo $row['so_number'];  ?>')"class="btn btn-primary icon icon-pencil pull-right"></a>
											<?php } ?>	
                                        </td>
                                        <td><?php echo $row['cust_name']; ?></td>
                                        <td><?php echo $row['prject_name']; ?></td>
                                        <td><?php echo $row['so_date']; ?></td>
                                        <td><?=strtoupper($name)?></td>
                                        <td><?php echo strtoupper($row['project_type']); ?></td>
                                        <td><a onClick="deleteSoNumber('<?php echo $row['so_number'];  ?>')"
                                                class="btn btn-danger icon icon-trash"></a></td>
                                        <td><a onClick="editSoDetails('<?php echo $row['so_number'];  ?>','<?php echo $row['so_date']; ?>','<?php echo $row['cust_name']; ?>','<?php echo $row['prject_name']; ?>','<?php echo $row['id']; ?>','<?php echo $row['pt_id']; ?>','<?php echo $name; ?>','<?php echo $row['project_type']; ?>')"
                                                class="btn btn-success icon icon-pencil"></td>

                                    </tr>
                                    <?php			
								}
							}
						?>
                                </tbody>
                            </table>

                        </div>
                        <div id="myModal" class="modal hide">
                            <div class="modal-header">
                                <button data-dismiss="modal" class="close" type="button">×</button>
                                <h3>UPDATE SALES ORDER</h3>
                            </div>
                            <div class="modal-body">
                                <form action="#" method="get" class="form-horizontal">
                                    <div class="control-group">
                                        <label class="control-label">SO NUMBER</label>
                                        <div class="controls">
                                            <input type="text" class="span11" id="mdl_sonum" />
                                            <input type="hidden" class="span11" id="mdl_sonumber" />
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="button" id="mdl_btnEdit" class="btn btn-success span12"
                                            disabled>Save</button>
                                    </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>EDIT SALES ORDER</h5>
                        </div>
                        <div class="widget-content">
                            <form id="" action="#" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SALES ORDER NUMBER</label>
                                    <div class="controls">
                                        <input type="text" class="span6" id="edit_sonum" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">SALES ORDER DATE</label>
                                    <div class="controls">
                                        <input type="date" class="span6" id="edit_sodate" />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">CUSTOMER NAME</label>
                                    <div class="controls">
                                        <select id="select_cust">

                                        </select>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">PROJECT NAME</label>
                                    <div class="controls">
                                        <select id="select_proj">

                                        </select>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">SALES ENGINEER</label>
                                    <div class="controls">
                                        <select id="select_se">

                                        </select>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">PROJECT TYPE</label>
                                    <div class="controls">
                                        <select id="select_pt">

                                        </select>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="button" id="btn_updatedetails" class="btn btn-success span6">EDIT
                                        SALES ORDER</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>


            </div>

        </div>

    </div>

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
    function editSoNumber(so_number) {
        $('#mdl_sonum').val(so_number)
        $('#mdl_sonumber').val(so_number);
        $('#myModal').modal();
    }

    function deleteSoNumber(so_number) {
        var conf = confirm("Are you sure you want to delete so number " + so_number + " ?");

        if (conf == true) {
            $.ajax({
                type: 'POST',
                url: 'process/delete_sonumber.php',
                data: {
                    so_number: so_number
                },
                success: function(data) {
                    if (data == 1) {
                        $('tr:contains(' + so_number + ')').children().hide();
                        alert('Successfully Deleted!');
                    } else {
                        alert(data);
                    }
                }
            })
        }

    }

    function editSoDetails(so_number, so_date, cust_name, project_name, se_id, pt_id, name, type) {
        $.ajax({
            type: 'post',
            url: 'process/get_customername.php',
            data: {
                cust_name: cust_name
            },
            success: function(data) {
                var curr_cust = '<option>' + cust_name + '</option>' + data;
                //alert(data)
                $('#select_cust').html(curr_cust);
                $('#select_cust').val(curr_cust).change();
            }
        })

        $.ajax({
            type: 'post',
            url: 'process/get_projectname.php',
            data: {
                project_name: project_name
            },
            success: function(data) {
                var curr_proj = '<option>' + project_name + '</option>' + data;
                //alert(data)
                $('#select_proj').html(curr_proj);
                $('#select_proj').val(curr_proj).change();
            }
        })

        $.ajax({
            type: 'post',
            url: 'process/get_se.php',
            data: {
                se_id: se_id
            },
            success: function(data) {
                var curr_se = '<option value="' + se_id + '">' + name.toUpperCase() + '</option>' + data;
                //alert(data)
                $('#select_se').html(curr_se);
                $('#select_se').val(curr_se.toUpperCase()).change();
            }
        })

        $.ajax({
            type: 'post',
            url: 'process/get_pt.php',
            data: {
                pt_id: pt_id
            },
            success: function(data) {
                var curr_pt = '<option value="' + pt_id + '">' + type.toUpperCase() + '</option>' + data;
                //alert(data)
                $('#select_pt').html(curr_pt);
                $('#select_pt').val(curr_pt.toUpperCase()).change();
            }
        })

        $('#edit_sonum').val(so_number);
        $('#edit_sodate').val(so_date);




    }
    $(document).ready(function() {
        $('#mdl_sonum').keydown(function() {
            $('#mdl_btnEdit').removeAttr('disabled');
        })
        $('#mdl_btnEdit').click(function() {
            $('#mdl_btnEdit').attr('disabled', 'disabled');
            var mdl_sonumber = $('#mdl_sonumber').val();
            var mdl_sonum = $('#mdl_sonum').val();
            if (mdl_sonum == '' || mdl_sonum == 0) {
                alert("Please complete the form!");
                $('#mdl_btnEdit').removeAttr('disabled');
            } else {
                checkSo(function(data) {
                    if (data == 1) {
                        alert("Sales order number was already exist!");
                        $('#mdl_btnEdit').removeAttr('disabled');
                    } else {
                        var conf = confirm("Are you sure you want to update this?");
                        if (conf) {
                            $.ajax({
                                type: 'post',
                                url: 'process/update_sonumber.php',
                                data: {
                                    mdl_sonum: mdl_sonum,
                                    mdl_sonumber: mdl_sonumber
                                },
                                cache: false,
                                success: function(data) {
                                    if (data == 1) {
                                        alert("Successfully Updated!");
                                        $('#span_so' + mdl_sonumber).html(
                                        mdl_sonum);
                                        $('#mdl_btnEdit').removeAttr('disabled');
                                        $('#myModal').modal('toggle');
                                    }
                                },
                                beforeSend: function() {
                                    $('#mdl_btnEdit').attr('disabled', 'disabled');
                                }
                            })
                        }
                    }
                }, mdl_sonum)
            }
        })
        $('#btn_updatedetails').click(function() {
            $('#btn_updatedetails').attr('disabled', 'disabled');
            var edit_sonum = $('#edit_sonum').val();
            var edit_sodate = $('#edit_sodate').val();
            var select_cust = $('#select_cust').val();
            var select_proj = $('#select_proj').val();
            var select_se = $('#select_se').val();
            var select_pt = $('#select_pt').val();

            if (edit_sonum == '' || edit_sodate == '') {
                alert("Pleas complete the form!");
                $('#btn_updatedetails').removeAttr('disabled');
            } else if (select_cust == '' || select_proj == '') {
                alert("Pleas complete the form!");
                $('#btn_updatedetails').removeAttr('disabled');
            } else {
                var conf = confirm("Are you sure you want to update this?")
                if (conf) {
                    $.ajax({
                        type: 'post',
                        url: 'process/update_sodetails.php',
                        data: {
                            edit_sonum: edit_sonum,
                            edit_sodate: edit_sodate,
                            select_cust: select_cust,
                            select_proj: select_proj,
                            select_se: select_se,
                            select_pt: select_pt
                        },
                        success: function(data) {
                            if (data == 1) {
                                alert("Successfully Updated!");
                                location.reload(true);
                            }
                        },
                        beforeSend: function() {
                            $('#btn_updatedetails').attr('disabled', 'disabled');
                        }
                    })
                }
                //alert(edit_sodate);
            }

        })

        function checkSo(callback, sonum) {
            $.ajax({
                type: 'post',
                url: 'process/checkSo.php',
                data: {
                    sonum: sonum
                },
                cache: false,
                success: function(data) {
                    callback(data);
                }
            })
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