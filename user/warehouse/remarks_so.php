<?php
  session_start();
  include("../../connection/connection.php");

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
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
            <h5>List for SO</h5>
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
						$sql_getSo = "SELECT i.so_number FROM item i LEFT JOIN so_number s ON i.so_number = s.so_number  GROUP BY i.so_number";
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

                                <div class="form-actions">
                                    <button type="button" id="btn_submit" name="btn_submit" class="btn btn-success"
                                        disabled>SUBMIT</button>
                                </div>
                                <p id="errorlogs"></p>
                            </form>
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
                                        <th>VIEW FILE</th>
                                        <th>ITEM REMARKS</th>
                                    </tr>
                                </thead>

                                <tbody id="results">

                                </tbody>
                            </table>


                        </div>


                    </div>




                    <!---modal-->


                </div>
            </div>

            <div class="row-fluid">

                <div id="chat_modal" class="modal hide">
                    <div class="modal-header">
                        <h3>Remarks</h3>
                    </div>
                    <div class="modal-body">

                        <div class="span3">
                            <div class="chat-users panel-right2">
                                <div class="panel-title">
                                    <h5>Department List</h5>
                                </div>
                                <div class="panel-content nopadding">
                                    <ul class="contact-list">

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="span9">
                            <div class="wrapper1">
                                <section class="chat_area">
                                    <header>
                                        <div class="details">
                                            Remarks for: <span class="to_department" style="font-size: 12px;"></span>
                                            <p></p>
                                        </div>
                                    </header>
                                    <!--<header>
	                                    <a href="users.php" class="back-icon"><i class="fas fa-arrow-left"></i></a>
	                                    <img src="" alt="">
	                                    <div class="details">
	                                        <span></span>
	                                        <p></p>
	                                    </div>
	                                </header>-->
                                    <div class="chat-box">

                                    </div>
                                    <form action="#" class="typing-area">
                                        <input type="hidden" name="dpmnt" id="dpmnt">
                                        <input type="hidden" name="outgoing_id" id="outgoing_id">
                                        <input type="hidden" name="incoming_id" id="incoming_id">
                                        <input type="text" name="message" class="input-field"
                                            placeholder="Type a message here">
                                        <button><i class="fab fa-telegram-plane"></i></button>
                                    </form>


                                </section>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer"><a data-dismiss="modal" id="close_modal" class="btn" href="#">Close</a>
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
    <script type="text/javascript" src="javascript/chat.js"></script>

    <script>
    function btn_comment(so_num, item_number, t) {

        $('#chat_modal').show();
        $('#outgoing_id').val(so_num);
        $('#incoming_id').val(item_number);

        $.ajax({
            type: 'post',
            url: 'process/get_num_message.php',
            data: {
                so_num: so_num,
                item_number: item_number
            },
            success: function(data) {
                $('.contact-list').html(data);
                $('.contact-list li').click(function(e) {
                    e.preventDefault();
                    $dept = $(this).attr("data-target");
                    $('.to_department').html($dept.toUpperCase());
                    $('#dpmnt').val($dept);
                    $('.active').removeClass("active");
                    $(this).parent('li a').addClass('active');
                })

            }
        });
    }



    $(document).ready(function() {

        $('#close_modal').click(function(e) {
            e.preventDefault();
            $('#chat_modal').hide();
        })

        $('#btn').click(function() {
            $('input:checkbox').attr('checked', 'checked');
        })
        $('#btn_des').click(function() {
            $('input:checkbox').removeAttr('checked', 'checked');
        })



        $("#so_number").change(function() {
            sonum = $("#so_number").val();
            $('#btn_sub').removeAttr('disabled', 'disabled');
            $('#btn_submit').removeAttr('disabled', 'disabled');
            $('#btn_update').attr('disabled', 'disabled');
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
        $('#btn_submit').click(function() {
            sonum = $("#so_number").val();
            $.ajax({
                type: "POST",
                url: "process/itemForSo.php",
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


    })
    </script>




</body>

</html>