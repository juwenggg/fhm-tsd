<?php
session_start();
include("../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {
    include('include/functions.php');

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
        <!-- Script working for auto filter-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- some new icons -->
        <link rel="stylesheet" href="../font/bootstrap-icons.min.css">

        <!-- jQuery UI -->
        <!--<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>-->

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

            body #mdlOrderSheet {
                width: 800px;
                margin-left: -400px;
            }
            }
        </style>
        <style type="text/css">
        /* all of this is for the checkbox only :) */
    .ui-checkbox {
      --primary-color: #1677ff;
      --secondary-color: #fff;
      --primary-hover-color: #4096ff;
      /* checkbox */
      --checkbox-diameter: 20px;
      --checkbox-border-radius: 5px;
      --checkbox-border-color: #d9d9d9;
      --checkbox-border-width: 1px;
      --checkbox-border-style: solid;
      /* checkmark */
      --checkmark-size: 1.2;

    }

    .ui-checkbox, 
    .ui-checkbox *, 
    .ui-checkbox *::before, 
    .ui-checkbox *::after {
      -webkit-box-sizing: border-box;
      box-sizing: border-box;
    }

    .ui-checkbox {
        padding: 10px;/*para medyo malaki yun checkbox*/
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none;
      width: var(--checkbox-diameter);
      height: var(--checkbox-diameter);
      border-radius: var(--checkbox-border-radius);
      background: var(--secondary-color);
      border: var(--checkbox-border-width) var(--checkbox-border-style) var(--checkbox-border-color);
      -webkit-transition: all 0.3s;
      -o-transition: all 0.3s;
      transition: all 0.3s;
      cursor: pointer;
      position: relative;
    }

    .ui-checkbox::after {

      content: "";
      position: absolute;
      top: 0;
      left: 0;
      /*background: yellow;*/
      right: 0;
      bottom: 0;
      -webkit-box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
      box-shadow: 0 0 0 calc(var(--checkbox-diameter) / 2.5) var(--primary-color);
      border-radius: inherit;
      opacity: 0;
      -webkit-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
      -o-transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
      transition: all 0.5s cubic-bezier(0.12, 0.4, 0.29, 1.46);
    }

    .ui-checkbox::before {

      top: 40%;
      left: 50%;
      content: "";
      position: absolute;
      width: 4px;
      height: 7px;
      border-right: 2px solid var(--secondary-color);
      border-bottom: 2px solid var(--secondary-color);
      -webkit-transform: translate(-50%, -50%) rotate(45deg) scale(0);
      -ms-transform: translate(-50%, -50%) rotate(45deg) scale(0);
      transform: translate(-50%, -50%) rotate(45deg) scale(0);
      opacity: 0;
      -webkit-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
      -o-transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
      transition: all 0.1s cubic-bezier(0.71, -0.46, 0.88, 0.6),opacity 0.1s;
    }

    /* actions */

    .ui-checkbox:hover {

      border-color: var(--primary-color);
    }

    .ui-checkbox:checked {
         background: green;
      /*background: var(--primary-color);*/
      border-color: transparent;
    }

    .ui-checkbox:checked::before {
      opacity: 1;
      -webkit-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
      -ms-transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
      transform: translate(-50%, -50%) rotate(45deg) scale(var(--checkmark-size));
      -webkit-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
      -o-transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
      transition: all 0.2s cubic-bezier(0.12, 0.4, 0.29, 1.46) 0.1s;
    }

    .ui-checkbox:active:not(:checked)::after {
      -webkit-transition: none;
      -o-transition: none;
      -webkit-box-shadow: none;
      box-shadow: none;
      transition: none;
      opacity: 1;
    }
    /*to center the checkbox*/
    .center-checkbox {
      display: flex;
      justify-content: center;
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

                <?php include("include/home.php") ?>
            </div>
            <!--End-breadcrumbs-->




            <div class="container-fluid">
                <div class="row-fluid">
                    <div class="span12">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                <h5>FOR FIXING ISSUE</h5>
                            </div>

                            <ul class="nav nav-tabs">
                                <li style="position: relative;" class="active"><a data-toggle="tab" href="#tab1">ISSUE LIST</a></li>
                            </ul>


                            <div class="widget-content tab-content">
                                <!-- boc table or the first table id=tab1 -->
                                <div id="tab1" class="tab-pane active">
                                    <table id="mytable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <!--<th></th>--> 
                                                <th>SO NUMBER</th>
                                                <th>ITEM NUMBER</th>
                                                <th>QTY</th>
                                                <th>PROJECT NAME</th>
                                                <th>CUSTOMER NAME</th>
                                                <th>PANEL DECRIPTION</th>
                                                <th>DATE</th>
                                                <th>QA REMARKS</th>
                                                <th>STATUS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql = "
                                          SELECT 
                                            mlog.*,
                                            i.panel_desc,
                                            i.category_item,
                                            s.prject_name,
                                            s.cust_name
                                             FROM merchandising_defectivelogs mlog
                                             LEFT JOIN item i ON mlog.so_number  = i.so_number AND mlog.item_number = i.item_number
                                             LEFT JOIN so_number s ON mlog.so_number = s.so_number ";
                                            $result = $con->query($sql);
                                            $count = mysqli_num_rows($result);
                                            if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                            ?>
                                                    <tr>
                                                       <!-- <td>
                                                        <div class="center-checkbox">
                                                        <input type="checkbox" id="mycheck" class="ui-checkbox" name="mycheck" value="<?php ?>">
                                                        </div>
                                                        </td>-->
                                                        <td><?php echo $row['so_number'] //1 
                                                            ?></td>
                                                        <td><?php echo $row['item_number'] //2 
                                                            ?></td>
                                                        <td><?php echo $row['qty'] //3 
                                                            ?></td>
                                                        <td><?php echo $row['prject_name'] ?></td>
                                                        <td><?php echo $row['cust_name'] ?></td>
                                                        <td><?php echo $row['panel_desc'] ?>
                                                        <td><?php echo $row['transaction_date'] ?></td>
                                                        
                                                        <td>
                                                            <button type="button" class="btn-primary" data-toggle="modal" data-target="#Item_listModalandSo<?php echo $row['logsid'] ?>">
                                                                <i class="icon icon-eye-open"></i>
                                                            </button>
                                                            <div style="width: 20%; margin-right: 10%; margin-left: -10%;" class="modal fade" id="Item_listModalandSo<?php echo $row['logsid'] ?>" tabindex="-1" role="dialog" aria-labelledby="anotherModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="anotherModalLabel">List of files for this item number</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <table class="table">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>REMARK</th>
                                                                                       
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <td>
                                                                                    <?php
                                                                                    echo $row['logs'];
                                                                                    ?>
                                                                                </td>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                      
                                                        <td><?php echo $row['pur_status'] ?></td>




                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        <tbody>
                                    </table>
                                <!--<button type="button"  id="btn-check_1" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square" ></span></button>
                                <button type="button"  id="btn-uncheck_1" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>
                                -->
                                <script>
                                $(document).ready(function(){
                                    $('#btn-check_1').click(function(){
                                        $('#tab1 #mytable input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
                                    });

                                    $('#btn-uncheck_1').click(function(){
                                        $('#tab1 #mytable input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
                                    });
                                });
                                </script>


                                </div>
                            

                                <!--to part end part -->
                            </div>
                        </div>




                        <div class="widget-box">
                        </div>
                    </div>

                   <!-- <div class="span4">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                <h5>RR DATA</h5>
                            </div>
                            <div class="widget-content">
                                <form action="#" method="get">


                                    <div class="control-group">
                                        <label class="control-label">GOOD </label>
                                        <div class="controls">
                                            <input type="text" class="span12" id="rr_num" name="rr_num" onkeypress="return event.charCode !=44" />
                                        </div>
                                    </div>-->
                                    <!--for the design of the search of auto complete do not delete-->
                               <!--     <div class="suggestions-container">
                                        <ul class="ui-autocomplete ui-menu ui-widget-content ui-corner-all" role="listbox" aria-activedescendant="ui-active-menuitem" aria-labelledby="ui-id-1"></ul>
                                    </div>
                                -->
                                    <!--for the design of the search of auto complete do not delete-->





                                    <script type="text/javascript">
                                        //auto complete javascript and the appendTo is the bar
                                        $(function() {
                                            $("#rr_num").autocomplete({
                                                appendTo: $(".suggestions-container"),
                                                source: function(request, response) {
                                                    $.ajax({
                                                        url: "process_mer/rr_autofill.php",
                                                        type: 'post',
                                                        dataType: "json",
                                                        data: {
                                                            search: request.term
                                                        },
                                                        success: function(data) {
                                                            response(data);
                                                        }
                                                    });
                                                },
                                            });
                                        });
                                    </script>

                                    <style>
                                        /*style sheet nun para sa bar nan auto fill  */
                                        .suggestions-container {
                                            position: relative;
                                        }

                                        .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all {
                                            position: absolute;
                                            top: 100%;
                                            left: 0;
                                            z-index: 999;
                                            list-style: none;
                                            padding: 0;
                                            margin: 0;
                                            border: 1px solid #ccc;
                                            border-top: none;
                                            background-color: #fff;
                                            max-height: 100px;
                                            /* Adjust this value to set the maximum height of the suggestions list */
                                            overflow-y: auto;
                                            /* Add a scroll bar when the content overflows */
                                        }

                                        .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all li {
                                            padding: 5px 10px;
                                            cursor: pointer;
                                        }

                                        .ui-autocomplete.ui-menu.ui-widget-content.ui-corner-all li:hover {
                                            background-color: #f0f0f0;
                                        }

                                        /* Limit the number of suggestions displayed to 3 */
                                    </style>



                                    <!--<div class="control-group">
                                        <label class="control-label">STATUS</label>
                                        <div class="controls">
                                            <select id="rr_status" name="rr_status" class="span12">
                                                <option value=""></option>
                                                <option value="Partial">Partial</option>
                                              
                                                <option value="Completed">Completed</option>
                                            </select>
                                        </div>
                                    </div>-->


                                 <!--   <div class="control-group">
                                        <label class="control-label">DATE RECEIVED</label>
                                        <div class="controls">
                                            <input type="date" class="span12" id="rr_date" name="rr_date" />
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label">REMARKS</label>
                                        <div class="controls">
                                            <input type="text" class="span12" id="remarks" name="remarks" />
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="button" id="btn_save" class="btn btn-success span12">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>-->



                <div id="message"></div>


            </div>
        </div>

        <!--End-breadcrumbs-->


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

        
        <!--downloaded package ni swal too dawala -->
        <link rel="stylesheet" href="../sweetalert2/sweetalert2.min.css">
        <script src="../sweetalert2/sweetalert2.all.min.js"></script>


        <!--js matrix for the search of the selection -->
        <!--<script src="js/matrix.tables.js"></script>-->
          <script>
            $(document).ready(function() {
                var table = $('#mytable').dataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });
                
                var table2 = $('#mytable2').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table3 = $('#mytable3').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table4 = $('#mytable4').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                var table5 = $('#mytable5').DataTable({
                    "bJQueryUI": true,
                    "sPaginationType": "full_numbers",
                    "sDom": '<""l>t<"F"fp>'
                });

                $('#btn_save').click(function() {
                    var myCheckboxes = new Array();
                    var rr_num = $('#rr_num').val();
                    var rr_date = $('#rr_date').val();
                    var rr_status = $('#rr_status').val();
                    var remarks = $('#remarks').val();

                   table.$("input:checked").each(function() {
    myCheckboxes.push({
        table: 'table1',
        po_number: $(this).closest('tr').children().eq(1).html()
    });
});



                    table2.$("input:checked").each(function() {
                        myCheckboxes.push({
                            //mycheck:$(this).val(),
                            table: 'table2',
                            rr_number: $(this).closest('tr').children().eq(1).html(),
                            po_number: $(this).closest('tr').children().eq(2).html(),
                          	so_number: $(this).closest('tr').children().eq(3).html(), //need this
                           item_number: $(this).closest('tr').children().eq(4).text().trim(),
                            rr_id: $(this).closest('tr').children().eq(7).text()//dont remove
            
                          // po_status: $(this).closest('tr').children().eq(7).html()
                        });
                    });

                    if (myCheckboxes.length <= 0) {
                        alert('Please select atleast 1 Po Number!');
                    } else if (rr_num == '') {
                        alert('Please Input a RR Number');
                    } else if (rr_status == '') {
                        alert('Please select a status!');
                    } else if (rr_date == '') {
                        alert('Please select a date!');
                    } else if (rr_status == 'Completed') {
                        var c = confirm('Are you sure you want to mark the selected POs as Completed?');
                        if (c == true) {
                        	//completed part will always trigger here because of the else if
                            //this if will only triggert the ajax if its completd and have  the status of completed
                            $.ajax({
                                type: 'post',
                                url: 'process_mer/mere.php',
                                data: {
                                    myCheckboxes: myCheckboxes,
                                    rr_num: rr_num,
                                    rr_date: rr_date,
                                    rr_status: rr_status,
                                    remarks: remarks
                                },
                                success: function(data) {
                                  if (data.indexOf("po number and item number") !== -1) {
                                        alert("po number and item number already existing using the same data cannot be apply");
                                     //   console.log("Response: " + data);
                                      //  console.log("test1");
                                    }else if(data.indexOf("already in the database") !== -1){
                                    		  alert("Duplicate entry!!!");
                                    } else {
                                       alert("Successful");
                                        location.reload(true);
                                        // alert(data);
                                       //console.log("test2");
                                      //   console.log(data);
                                    }
                                },
                                beforeSend: function() {
                                  // $('#btn_save').attr('disabled', 'disabled');
                                  //  $('#btn_save').html('Loading......');
                                }
                            });
                        }
                    }
                    //partial always trigger here
                    //this triger both at inserting and updating and most important the partail status
                    else {
                        var c = confirm('Do you want to save?');
                        if (c == true) {
                            $.ajax({
                                type: 'post',
                                url: 'process_mer/mere.php',
                                data: {
                                    myCheckboxes: myCheckboxes,
                                    rr_num: rr_num,
                                    rr_date: rr_date,
                                    rr_status: rr_status,
                                    remarks: remarks
                                },
                                success: function(data) {
                                	if (data.indexOf("Stat of Completed has found") !== -1) {
                                        alert("You cannot add anymore RR number because the Po number contain a Completed Status");
                                   //     console.log("Response: " + data);
                                    //    console.log("test1");
                                    } else {
                                       alert("Successfully Updated");
                              // 	console.log(data);
                               //   console.log(myCheckboxes);
                            		  location.reload(true);
                                    }
                                },
                                beforeSend: function() {
                                    $('#btn_save').attr('disabled', 'disabled');
                                    $('#btn_save').html('Loading......');
                                }
                            });
                        }
                    }

                });
            });
        </script>
    <?php

} else {
    header("location:../index.php");
}
    ?>

    </body>

    </html>
