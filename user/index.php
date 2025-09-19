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
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>
        <!--breadcrumbs-->
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Insert Sales Order</h5>
                        </div>
                        <div class="widget-content">

                            <form method="post" class="form-horizontal">
                                <div class="control-group">
                                    <label class="control-label">SO Number:</label>
                                    <div class="controls">
                                        <input type="text" id="sonum" name="sonum" class="span6"
                                            placeholder="so number" />
                                        <p id="error"></p>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Customer Name</label>
                                    <div class="controls">
                                        <select name="customer" id="customer">

                                            <?php
                        $sql_getProject = "Select * from customer ORDER BY cust_id *1 DESC ";
                        $result = mysqli_query($con,$sql_getProject);
                        if(mysqli_num_rows($result)>0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                                            <option value="<?php echo $row['cust_name'] ?>">
                                                <?php echo $row['cust_name'] ?></option>
                                            <?php
                            }
                        }
                       ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Project Name</label>
                                    <div class="controls">

                                        <select name="project" id="project">
                                            <?php
                        $sql_getProject = "Select * from project order by project_id *1 DESC ";
                        $result = mysqli_query($con,$sql_getProject);
                        if(mysqli_num_rows($result)>0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                                            <option value="<?php echo $row['project_name']; ?>">
                                                <?php echo $row['project_name']; ?></option>
                                            <?php
                                
                            }
                            
                        }
                  ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Sales in Charge</label>
                                    <div class="controls">
                                        <select name="sales_eng" id="sales_eng">
                                            <option value="">N/A</option>
                                            <?php
                        $sql_getSales = "Select * from sales_engineer order by lastname asc";
                        $result = mysqli_query($con,$sql_getSales);
                        if(mysqli_num_rows($result)>0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                                            <option value="<?php echo $row['id'] ?>">
                                                <?=strtoupper($row['firstname']." ".$row['lastname'])?></option>
                                            <?php
                            }
                        }
                       ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Project Type</label>
                                    <div class="controls">
                                        <select name="pro_type" id="pro_type">
                                            <?php
                        $sql_getSales = "Select * from project_type";
                        $result = mysqli_query($con,$sql_getSales);
                        if(mysqli_num_rows($result)>0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                                            <option value="<?php echo $row['pt_id'] ?>">
                                                <?=strtoupper($row['project_type'])?></option>
                                            <?php
                            }
                        }
                       ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="control-group">
                                    <label class="control-label">SO DATE:</label>
                                    <div class="controls">
                                        <input type="date" id="sodate" name="sodate" class="span6"
                                            placeholder="SO NUMBER DATE" />
                                        <p id="error_date"></p>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="button" id="save" name="save" class="btn btn-success">Save</button>
                                    <a class="btn btn-primary" href="createAddendum.php">Create Addendum</a>
                                </div>
                            </form>



                        </div>
                    </div>
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"><i class="icon-ok"></i></span>
                            <h5>ADD PROJECT NAME</h5>
                        </div>
                        <div class="widget-content">
                            <div class="widget-content nopadding">
                                <form action="process/insertProject.php" method="post" class="form-horizontal">
                                    <div class="control-group">
                                        <label class="control-label">Project Name :</label>
                                        <div class="controls">
                                            <input type="text" class="span11" name="project_name" id="project_name" />
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success" id="btn_add"
                                            name="btn_add">Save</button>
                                    </div>
                                </form>
                                <p id="project_error"></p>
                            </div>
                        </div>
                    </div>
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"><i class="icon-ok"></i></span>
                            <h5>ADD CUSTOMER NAME</h5>
                        </div>
                        <div class="widget-content">
                            <div class="widget-content nopadding">
                                <form action="process/insert_customer.php" method="post" class="form-horizontal">
                                    <div class="control-group">
                                        <label class="control-label">Customer Name :</label>
                                        <div class="controls">
                                            <input type="text" class="span11" name="cust_name" id="cust_name" />
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success" id="btn_addCust"
                                            name="btn_addCust">Save</button>
                                    </div>
                                </form>
                                <p id="customer_error"></p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="span6">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>List Of Sales Order</h5>
                        </div>
                        <div class="widget-content">
                            <div class="error_ex">
                                <table class="table table-bordered data-table">
                                    <thead>
                                        <tr>
                                            <th>ADD ITEM</th>
                                            <th>SO NUMBER</th>
                                            <th>PROJECT NAME</th>
                                            <th>CUSTOMER NAME</th>
                                            <th>SO DATE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql_so = "SELECT * FROM so_number WHERE STATUS = 'pending'";
                                        $result_set = mysqli_query($con,$sql_so);
                                        if(mysqli_num_rows($result_set)>0){
                                            while($row = mysqli_fetch_assoc($result_set)){
                                        ?>


                                        <tr class="odd gradeX">
                                            <td><a href="addItem.php?so_number=<?php echo $row['so_number'] ?>"
                                                    class="btn btn-info"><i class="icon-plus"></i></a></td>
                                            <td><?php echo $row['so_number']; ?></td>
                                            <td><?php echo $row['prject_name']; ?></td>
                                            <td><?php  echo $row['cust_name']?></td>
                                            <td><?php  echo $row['so_date']?></td>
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
                <div class="row-fluid">
                    <div class="span6">
                        <div class="widget-box">
                            <div class="widget-title"> <span class="icon"><i class="icon-download-alt"></i></span>
                                <h5>DOWNLOAD CSV FORMAT</h5>
                            </div>
                            <div class="widget-content">
                                <div class="widget-content nopadding">
                                    <input type="button" value="DOWNLOAD" onclick="download_csv()"
                                        class="btn btn-primary">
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
        function download_csv() {
            window.open("process/download_csv.php");
        }
       $(document).ready(function() {
    $('#save').click(function() {
        var sonum = $('#sonum').val();
        var customer = $('#customer').val();
        var project = $('#project').val();
        var sodate = $('#sodate').val();
        var se = $('#sales_eng').val();
        var pt = $('#pro_type').val();
        //date logic in var of 2 week until current date
        var currentDate = new Date();
        var twoWeeksAgo = new Date(currentDate);
        twoWeeksAgo.setDate(currentDate.getDate() - 14);
        var oneDayInFuture = new Date(currentDate);
        oneDayInFuture.setDate(currentDate.getDate() + 0);

        if (sonum == "" || sonum == 0) {
            $('#error').css({
                'font-style': 'italic',
                'color': 'red'
            });
            $("#error").html("Please type the SO number");
        } else if (sodate == '' || sodate == 0) {
            $('#error_date').css({
                'font-style': 'italic',
                'color': 'red'
            });
            $("#error_date").html("Please select a date");
        } else {
            // Parse the selected SO date into a JavaScript Date object
            var selectedDate = new Date(sodate);

            // Check if the selected date is within the allowed range
            if (selectedDate <= twoWeeksAgo || selectedDate >= oneDayInFuture) {
                $('#error_date').css({
                    'font-style': 'italic',
                    'color': 'red'
                });
                $("#error_date").html("SO date must be within the last 2 weeks until today.");
            } else {
                soIsExist(function(data) {
                    if (data == 1) {
                        $('#error').css({
                            'font-style': 'italic',
                            'color': 'red'
                        });
                        $("#error").html("SO # number already exists!");
                    } else {
                        $("#error").html("");
                        $.ajax({
                            type: 'post',
                            url: 'process/insertSo.php',
                            data: {
                                sonum: sonum,
                                customer: customer,
                                project: project,
                                sodate: sodate,
                                se: se,
                                pt: pt
                            },
                            cache: false,
                            success: function(data) {
                                alert("Successfully Submitted!");
                                location.reload(true);
                            },
                            beforeSend: function() {
                                $('#save').attr('disabled', 'disabled');
                                $('#save').html("Saving....");
                            }
                        });
                    }
                }, sonum);
            }
        }
    })

            $('#btn_add').click(function() {
                var project_name = $('#project_name').val();
                if (project_name == "" || project_name == 0) {
                    $('#project_error').css({
                        'font-style': 'italic',
                        'color': 'red'
                    });
                    $("#project_error").html("Please type the Project Name");
                    return false
                }
                return true;
            })
            $('#btn_addCust').click(function() {
                var cust_name = $('#cust_name').val();
                if (cust_name == "" || cust_name == 0) {
                    $('#customer_error').css({
                        'font-style': 'italic',
                        'color': 'red'
                    });
                    $("#customer_error").html("Please type the Customer Name");
                    return false
                }
                return true;
            })

            function soIsExist(callback, sonum) {
                $.ajax({
                    type: "POST",
                    url: "process/checkSo.php",
                    data: {
                        sonum: sonum
                    },
                    success: function(data) {
                        callback(data);
                    }
                })
            }

            function checkEntry(callback, tablevalue) {
                $.ajax({
                    type: 'post',
                    url: 'process/getData.php',
                    data: {
                        tablevalue: tablevalue
                    },
                    cache: false,
                    success: function(data) {
                        callback(data);
                    }
                })
            }

            /*$('#sonum').focusout(function(){
                var sonum = $('#sonum').val();
                $.ajax({
                    type:"POST",
                    url:"process/checkSo.php",
                    data:{sonum:sonum},
                    success:function(data){
                        if(sonum==""||sonum==0){
                            $('#error').css('font-style','italic');
                            $("#error").html("Please type the so number");
                        }else if(sonum==data){
                            $('#error').css('font-style','italic');
                            $("#error").html("SO # number was already exist!");
                            $('#save').attr('disabled','disabled');
                        }else{
                            $("#error").html("");
                            $('#save').removeAttr('disabled');
                        }
                    }
                })
            })*/
        })
        </script>
        <?php
  }else{
      header("location:../index.php");
  }
?>

</body>

</html>