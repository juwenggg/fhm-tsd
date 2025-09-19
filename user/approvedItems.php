<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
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
    <link rel="stylesheet" href="css/datepicker.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
</head>

<body>

    <!--Header-part-->
    <div id="header">
        <h1><a href="index.php">Dashbaord</a></h1>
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
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>
        <!--breadcrumbs-->
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>List Of Sales Order</h5>

                        </div>
                        <div class="widget-content">
                            <form action="" method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SELECT SO NUMBER :</label>
                                    <div class="controls">
                                        <select name="so_number" id="so_number" class="span3">
                                            <option value="">----------------------------------</option>

                                            <?php
						$sql_getSo = "SELECT 
										a.so_number 
									FROM 
										approved_item a 
									LEFT JOIN 
										so_number s 
									ON 
										a.so_number = s.so_number 
									LEFT JOIN
										item i
									ON
										a.`item_number` = i.`item_number` AND a.`so_number` = i.`so_number`
									
									WHERE 
										s.status = 'pending' AND a.isSet = 'no' AND  i.`status` = 'pending'
									GROUP BY a.so_number
									 ";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                                            <option value="<?php echo $row['so_number']; ?>">
                                                <?php echo $row['so_number']; ?></option>
                                            <?php
							}
						}
                        ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">PROJECT NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="project_name"
                                            name="project_name" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">CUSTOMER NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="cust_name"
                                            name="cust_name" readonly />
                                    </div>
                                </div>

                               
                                <p id="errorlogs"></p>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>MOVE TO FOR APPROVAL</h5>

                        </div>
                        <div class="widget-content">
                            <form action="" method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SELECT SO NUMBER :</label>
                                    <div class="controls">
                                        <select name="so_number" id="so_number_edit" class="span3">
                                            <option value="">----------------------------------</option>

                                            <?php
						$sql_getSo = "
									SELECT 
										a.so_number 
									FROM 
										approved_item a 
									LEFT JOIN 
										so_number s 
									ON 
										a.so_number = s.so_number 
									LEFT JOIN
										item i
									ON
										a.`item_number` = i.`item_number` AND a.`so_number` = i.`so_number`
									
									WHERE 
										s.status = 'pending' AND a.isSet = 'no' AND  i.`status` = 'pending'
									GROUP BY a.so_number   ";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
					?>
                                            <option value="<?php echo $row['so_number']; ?>">
                                                <?php echo $row['so_number']; ?></option>
                                            <?php
							}
						}
                        ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">PROJECT NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="project_name_edit"
                                            readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">CUSTOMER NAME</label>
                                    <div class="controls">
                                        <span class="add-on bg_lg"></span><input type="text" id="cust_name_edit"
                                            readonly />
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="button" id="btn_move" class="btn btn-info">MOVE TO APPROVAL</button>
                                </div>
                                <p id="errorlogs"></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div class="span8">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>LIST OF ITEMS</h5>
                        </div>
                        <div class="widget-content nopadding">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>ITEM NUMBER</th>
                                        <th>QUANTITY</th>
                                        <th>SECTION</th>
                                        <th>LCF</th>
                                        <th>IUM</th>
                                        <th>PANEL DESCRIPTION</th>
                                        <th>PRODUCT LINE</th>
                                        <th>ENGINEER IN CHARGE</th>
                                    </tr>
                                </thead>
                                <tbody id="results">
                                </tbody>
                            </table>
                            <input type="button" name="selectall" id="selectall" value="Select All" class="btn">
                            <input type="button" name="desselectall" id="desselectall" value="Desselect All"
                                class="btn">

                        </div>
                    </div>
                </div>
                <div class="span4">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                            <h5>SELECT PROCESS</h5>
                        </div>
                        <div class="widget-content">
                            <p>MOVE TO :</p>
                            <select id="routing">
                                <option value="manufacturing">MANUFACTURING</option>
                                <option value="cad">CAD</option>
                            </select>

                            <p>SELECT CAD IN CHARGE</p>
                            <p id="testing">
                                <select name="cadInCharge" id="cadInCharge">
                                    <?php 
				$sqlCad = "Select user_id,username FROM user WHERE department = 'cad'";
				$query = mysqli_query($con,$sqlCad);
				$count = mysqli_num_rows($query);
				if($count!=0){
					while($row = mysqli_fetch_assoc($query)){
			?>
                                    <option value="<?php echo $row['user_id'] ?>">
                                        <?php echo strtoupper($row['username']) ?></option>
                                    <?php
					}
				}
			?>
                                </select>
                            </p>
                            <input type="button" id="process" class="btn" value="PROCESS">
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
    <script src="js/bootstrap-datepicker.js"></script>
    <script>
    $(document).ready(function() {
        $('#selectall').click(function() {
            $('input:checkbox').attr('checked', 'checked');
        })
        $('#desselectall').click(function() {
            $('input:checkbox').removeAttr('checked', 'checked');
        })
        $('#testing').hide();
		$("#so_number").change(function() {
            sonum = $("#so_number").val();
            $.ajax({
                type: "POST",
                url: "process/approvedItems.php",
                data: {
                    sonum: sonum
                },
                success: function(data) {
                    if (data) {
                        $('#results').html(data);
                    } else {
                        alert('No Pending')
                    }
                }
            })
        })
        $("#so_number").change(function() {
            sonum = $("#so_number").val();
            $('#btn_submit').removeAttr('disabled', 'disabled');
            $('#btn_move').attr('disabled', 'disabled');
            $('#results').html("");
            $.ajax({
                type: "POST",
                url: "process/selectProject.php",
                data: {
                    sonum: sonum
                },
                dataType: "json",
                success: function(data) {
                    $('#project_name').val(data.project);
                    $('#cust_name').val(data.customer);
                }
            })
        })
        $('#routing').change(function() {
            if ($(this).val() == "cad") {
                $('#testing').show();
            } else {
                $('#testing').hide();
            }
        })
        $('#process').click(function() {
            var myCheckboxes = new Array();
            var sonum = $("#so_number").val();
            var cadInCharge = $('#cadInCharge').val();
            $("input:checked").each(function() {
                myCheckboxes.push(($(this).val()));
            });

            if (!$('input:checkbox').is(':checked')) {
                alert("Please select item!")
            } else {
                if ($('#routing').val() == 'cad') {

                    $.ajax({
                        type: 'post',
                        url: 'process/setCad.php',
                        data: {
                            sonum: sonum,
                            myCheckboxes: myCheckboxes,
                            cadInCharge: cadInCharge
                        },
                        success: function(data) {
                            if (data.charAt(0) == 1) {
                                var myWindow = window.open("", "MsgWindow",
                                    "width=420,height=500");
                                myWindow.document.write(data);
                            } else if (data.charAt(0) == 2) {
                                alert("Successfully Processed!")

                            }
                            $("#so_number").change();
                            $('#process').val("PROCESS")
                            $('#process').removeAttr('disabled', 'disabled');
                            $("input:checked").closest('tr').remove();
                            //location.reload(true);
                            //alert("Successfully Processed!");
                            //location.reload(true);
                        },
                        beforeSend: function(data) {
                            $('#process').val("PROCESSING...")
                            $('#process').attr("disabled");
                        }
                    })
                } else {
                    $.ajax({
                        type: 'post',
                        url: 'process/setMfg.php',
                        data: {
                            sonum: sonum,
                            myCheckboxes: myCheckboxes
                        },
                        success: function(data) {
                            if (data.charAt(0) == 1) {
                                var myWindow = window.open("", "MsgWindow",
                                    "width=420,height=500");
                                myWindow.document.write(data);
                            } else if (data.charAt(0) == 2) {
                                alert("Successfully Processed!")

                            }
                            $("#so_number").change();
                            $('#process').val("PROCESS")
                            $('#process').removeAttr('disabled', 'disabled');
                            $("input:checked").closest('tr').remove();
                        },
                        beforeSend: function() {
                            $('#process').val("PROCESSING...")
                            $('#process').attr("disabled");
                        }
                    })
                }
            }


        })
        $("#so_number_edit").change(function() {
            sonum = $("#so_number_edit").val();
            $('#btn_submit').attr('disabled', 'disabled');
            $('#btn_move').removeAttr('disabled', 'disabled');
            $.ajax({
                type: "POST",
                url: "process/selectProject.php",
                data: {
                    sonum: sonum
                },
                dataType: "json",
                success: function(data) {
                    $('#project_name_edit').val(data.project);
                    $('#cust_name_edit').val(data.customer);
                }
            })
        })
        $("#so_number_edit").change(function() {
            var so_number = $("#so_number_edit").val();
            $('#btn_submit').attr('disabled', 'disabled');
            $('#btn_move').removeAttr('disabled', 'disabled');
            $('#results').html("")
            $.ajax({
                type: "POST",
                url: "approval_list.php",
                data: {
                    so_number: so_number
                },
                success: function(data) {
                    if (data == 0) {} else {
                        $('#results').html("");
                        $('#results').append(data);
                    }
                }
            })

        })
        $('#btn_move').click(function(e) {
            e.preventDefault();
            var myCheckboxes = new Array();
            var so_number_edit = $("#so_number_edit").val();
            $("input:checked").each(function() {
                myCheckboxes.push(($(this).val()));
            });
            if (!$('input:checkbox').is(':checked')) {
                alert("Please select item!")
            } else {
                var conf = confirm("Are you sure you want to move this for approval?");
                if (conf) {
                    $.ajax({
                        type: "POST",
                        url: "process/move_to_approval.php",
                        data: {
                            sonum: sonum,
                            'myCheckboxes[]': myCheckboxes
                        },
                        success: function(data) {
                            if (data.charAt(0) == 1) {
                                $("#so_number_edit").change();
                                $('#btn_move').val("MOVE TO APPROVAL");
                                $('#btn_move').removeAttr("disabled", "disabled");
                                alert("Successfully Moved");
                                $("input:checked").closest('tr').remove();
                            }
                        },
                        beforeSend: function() {
                            $('#btn_move').val("PROCESSING...");
                            $('#btn_move').attr("disabled", "disabled");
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