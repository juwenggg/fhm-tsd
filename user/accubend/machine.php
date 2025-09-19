<?php
  session_start();
  include("../../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="accubend"){
	  include("include/functions.php");
	  include("include/cookie.php");
	  function __autoload($class_name){
			include '../class/class.'.$class_name.'.php';
				
		}
?>
<link rel="stylesheet" href="css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="css/buttons.dataTables.min.css" />
<style>
label,
input,
button,
select,
textarea {
    font-size: 14px;
    font-weight: normal;
    line-height: 20px;
    margin-bottom: 18px;
}
</style>
<div class="row-fluid">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                <h5>MACHINES</h5>
            </div>
            <div class="widget-content">
                <div class="widget-box">
                    <div class="widget-title">
                        <ul class="nav nav-tabs">
                            < <li><a data-toggle="tab" href="#tab_m2">AMADA MACHINE 1</a></li>
                                <li><a data-toggle="tab" href="#tab_m3">AMADA MACHINE 2</a></li>
                                <li class="active"><a data-toggle="tab" href="#tab_m1">AMADA 3</a></li>
                                <li><a data-toggle="tab" href="#tab_m4">TAILIFT</a></li>
                                <li><a data-toggle="tab" href="#tab_m5">ALL</a></li>
                        </ul>
                    </div>
                    <div class="widget-content tab-content">
                        <div id="tab_m1" class="tab-pane active">
                            <div class="row-fluid">
                                <div class="span4">
                                    <div class="widget-box">
                                        <div class="widget-content">
                                            <img src="img/machine/amada1.jpg" />
                                        </div>
                                    </div>
                                </div>
                                <div class="span8">
                                    <div class="widget-box">
                                        <div class="widget-title">
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a data-toggle="tab" href="#tab1">STATUS</a></li>
                                                <li><a data-toggle="tab" href="#tab2">LOADS</a></li>
                                            </ul>
                                        </div>
                                        <div class="widget-content tab-content">
                                            <div id="tab1" class="tab-pane active">
                                                <p>TOTAL CONTROL NUMBER :
                                                    <strong><?php echo Machine::__countMachineLoad($con,"amada3")?></strong>
                                                </p>
                                                <p>TOTAL NUMBER OF SHEETS :
                                                    <strong><?php echo Machine::__countSheet($con,"amada3");?></strong>
                                                </p>
                                            </div>
                                            <div id="tab2" class="tab-pane">
                                                <table id="tbl_update" class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>CONTROL NUMBER</th>
                                                            <th>SO NUMBER</th>
                                                            <th>ITEM NUMBER</th>
                                                            <th>PERCENTAGE</th>
                                                            <th>TOTAL SHEETS</th>
                                                            <th>MACHINE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
											$data = Machine::__machineLoads($con,"amada3");
											if($data->num_rows > 0){
												while($row = $data->fetch_assoc()){
											?>
                                                        <tr>
                                                            <td><?php echo  $row['ctrl_number']; ?></td>
                                                            <td><?php echo $row['so_number']; ?></td>
                                                            <td><?php echo $row['item_number']; ?></td>
                                                            <td><?php echo number_format($row['percentage']*100,2).'%'; ?>
                                                            </td>
                                                            <td><?php echo $row['totalsheet']; ?></td>
                                                            <td><?php echo $row['machine']; ?></td>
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
                        </div>
                        <div id="tab_m2" class="tab-pane">

                            <div class="row-fluid">
                                <div class="span4">
                                    <div class="widget-box">
                                        <div class="widget-content">
                                            <img src="img/machine/amada1.png" />
                                        </div>
                                    </div>
                                </div>
                                <div class="span8">
                                    <div class="widget-box">
                                        <div class="widget-title">
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a data-toggle="tab" href="#tab1_a1">STATUS</a></li>
                                                <li><a data-toggle="tab" href="#tab2_a1">LOADS</a></li>
                                            </ul>
                                        </div>
                                        <div class="widget-content tab-content">
                                            <div id="tab1_a1" class="tab-pane active">
                                                <p>TOTAL CONTROL NUMBER :
                                                    <strong><?php echo Machine::__countMachineLoad($con,"amada1")?></strong>
                                                </p>
                                                <p>TOTAL NUMBER OF SHEETS :
                                                    <strong><?php echo Machine::__countSheet($con,"amada1");?></strong>
                                                </p>
                                            </div>
                                            <div id="tab2_a1" class="tab-pane">
                                                <table id="tbl_a1" class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>CONTROL NUMBER</th>
                                                            <th>SO NUMBER</th>
                                                            <th>ITEM NUMBER</th>
                                                            <th>PERCENTAGE</th>
                                                            <th>TOTAL SHEETS</th>
                                                            <th>MACHINE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
													$data = Machine::__machineLoads($con,"amada1");
													if($data->num_rows > 0){
														while($row = $data->fetch_assoc()){
													?>
                                                        <tr>
                                                            <td><?php echo  $row['ctrl_number']; ?></td>
                                                            <td><?php echo $row['so_number']; ?></td>
                                                            <td><?php echo $row['item_number']; ?></td>
                                                            <td><?php echo number_format($row['percentage']*100,2).'%'; ?>
                                                            </td>
                                                            <td><?php echo $row['totalsheet']; ?></td>
                                                            <td><?php echo $row['machine']; ?></td>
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

                        </div>
                        <div id="tab_m3" class="tab-pane">

                            <div class="row-fluid">
                                <div class="span4">
                                    <div class="widget-box">
                                        <div class="widget-content">
                                            <img src="img/machine/amada1.png" />
                                        </div>
                                    </div>
                                </div>
                                <div class="span8">
                                    <div class="widget-box">
                                        <div class="widget-title">
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a data-toggle="tab" href="#tab1_a2">STATUS</a></li>
                                                <li><a data-toggle="tab" href="#tab2_a2">LOADS</a></li>
                                            </ul>
                                        </div>
                                        <div class="widget-content tab-content">
                                            <div id="tab1_a2" class="tab-pane active">
                                                <p>TOTAL CONTROL NUMBER :
                                                    <strong><?php echo Machine::__countMachineLoad($con,"amada2")?></strong>
                                                </p>
                                                <p>TOTAL NUMBER OF SHEETS :
                                                    <strong><?php echo Machine::__countSheet($con,"amada2");?></strong>
                                                </p>
                                            </div>
                                            <div id="tab2_a2" class="tab-pane">
                                                <table id="tbl_a2" class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>CONTROL NUMBER</th>
                                                            <th>SO NUMBER</th>
                                                            <th>ITEM NUMBER</th>
                                                            <th>PERCENTAGE</th>
                                                            <th>TOTAL SHEETS</th>
                                                            <th>MACHINE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
													$data = Machine::__machineLoads($con,"amada2");
													if($data->num_rows > 0){
														while($row = $data->fetch_assoc()){
													?>
                                                        <tr>
                                                            <td><?php echo  $row['ctrl_number']; ?></td>
                                                            <td><?php echo $row['so_number']; ?></td>
                                                            <td><?php echo $row['item_number']; ?></td>
                                                            <td><?php echo number_format($row['percentage']*100,2).'%'; ?>
                                                            </td>
                                                            <td><?php echo $row['totalsheet']; ?></td>
                                                            <td><?php echo $row['machine']; ?></td>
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

                        </div>
                        <div id="tab_m4" class="tab-pane">

                            <div class="row-fluid">
                                <div class="span4">
                                    <div class="widget-box">
                                        <div class="widget-content">
                                            <img src="img/machine/hp1250-l.jpg" />
                                        </div>
                                    </div>
                                </div>
                                <div class="span8">
                                    <div class="widget-box">
                                        <div class="widget-title">
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a data-toggle="tab" href="#tab1_t">STATUS</a></li>
                                                <li><a data-toggle="tab" href="#tab1_t2">LOADS</a></li>
                                            </ul>
                                        </div>
                                        <div class="widget-content tab-content">
                                            <div id="tab1_t" class="tab-pane active">
                                                <p>TOTAL CONTROL NUMBER :
                                                    <strong><?php echo Machine::__countMachineLoad($con,"tailift")?></strong>
                                                </p>
                                                <p>TOTAL NUMBER OF SHEETS :
                                                    <strong><?php echo Machine::__countSheet($con,"tailift");?></strong>
                                                </p>
                                            </div>
                                            <div id="tab1_t2" class="tab-pane">
                                                <table id="tbl_a3" class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>CONTROL NUMBER</th>
                                                            <th>SO NUMBER</th>
                                                            <th>ITEM NUMBER</th>
                                                            <th>PERCENTAGE</th>
                                                            <th>TOTAL SHEETS</th>
                                                            <th>MACHINE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
													$data = Machine::__machineLoads($con,"tailift");
													if($data->num_rows > 0){
														while($row = $data->fetch_assoc()){
													?>
                                                        <tr>
                                                            <td><?php echo  $row['ctrl_number']; ?></td>
                                                            <td><?php echo $row['so_number']; ?></td>
                                                            <td><?php echo $row['item_number']; ?></td>
                                                            <td><?php echo number_format($row['percentage']*100,2).'%'; ?>
                                                            </td>
                                                            <td><?php echo $row['totalsheet']; ?></td>
                                                            <td><?php echo $row['machine']; ?></td>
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

                        </div>
                        <div id="tab_m5" class="tab-pane">
                            <table id="tbl_a4" class="table table-bordered" style="margin-top:50px">
                                <thead>
                                    <tr>
                                        <th>CONTROL NUMBER</th>
                                        <th>SO NUMBER</th>
                                        <th>ITEM NUMBER</th>
                                        <th>PERCENTAGE</th>
                                        <th>TOTAL SHEETS</th>
                                        <th>MACHINE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
									$data = Machine::__machineLoads($con,"");
									if($data->num_rows > 0){
										while($row = $data->fetch_assoc()){
								?>
                                    <tr>
                                        <td><?php echo  $row['ctrl_number']; ?></td>
                                        <td><?php echo $row['so_number']; ?></td>
                                        <td><?php echo $row['item_number']; ?></td>
                                        <td><?php echo number_format($row['percentage']*100,2).'%'; ?></td>
                                        <td><?php echo $row['totalsheet']; ?></td>
                                        <td><?php echo $row['machine']; ?></td>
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
    </div>
</div>



</div>

<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script>
$(document).ready(function() {
    $('#tbl_update').DataTable();
    $('#tbl_a1').DataTable();
    $('#tbl_a2').DataTable();
    $('#tbl_a3').DataTable();
    $('#tbl_a4').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ]
    });

})
</script>
<?php
  }else{
	  header("location:../index.php");
  }
?>