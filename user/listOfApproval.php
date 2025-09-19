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
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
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
    <div id="content">
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>
        <div class="container-fluid">
            <h5>List of For Approval Items</h5>
            <div class="row-fluid">
                <div class="span8">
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
						$sql_getSo = "Select i.so_number from item i  WHERE i.is_approve = 'yes' and i.cust_approve = 'no' and status = 'pending' GROUP BY i.so_number";
						$result = mysqli_query($con,$sql_getSo);
						if(mysqli_num_rows($result)>0){
							while($row = mysqli_fetch_assoc($result)){
								$_SESSION['so_num']=$row['so_number'];
					?>
                                            <option value="<?php echo $_SESSION['so_num']; ?>">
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
                <div class="span4">

                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>EDIT FOR APRROVAL</h5>
                        </div>
                        <div class="widget-content">
                            <div class="form-actions">
                                <button type="button" id="btn_update" class="btn btn-info">BACK TO FOR DRAWING</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div class="span12">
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
                                        <th>DATE SUBMITTED</th>

                                    </tr>
                                </thead>

                                <tbody id="results">
                                </tbody>
                            </table>
                            <table>
                                </tbody>
                                <tr>
                                    <td></td>
                                    <td id="ref">
                                        Reference Number
                                        <input type="number" id="reference" name="reference">
                                    </td>

                                    <td id="rmks">
                                        Remarks
                                        <input type="text" id="remarks" name="remarks">
                                        Date Disapprove<input type="date" name="date_disapprove" id="date_disapprove">

                                    </td>
                                    <td id="approve">Approve Date
                                        <input type="date" placeholder="DATE APPROVE" id="date" name="date">
                                    </td>
                                    <td>
                                    <td id="pdf">Upload PDF File
                                        <input type="file" id="pdf_file" name="pdf_file">
                                    </td>
                                    <td>
                                        Status <select id="status" name="status">
                                            <option value=""></option>
                                            <option value="approve">Approve</option>
                                            <option value="disapprove">Disapprove</option>
                                        </select>
                                    </td>
                                </tr>
                            </table>

                        </div>

                    </div>


                    <input type="button" name="btn_sub" id="btn_sub" class="btn btn-primary" value="SUBMIT">
                    <input type="button" name="btn" id="btn" value="SELECT ALL">
                    <input type="button" name="btn_des" id="btn_des" value="DESELECT ALL">

                    <div id="alerte" class="alert alert-error alert-block"> <a class="close" data-dismiss="alert"
                            href="#">×</a>
                        <h4 class="alert-heading">Error!</h4>
                        Please Type the reference number!
                    </div>
                    <div id="alertc" class="alert alert-error alert-block"> <a class="close" data-dismiss="alert"
                            href="#">×</a>
                        <h4 class="alert-heading">Error!</h4>
                        Please add the remarks!
                    </div>
                    <div id="alertd" class="alert alert-error alert-block"> <a class="close" data-dismiss="alert"
                            href="#">×</a>
                        <h4 class="alert-heading">Error!</h4>
                        Please Select a Date
                    </div>

                    <!---modal-->


                </div>
            </div>
        </div>
    </div>
   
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
    $(document).ready(function() {

        remarksHide();
        hideE();
        hideC();
        hideDate();
        hideRef();
        $('#alertd').hide();

        function hideRef() {
            $('#ref').hide();
            $('#pdf').hide();
        }

        function hideDate() {
            $('#approve').hide();
        }

        function remarksHide() {
            $('#rmks').hide();
        }

        function hideE() {
            $('#alerte').hide();
        }

        function hideC() {
            $('#alertc').hide();
        }

        function refShow() {
            $('#ref').show();
            $('#pdf').show();
        }

        function rmksShow() {
            $('#rmks').show();
        }

        function approveShow() {
            $('#approve').show();

        }
        $('#btn').click(function() {
            $('input:checkbox').attr('checked', 'checked');
        })
        $('#btn_des').click(function() {
            $('input:checkbox').removeAttr('checked', 'checked');
        })

        $('#reference').focusout(function() {
            var reference = $('#reference').val();
            if (reference == "") {
                $('#alerte').show();
                $('#alertd').hide();
            } else {
                $('#alerte').hide();
                $.ajax({
                    type: 'POST',
                    url: 'process/CheckRef.php',
                    data: {
                        reference: reference
                    },
                    success: function(data) {
                        if (data == reference) {
                            alert("Reference number was already exist!")
                            $('#btn_sub').attr('disabled', 'disabled');
                        } else {
                            $('#btn_sub').removeAttr('disabled', 'disabled');
                        }
                    }
                })
            }

        })


        $('#status').change(function() {
            if ($('#status').val() == "approve") {
                refShow();
                approveShow();
                remarksHide();

            } else if ($('#status').val() == "disapprove") {
                hideDate();
                rmksShow();
                hideRef();

            }
        })

        $('#btn_sub').click(function() {
            var so_number = $('#so_number').val();
            var status = $('#status').val();
            var reference = $('#reference').val();
            var myDate = $('#date').val();
            var remarks = $('#remarks').val();
            var date_disapprove = $('#date_disapprove').val();
            var myCheckboxes = new Array();
            var myDate = $('#date').val();

            $("input:checked").each(function() {
                myCheckboxes.push(($(this).val()));
            });

            if (status == "approve") {

                if (reference == '' || reference == 0) {
                    $('#alerte').show();
                    $('#alertd').hide();
                } else if (myDate > getCurrentDate()) {
                    alert("Invalid Date");
                } else if ($('#pdf_file').val() == "") {
                    alert("Upload PDF File")
                } else {
                    $('#alerte').hide();
                    if (myDate == 0 || myDate == '') {
                        $('#alertd').show();
                    } else if (!$('input:checkbox').is(':checked')) {
                        alert("Select Item");
                    } else {
                        $('#alertd').hide();

                        var file_data = $('#pdf_file').prop('files')[0];
                        var form_data = new FormData();
                        form_data.append('file', file_data);
                        form_data.append('reference', reference);
                        form_data.append('so_number', so_number);
                        form_data.append('myDate', myDate);
                        $.ajax({
                            url: 'process/upload.php?myCheckboxes=' + myCheckboxes,
                            type: "POST",
                            contentType: false,
                            processData: false,
                            cache: false,
                            data: form_data,
                            success: function(data) {
                                if (data.charAt(0) == 1) {
                                    $("input:checked").each(function() {
                                        $(this).closest('tr').remove();
                                    })
                                    alert("Successfully Submitted!");

                                } else {
                                    alert(data);
                                }
                                $('#btn_sub').removeAttr('disabled');
                                $('#btn_sub').val("Submit")
                            },
                            beforeSend: function() {
                                $('#btn_sub').attr('disabled', 'disabled');
                                $('#btn_sub').val("Loading..")
                            }

                        });


                    }

                }
            } else if (status == "disapprove") {
                if (remarks == 0 || remarks == '') {
                    alert("Put a remarks!")
                } else if (date_disapprove == '' || date_disapprove == 0) {
                    alert("Select a Date");
                } else if (!$('input:checkbox').is(':checked')) {
                    alert("Select Item");
                } else {
                    $.ajax({
                        type: "POST",
                        url: "process/disapprove.php",
                        data: {
                            'myCheckboxes[]': myCheckboxes,
                            'so_number': so_number,
                            remarks: remarks,
                            date_disapprove: date_disapprove
                        },
                        success: function(data) {
                            alert(data);
                            $('#results').html("");
                            $('#remarks').val("");
                            $('#date_disapprove').html("");
                            $("input:checked").closest('tr').remove();
                            remarksHide();
                        }
                    })

                }


            } else {
                remarksHide();
            }


        })
        $("#so_number").change(function() {
            sonum = $("#so_number").val();
            $('#btn_submit').removeAttr('disabled', 'disabled');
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
        $("#so_number").change(function() {
            sonum = $("#so_number").val();
            $.ajax({
                type: "POST",
                url: "process/selectForApproval.php",
                data: {
                    sonum: sonum
                },
                success: function(data) {
                    if (data) {
                        $('#results').html(data);
                    } else {
                        alert("No Pending!");
                    }
                }
            })
        })
        $('#btn_update').click(function() {
            var myCheckboxes = new Array();
            sonum = $("#so_number").val();
            $("input:checked").each(function() {
                myCheckboxes.push(($(this).val()));
            });
            if (!$('input:checkbox').is(':checked')) {
                alert("Select Item that need to move from for drawing!");
            } else {
                var conf = confirm("Are you sure you want to move this?")
                if (conf == true) {
                    $.ajax({
                        type: "POST",
                        url: "process/move_to_drawing.php",
                        data: {
                            sonum: sonum,
                            'myCheckboxes[]': myCheckboxes
                        },
                        success: function(data) {
                            if (data.charAt(0) == 1) {
                                alert("Successfully moved!");
                                $("#so_number").change();
                                $('#btn_update').removeAttr('disabled', 'disabled');
                                $('#btn_update').html("BACK TO FOR DRAWING");
                            }
                            $("input:checked").closest('tr').remove();
                        },
                        beforeSend: function() {
                            $('#btn_update').attr('disabled', 'disabled');
                            $('#btn_update').html("Loading....")

                        }
                    })
                }
            }
        })
    })

    function getCurrentDate() {
        const today = new Date();
        const year = today.getFullYear();
        let month = today.getMonth() + 1;
        let day = today.getDate();

        // Add leading zeros if month or day is less than 10
        if (month < 10) {
            month = '0' + month;
        }
        if (day < 10) {
            day = '0' + day;
        }

        const formattedDate = year + '-' + month + '-' + day;
        return formattedDate;
    }
    </script>

    <?php
  }else{
	  header("location:../index.php");
  }
?>

</body>

</html>