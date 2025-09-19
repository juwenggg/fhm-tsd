<?php
session_start();
include("../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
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

                <?php include("include/home.php") ?>

            </div>
            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="span8">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                <h5>Set The Engineer in Charge</h5>

                            </div>
                            <div class="widget-content">
                                <form action="" method="post" class="form-horizontal">
                                    <div class="control-group">
                                        <label class="control-label">SELECT SO NUMBER :</label>
                                        <div class="controls">
                                            <select name="so_number" id="so_number" class="span12">
                                                <option value="">----------------------------------</option>

                                                <?php
                                                $sql_getSo = "SELECT i.so_number FROM item i LEFT JOIN so_number s ON i.so_number = s.so_number WHERE i.eic IS NULL AND s.status = 'pending' AND i.`status` = 'pending' GROUP BY i.so_number";
                                                $result = mysqli_query($con, $sql_getSo);
                                                if (mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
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
                                                name="project_name" class="span12" readonly />
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label">CUSTOMER NAME</label>
                                        <div class="controls">
                                            <span class="add-on bg_lg"></span><input type="text" id="cust_name"
                                                name="cust_name" class="span12" readonly />
                                        </div>
                                    </div>
                                </form>

                            </div>

                            <div class="widget-box">
                                <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
                                    <h5>LIST OF ITEMS</h5>
                                </div>
                                <div class="widget-content nopadding">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>SO NUMBER</th>
                                                <th>ITEM NUMBER</th>
                                                <th>QUANTITY</th>
                                                <th>SECTION</th>
                                                <th>LCF</th>
                                                <th>IUM</th>
                                                <th>PANEL DESCRIPTION</th>
                                                <th>PRODUCTION LINE</th>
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
                    </div>
                    <div class="span4">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                <h5>SELECT ENGINEER</h5>
                            </div>
                            <div class="widget-content">
                                <div class="control-group">
                                    <div class="controls">
                                        <select id="select_engr">
                                            <option value="">--------------------</option>
                                            <?php
                                            $sql_getengineer = " Select 
                                                                    * 
                                                                from
                                                                    engineers 
                                                                WHERE is_active = 1 
                                                                    AND user_id is not null";
                                            $query = mysqli_query($con, $sql_getengineer);
                                            while ($row_egr = mysqli_fetch_assoc($query)) {
                                            ?>
                                                <option value="<?php echo $row_egr['engr_id'] ?>">
                                                    <?php echo $row_egr['engineer'] ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <br>
                                    <input type="button" id="btn_updateegr" value="UPDATE" class="btn btn-primary span6">
                                    <!--<input type="button" id="btn_addegr" value="ADD ENGINEER" class="btn btn span6">-->
                                </div>
                            </div>
                        </div>
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                <h5>EDIT ENGINEER</h5>
                            </div>
                            <div class="widget-content">
                                <div class="control-group">
                                    <label class="control-label">SELECT SO NUMBER :</label>
                                    <div class="controls">
                                        <select name="so_number" id="so_number_edit" class="span12">
                                            <option value="">----------------------------------</option>

                                            <?php
                                            $sql_getSo = "
                                                            SELECT 
                                                                i.so_number 
                                                            FROM
                                                                item i 
                                                            LEFT JOIN so_number s 
                                                                ON i.so_number = s.so_number 
                                                            WHERE i.eic <> '' 
                                                                AND s.status = 'pending' AND i.`status` = 'pending'
                                                            GROUP BY i.so_number 
                                                    ";
                                            $result = mysqli_query($con, $sql_getSo);
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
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
                                        <span class="add-on bg_lg"></span><input type="text" id="cust_name_edit" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">SELECT ENGINEER</label>
                                    <div class="controls">
                                        <select id="select_engr_edit">
                                            <option value="">--------------------</option>
                                            <?php
                                            $sql_getengineer = "
                                                                Select 
                                                                    * 
                                                                from
                                                                    engineers 
                                                                WHERE is_active = 1 
                                                                    AND user_id is not null  ";
                                            $query = mysqli_query($con, $sql_getengineer);
                                            while ($row_egr = mysqli_fetch_assoc($query)) {
                                            ?>
                                                <option value="<?php echo $row_egr['engr_id'] ?>">
                                                    <?php echo $row_egr['engineer'] ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <br>
                                    <input type="button" id="btn_edit_egr" value="UPDATE ENGINEER"
                                        class="btn btn-info span6">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row-fluid">
                    <div class="span12">
                        <div class="widget-box">
                            <div class="widget-content">
                                <div id="modalEngineer" class="modal hide">
                                    <div class="modal-header">
                                        <button data-dismiss="modal" class="close" type="button">×</button>
                                        <h5 class="modal-title">ADD ENGINEER</h5>
                                    </div>
                                    <div class="modal-body">
                                        <p>ENGINEER'S NAME :</p>
                                        <input type="text" id="egr_name" value="" class="span8" />
                                        <label>
                                            <input type="radio" name="cat" id="cat" value="COMMERCIAL" />
                                            COMMERCIAL
                                        </label>
                                        <label>
                                            <input type="radio" name="cat" id="cat" value="JAPANESE" />
                                            JAPANESE
                                        </label>
                                        <input type="button" id="btnEnter" value="ENTER" class="btn btn-primary span11">

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
         <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#selectall').click(function() {
                    $('input:checkbox').attr('checked', 'checked');
                })
                $('#desselectall').click(function() {
                    $('input:checkbox').removeAttr('checked', 'checked');
                })
                $("#so_number").change(function() {
                    $('#btn_edit_egr').attr('disabled', 'disabled');
                    $('#btn_updateegr').removeAttr('disabled', 'disabled');
                    var so_number = $("#so_number").val();
                    $('#results').html("")
                    $.ajax({
                        type: "POST",
                        url: "setEngineer.php",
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

                $("#so_number").change(function() {
                    sonum = $("#so_number").val();
                    $('#btn_edit_egr').attr('disabled', 'disabled');
                    $('#btn_updateegr').removeAttr('disabled', 'disabled');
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
                $("#so_number_edit").change(function() {
                    sonum = $("#so_number_edit").val();
                    $('#btn_updateegr').attr('disabled', 'disabled');
                    $('#btn_edit_egr').removeAttr('disabled', 'disabled');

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
                    $('#btn_updateegr').attr('disabled', 'disabled');
                    $('#btn_edit_egr').removeAttr('disabled', 'disabled');
                    var so_number = $("#so_number_edit").val();
                    $('#results').html("")
                    $.ajax({
                        type: "POST",
                        url: "getEngineer.php",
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
                $('#btn_edit_egr').click(function(e) {
                    var select_engr = $('#select_engr_edit').val();
                    var myCheckboxes = new Array();

                    $("input:checked").each(function() {
                        myCheckboxes.push(($(this).val()));
                    });

                    if (select_engr == "") {
                        alert("Please select engineer!");
                    } else if (!$('input:checkbox').is(':checked')) {
                        alert("Please select item!");
                    } else {
                        var c = confirm("Confirm ?")
                        if (c == true) {
                            $.ajax({
                                type: "POST",
                                url: "process/updateEic.php",
                                data: {
                                    select_engr: select_engr,
                                    myCheckboxes: myCheckboxes
                                },
                                success: function(data) {
                                    if (data.charAt(0) == 1) {
                                        Swal.fire('Success', "Successfully Updated!", 'success')
                                        $('#so_number_edit').change();
                                    } else {
                                        alert(data)
                                    }
                                    $("input:checked").closest('tr').remove();
                                    $('btn_edit_egr').val("UPDATE")
                                    $('#btn_edit_egr').removeAttr('disabled');
                                    
                                },
                                beforeSend: function() {
                                    $('#btn_edit_egr').attr('disabled', 'disabled');
                                    $('#btn_edit_egr').val("UPDATING....")
                                }

                            })
                        }
                    }
                })
                $('#btn_updateegr').click(function(e) {
                    var select_engr = $('#select_engr').val();
                    var myCheckboxes = new Array();

                    console.log(select_engr);

                    $("input:checked").each(function() {
                        myCheckboxes.push(($(this).val()));
                    });
                    if (select_engr == "") {
                        alert("Please select engineer!");
                    } else if (!$('input:checkbox').is(':checked')) {
                        alert("Please select item!");
                    } else {
                        var c = confirm("Confirm ?")
                        if (c == true) {
                            $.ajax({
                                type: "POST",
                                url: "process/updateEic.php",
                                data: {
                                    select_engr: select_engr,
                                    myCheckboxes: myCheckboxes
                                },
                                success: function(data) {
                                    if (data.charAt(0) == 1) {
                                        Swal.fire('Success', "Successfully Updated!", 'success')
                                        $('#so_number').change();
                                    } else {
                                        alert(data)
                                    }
                                  $("input:checked").closest('tr').remove();
                                   $('#btn_updateegr').removeAttr('disabled');
                                   $('#btn_updateegr').val("UPDATE")
                                },
                                beforeSend: function() {
                                    $('#btn_updateegr').attr('disabled', 'disabled');
                                    $('#btn_updateegr').val("UPDATING....")
                                }

                            })
                        }
                    }
                })
            })
            $('#btn_addegr').click(function(e) {
                $('#modalEngineer').modal();

            })
            /*$('#btnEnter').click(function(e) {
                var egr_name = $('#egr_name').val();
                var cat = $('input[name=cat]:checked').val();
                if (egr_name == "") {
                    alert("Please complete the form!");
                } else if (!$('input[name=cat]:checked').is(':checked')) {
                    alert("Please select department!");
                } else {
                    var c = confirm("Confirm " + egr_name + " ?");
                    if (c == true) {
                        $.ajax({
                            type: "POST",
                            url: "process/addEngineer.php",
                            data: {
                                egr_name: egr_name,
                                cat: cat
                            },
                            success: function(data) {
                                if (data == 1) {
                                    alert("Successfully Added!");
                                    location.reload(true);
                                } else {
                                    alert(data);
                                }
                            },
                            beforeSend: function() {
                                $('#btnEnter').attr('disabled', 'disabled');
                                $('#btnEnter').val('Loading.....Please wait........');

                            }
                        })
                    }
                }
            });*/
        </script>

    <?php
} else {
    header("location:../index.php");
}
    ?>

    </body>

    </html>