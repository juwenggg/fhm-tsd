<?php
session_start();
include("../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
$today = date("Y-m-d");
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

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
		<!-- for auto fill in po number did not work-->
		<!-- sorting table coming from here -->
		<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css" />
		<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
		<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
		<!-- some new icons -->
		<link rel="stylesheet" href="../font/bootstrap-icons.min.css">

		<!-- Script working for auto filter-->
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

		<!-- jQuery UI -->
		<!--<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>-->
		<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
		<script type="text/javascript"></script>
		<style>
			.table tbody tr:hover td,
			.table tbody tr:hover th {
				background-color: #eeeeea;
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
		function getUser($con, $userid)
		{
			$sql_checkSo = "Select username from user  WHERE user_id = '$userid'";
			$result = mysqli_query($con, $sql_checkSo);
			$row = mysqli_fetch_row($result);
			echo $row[0];
		}
		function getDeliveryWeek($con, $so, $items)
		{
			$sql_checkSo = "Select edw,delivery_date from item  WHERE item_number ='$items' and so_number = '$so'";
			$result = mysqli_query($con, $sql_checkSo);
			$row = mysqli_fetch_row($result);
			echo $row[0] . 'th Week (' . $row[1] . ' )';
		}
		function checkifHasMo($con, $so, $item)
		{
			$sql = "
				SELECT
					m.* 
				FROM
					mo_number m
				WHERE   
				  m.`so_number` = '$so'
				  AND m.`item_number` = '$item'
				";
			$query  = $con->query($sql);
			return $query->num_rows;
		}
		?>
		<!--sidebar-menu-->

		<!--main-container-part-->
		<div id="content">
			<!--breadcrumbs-->
			<div id="content-header">
				<?php include("include/home.php") ?>
			</div>
			<!--End-breadcrumbs-->
			<style type="text/css">
				.new-po {
					margin-top: 10px;
					margin-left: 10px;
					margin-right: 10px;
				}

				.new-po-li {
					background: #2E363F;
					color: #f2f2f2;
					float: left;
					pointer-events: none;
				}

				.same-po {
					margin-top: 10px;
					margin-left: 10px;
					margin-right: 10px;
				}

				.same-po-li {
					background: #2E363F;
					color: #f2f2f2;
					float: right !important;
					pointer-events: none;
				}
			</style>
			<style type="text/css">
				.ui-autocomplete {

					position: absolute;
					top: 100%;
					left: 0;
					z-index: 1000;
					float: left;
					display: none;
					min-width: 160px;
					padding: 4px 0;
					margin: 0 0 10px 20px;
					list-style: none;
					background-color: #fff;
					border-color: #ccc;
					border-style: solid;
					border-width: 1px;
					-webkit-border-radius: 5px;
					-moz-border-radius: 5px;
					border-radius: 5px;
					-webkit-box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
					-moz-box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
					box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
				}
			</style>
   
			<!--Action boxes-->
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span8">
						<div class="widget-box">
							<div class="widget-title">

								<ul class="nav nav-tabs">
									<li class="active"><a data-toggle="tab" href="#tab1">ISSUE LIST</a></li>
								</ul>
							</div>
								

 
							<div class="widget-content tab-content">
								<!-- boc table or the first table id=tab1 -->
								<div id="tab1" class="tab-pane active">

									<table id="mytable" class="table table-bordered table-striped">
										<thead>
											<tr>
												<th></th>
												<th>PO NUMBER</th>
												<th>SO NUMBER</th>
												<th>ITEM NUMBER</th>
												<th>PROJECT NAME</th>
												<th>CUSTOMER NAME</th>
												<th>PANEL DESCRIPTION</th>
												<th>ITEM TYPE</th>
												<th>QTY</th>
												<th hidden></th><!--for boc -->
											</tr>
										</thead>
										<tbody>
											<?php
											$sql = "SELECT 
													mlog.*,
													ep.po_number,
													i.panel_desc,
													i.category_item,
													s.prject_name,
													s.cust_name
													FROM merchandising_defectivelogs mlog
													LEFT JOIN item i ON mlog.so_number  = i.so_number AND mlog.item_number = i.item_number
													LEFT JOIN so_number s ON mlog.so_number = s.so_number  
													LEFT JOIN mer_ppic ep ON mlog.so_number = ep.so_number AND mlog.item_number = ep.item_number";
											$result = $con->query($sql);
											$count = mysqli_num_rows($result);
											//	$bo_type = "boc";
											if ($result->num_rows > 0) {
												while ($row = $result->fetch_assoc()) {
											?>
													<tr>
														<td>
														<div class="center-checkbox">
														<input type="checkbox" id="chk1" name="chk1" class="ui-checkbox" value="<?php echo $row['item_number'] ?>"></td>
														</div>
														<td><?php echo $row['po_number'] //1 ?></td>
														<td><?php echo $row['so_number'] //2 ?></td>
														<td><?php echo $row['item_number'] //3 ?></td>
														<td><?php echo $row['prject_name'] //4 ?></td>
														<td><?php echo $row['cust_name'] //5 ?></td>
														<td><?php echo $row['panel_desc'] //6 ?>
														<td><?php echo $row['category_item'] //7 ?></td>
														<td><?php echo $row['qty'] //8 ?></td>
														<td hidden><?php echo $row['bo_type'] // 9
																	?></td>
													</tr>
											<?php
												}
											}
											?>
										<tbody>

									</table>
									<!-- finish later -->
								<!-- Add the necessary HTML for the button -->
								<button type="button"  id="btn-check_1" title="CHECK ALL" data-toggle="tooltip"><span id="boot-icon" class="bi bi-check-square"	></span></button>
								<button type="button"  id="btn-uncheck_1" title="UNCHECK ALL" data-toggle="tooltip"><span class="bi bi-square"></span></button>




						</div>


					<!---->
					</div>
					</div>
					</div>



					<!-- tab1 -->
					<div id="tab1" class="tab-pane active">
						   <div id="form-tab1" class="form-container active"	>
							<div class="span4"  style="margin-left: 15px;">
								<div class="widget-box">
									<div class="widget-title"	> <span class="icon"> <i class="icon-list"></i> </span>
										<h5>PO ISSUE STATUS</h5>
									</div>
									<div class="widget-content" >   
										<form action="#" method="get"  >
											<div class="control-group">
												<label class="control-label">REMARKS</label>
												<div class="controls">
													<input type="text" id="updateRemarks" class="span12" />
												</div>
											</div>

											<div class="control-group">
												<label class="control-label">DATE RETURN</label>
												<div class="controls">
													<input type="date" id="issue_date" class="span12" />
												</div>
											</div>

											<div class="form-actions">
												<button type="button" id="createmo" name="createmo" class="btn btn-success">SAVE</button>
											</div>
										</form>

									</div>
								</div>
							</div>
						</div>








						<!-- -->
					</div>
				</div>

				<!--End-breadcrumbs-->
				<hr />
			</div>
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
		<!--<script src="js/matrix.tables.js"></script>-->
		<!-- link of sweet alert -->
		<!--<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>-->

		<!--downloaded package ni swal too dawala -->
        <link rel="stylesheet" href="../sweetalert2/sweetalert2.min.css">
        <script src="../sweetalert2/sweetalert2.all.min.js"></script>








			<!--<script src="js/matrix.js"></script>
			<script src="js/matrix.tables.js"></script>
		-->
		<!--eto ang pag kakaayos nun mga js scripts para sa checkbox all ang pagination -->
			<!--<script src="js/bootstrap.min.js"></script>
			<script src="js/jquery.min.js"></script>	
			<script src="js/jquery.ui.custom.js"></script>-->
			<!-- eto tatlo sa taas-->

			<!--<script src="js/jquery.uniform.js"></script>
			<script src="js/select2.min.js"></script>
			<script src="js/jquery.dataTables.min.js"></script>-->
				
			<!--<script src="js/bootstrap.min.js"></script>-->
			<!-- not compatible with the modal i use in 3 tab of table 3 -->
			<script>
				//for the dynamic form
				/*$(document).ready(function() {
				  $('.form-container').not('.active').hide();
				  $('.nav-tabs a').click(function(e) {
				    e.preventDefault();
				    var target = $(this).attr('href');
				    $('.form-container').hide();
				    $(target + ' .form-container').show().siblings('.form-container').hide();
				    $(target + ' .form-container').first().addClass('active').show();
				    $(target + ' .form-container').not(':first').removeClass('active').hide();
				  });
				}); */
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
        max-height: 100px; /* Adjust this value to set the maximum height of the suggestions list */
        overflow-y: auto; /* Add a scroll bar when the content overflows */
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
<script>
	//all of this is just for the button
$(document).ready(function(){
    $('#btn-check_1').click(function(){
        $('#tab1 #mytable input[type="checkbox"]').prop('checked', true); // Target checkboxes within the specific table
    });

    $('#btn-uncheck_1').click(function(){
        $('#tab1 #mytable input[type="checkbox"]').prop('checked', false); // Target checkboxes within the specific table
    });
});
</script>

			<script>
				//first table of 1 and 2 for the left side 
				$(document).ready(function() {
					var table1 = $('#mytable').DataTable({
						"bJQueryUI": true,
						"sPaginationType": "full_numbers",
						"sDom": '<""l>t<"F"fp>'
					});
					


					$('#createmo').click(function(event) {
						
						var myCheckboxes = new Array();
					//	var availabilty = $('#availabilty').val();
						var updateRemarks = $('#updateRemarks').val();
						var issue_date = $('#issue_date').val();
						if (table1.$("input:checked").length > 0) {


							if (table1.$("input:checked").length > 0) {
								table1.$("input:checked").each(function() {
									myCheckboxes.push({
										table: 'table1', // include table identifier
										po_number: $(this).closest('tr').children().eq(1).html(),
										so_number: $(this).closest('tr').children().eq(2).html(),
										item_number: $(this).closest('tr').children().eq(3).html(),
										category: $(this).closest('tr').children().eq(7).html(),
										qty: $(this).closet('tr').children().eq(8).html (),
										bo_type: $(this).closest('tr').children().eq(9).html(),
										updateRemarks: updateRemarks,
										issue_date: issue_date
									});
								});
								console.log(myCheckboxes);
								processData(myCheckboxes, table1, 'table1');
							}


							//}
							$('#issue_date').trigger('input');
						} else {
						//	alert("Please select a checkbox for the SO number");
							  Swal.fire({
                                             icon: 'warning',
                                             title: 'No Selected Checkbox',
                                             text: 'Please Select a Checkbox for the PO Number',
                                         })
						}
					});

					function processData(myCheckboxes) {
						// function body
						if (myCheckboxes.length <= 0) {
							//alert("Please select a checkbox for the SO number");
							 Swal.fire({
                                             icon: 'warning',
                                             title: 'No Selected Checkbox',
                                             text: 'Please select a checkbox for the SO number',
                                         })
							} else {
						
								if(issue_date == ""){
									alert("empty");
									return;
								}

								$.ajax({
									type: 'post',
									url: 'process_mer/',
									data: {
										myCheckboxes: myCheckboxes
									},
									success: function(data) {
										//alert("Successfully Updated!");
										 Swal.fire({
                                          icon: 'success',
                                          title: 'Successfully',
                                          text: 'Data Save Successfully',
                                        }).then(() => {
                                          location.reload(true);
                                        });

									},
									beforeSend: function() {

										$('#btnEnter').attr('disabled', 'disabled');
										$('#btnEnter').val("UPDATING....")
									}

								})//ajax 
							


							//
						}
						//
					}




				})
			</script>

		<?php

	} else {
		header("location:../index.php");
	}
		?>

	</body>

	</html>


