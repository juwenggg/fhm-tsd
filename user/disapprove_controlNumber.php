<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
	  $user_id = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Fujihaya</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/fullcalendar.css" />
    <link rel="stylesheet" href="css/uniform.css" />
    <link rel="stylesheet" href="css/select2.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-media.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/jquery.gritter.css" />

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
    <?php
	function getName($con,$id){
		$sql1 = "SELECT username from user WHERE user_id = '$id' ";
		$result1 = mysqli_query($con,$sql1);
		$data = mysqli_fetch_row($result1);
		return $data[0];
	}
	function getItemNumber($con,$id){
		
		$sql1 = "SELECT item_number from control_number WHERE ctrl_num = '$id' ";
		$result1 = mysqli_query($con,$sql1);
		while($row = mysqli_fetch_assoc($result1)){
			return array($row['item_number']);
		}
		
	}
?>

    <!--sidebar-menu-->

    <!--main-container-part-->
    <div id="content">
        <!--breadcrumbs-->
        <?php
	include("include/content-header.php");

?>
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                            <h5>USER LOGS</h5>
                        </div>
                        <div class="widget-content table-responsive">
                            <table class="table table-bordered table-striped" style="overflow:scroll">
                                <thead>
                                    <tr>
                                        <th>SO NUMBER</th>
                                        <th>ITEM NUMBER</th>
                                        <th>CONTROL NUMBER</th>
                                        <th>PROJECT TYPE</th>
                                        <th>STATUS</th>
                                        <th>DRAW BY</th>
                                        <th>DRAWING FILE</th>
                                        <th>DXF FILE</th>
                                        <th>DRAWING DATE UPLOADED </th>
                                        <th>RECEIVED BY </th>
                                        <th>DATE RECEIVED </th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
				 		$sql = "SELECT * FROM control_number WHERE is_Disapprove = 'yes' and user_id = '$user_id' GROUP BY ctrl_num";
						$result = mysqli_query($con,$sql);
						if(mysqli_num_rows($result)>0){	
							while($row = mysqli_fetch_assoc($result)){
									 $ctrl = $row['ctrl_num'];
					?>
                                    <tr id="header<?php echo $row['ctrl_num'] ?>">
                                        <td><?php echo $row['so_number'] ?></td>
                                        <td><?php 
									$sql1 = "Select item_number from control_number WHERE ctrl_num = '$ctrl'";
									$result1 = mysqli_query($con,$sql1);
									while($row1 = mysqli_fetch_assoc($result1)){
										echo $row1['item_number'].',';
										
									}
								?></td>
                                        <td><?php echo $row['ctrl_num'] ?></td>
                                        <td><?php echo $row['project_type'] ?></td>
                                        <td><?php echo ucfirst($row['status']) ?></td>
                                        <td><?php echo strtoupper(getName($con,$row['user_id'])); ?></td>
                                        <td>
                                            <a class="btn btn-success"
                                                href="view_upload.php?filename=<?php echo $row['dwg']; ?>"><?php echo $row['dwg'] ?></a>
                                            <a class="btn btn-success"
                                                href="view_upload2.php?filename=<?php echo $row['dwg1']; ?>"><?php echo $row['dwg1'] ?></a>
                                            <?php if($row['dwg2']!=''){ ?>
                                            <a class="btn btn-success"
                                                href="view_upload3.php?filename=<?php echo $row['dwg2']; ?>"><?php echo $row['dwg2'] ?></a>
                                            <?php } ?>
                                        </td>
                                        <td><a class="btn btn-info"
                                                href="download_dxf.php?filename=<?php echo $row['dxf_file']; ?>">download</a>
                                        </td>
                                        <td><?php echo $row['date'] ?></td>
                                        <td><?php echo $row['rcvd_by'] ?></td>
                                        <td><?php echo $row['date_accepted'] ?></td>
                                        <td>
                                            <?php if($row['rcvd_by']==""||$row['rcvd_by']=='NULL'){
											if($_SESSION['id']==$row['user_id']){ 
												if($row['is_approved']=="no"){
									?>
                                            <a class="icon icon-trash btn btn-danger span12" href="#"
                                                onClick="deleteCtrl('<?php echo $row['ctrl_num'] ?>')"></a>
                                            <a class="icon icon-pencil btn btn-info span12" href="#"
                                                onClick="editControl('<?php echo $row['ctrl_num'] ?>')"></a>
                                            <?php } 
									}
								}?>
                                        </td>
                                    </tr>
                                    <tr id="footer<?php echo $row['ctrl_num'] ?>">
                                        <th>Disapproved By: </th>
                                        <td colspan="3">
                                            <b><?php echo strtoupper(getName($con,$row['disapproved_By'])) ?></b></td>
                                        <th>Date Dispproved: </th>
                                        <td colspan="2"><b><?php echo strtoupper($row['date_Disapprove']) ?></b></td>
                                        <th>Remarks</th>
                                        <td colspan="5"><b><?php echo strtoupper($row['mfg_remarks']) ?></b></td>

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
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                        </div>
                        <div class="widget-content">
                            <div class="widget-content">
                                <div id="myModal" class="modal hide">
                                    <div class="modal-header">
                                        <h5 id="modal_header" class="modal-title"></h5>
                                    </div>
                                    <div class="modal-body">
                                        <p>Loading.....</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                        </div>
                        <div class="widget-content">
                            <div class="widget-content">
                                <div id="modalEdit" class="modal hide">
                                    <div class="modal-header">
                                        <button data-dismiss="modal" class="close" type="button">×</button>
                                        <h4 class="modal-title">UPDATE DRAWING</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="control-group">
                                            <label class="control-label">CONTROL NUMBER</label>
                                            <div class="controls">
                                                <span class="add-on bg_lg"></span><input class="span12" type="text"
                                                    id="ctrl_edit" readonly />
                                            </div>
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">CAD DRAWING</label>
                                            <div class="controls">
                                                <span></span><input type="file" id="cad_dwg" />
                                                <p id="uploaderror"></p>
                                            </div>
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">MANUFACUTIRING DRAWING</label>
                                            <div class="controls">
                                                <span class="add-on bg_lg"><input type="file" id="mfg_drawing" />
                                            </div>
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">UPLOAD DRAWING 2 (*optional*)</label>
                                            <div class="controls">
                                                <span></span><input type="file" id="opt_dwg" />
                                            </div>
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">UPLOAD DXF FILE(*.rar file only)</label>
                                            <div class="controls">
                                                <span></span><input type="file" id="dxf_file" name="dxf_file" />
                                            </div>
                                        </div>
                                        <div class="form-actions">
                                            <button type="button" id="btn_update"
                                                class="btn btn-success">UPDATE</button>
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
        <script src="js/bootstrap.min.js"></script>
        <script>
        function deleteCtrl(ctrl) {
            var a = confirm('Are you sure you want to delete control number ' + ctrl + ' ?');
            if (a == true) {

                $.ajax({
                    type: 'post',
                    url: 'process/deleteDisapproveCtrl.php',
                    data: {
                        ctrl: ctrl
                    },
                    success: function(data) {
                        if (data == 1) {
                            $('#myModal').modal('toggle');
                            alert('Successfully Deleted!');
                            $('#header' + ctrl).hide();
                            $('#footer' + ctrl).hide();

                        } else {
                            alert(data)
                            $('#myModal').modal('toggle');
                        }
                    },
                    beforeSend: function() {
                        $('#myModal').modal();
                    }
                })

            }
        }

        function editControl(ctrl) {
            $('#ctrl_edit').val(ctrl);
            $('#modalEdit').modal();
        }
        $(document).ready(function() {
            $('#btn_update').click(function(e) {
                e.preventDefault();
                var ctrl_edit = $('#ctrl_edit').val();
                var cad_ext = $('#cad_dwg').val().split('.').pop().toLowerCase();
                var mfg_ext = $('#mfg_drawing').val().split('.').pop().toLowerCase();
                var opt_ext = $('#opt_dwg').val().split('.').pop().toLowerCase();
                var dxf_file_ext = $('#dxf_file').val().split('.').pop().toLowerCase();
                if (ctrl_edit == '') {
                    alert("Control number should not be empty!");
                } else if ($.inArray(cad_ext, ['pdf']) == -1 && $.inArray(mfg_ext, ['pdf']) == -1 && $
                    .inArray(opt_ext, ['pdf']) == -1 && $.inArray(dxf_file_ext, ['rar']) == -1) {
                    alert("Invalid file!");
                } else {

                    var file_data_mfg = $('#mfg_drawing').prop('files')[0];
                    var file_data_cad = $('#cad_dwg').prop('files')[0];
                    var file_data_opt = $('#opt_dwg').prop('files')[0];
                    var file_data_dxf_file = $('#dxf_file').prop('files')[0];
                    var form_data = new FormData();
                    form_data.append('file_data_mfg', file_data_mfg);
                    form_data.append('file_data_cad', file_data_cad);
                    form_data.append('file_data_opt', file_data_opt);
                    form_data.append('file_data_dxf_file', file_data_dxf_file);
                    form_data.append('ctrl_edit', ctrl_edit);
                    $.ajax({
                        url: 'process/update_disapprove_control.php',
                        type: "POST",
                        contentType: false,
                        processData: false,
                        cache: false,
                        data: form_data,
                        success: function(data) {
                            if (data == 1) {
                                alert("Successfully Updated!");
                                $('#modalEdit').modal('toggle');
                                $("#so_number").change();
                                $('#ctrl_edit').val('');
                                $('#cad_dwg').val('');
                                $('#mfg_drawing').val('');
                                $('#dxf_file').val('');
                            } else {
                                alert(data);
                            }
                        },
                        beforeSend: function() {
                            $('#btn_update').attr('disabled', 'disabled');
                            $('#btn_update').html("Loading...");
                        }
                    });
                }
            })
        })
        </script>
        <?php
  }
 ?>
</body>

</html>