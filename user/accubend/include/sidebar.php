<?php
if(isset($_SESSION['username'])){
	if($_SESSION['department']=="accubend"||$_SESSION['department']=="accubend1")
?>
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul class="ul">
	 <?php if($_SESSION['department']=="accubend1"){ ?>
  	 <li id="createBarcode"><a href="#"><i class="icon icon-barcode"></i> <span>Create Barcode</span><span class="label label-important" id="s_bc"></span></a> </li>
     <li id="barcodeList"><a href="#"><i class="icon icon-barcode"></i> <span>Control Number List w/ Barcode</span><span id="barcode" class="label label-important"></span></a> </li>
     <li id="reported_barcode"><a href="#"><i class="icon  icon-warning-sign"></i> <span>Reported Barcode</span><span id="s_reported" class="label label-important"></span></a> </li>
	 <li id="accubend_report"><a href="#"><i class="icon icon-hand-right"></i> <span>Assigned Report</span></a> </li>
	 <?php }if($_SESSION['department']=="accubend"){?>   
	
     <li id="control_number"> <a href="#"><i class="icon  icon-hand-down"></i><span>Accepted Ctrl Number</span><span class="label label-important" id="s_actn"></span></a></li>
     <li id="assigned_list"> <a href="#"><i class="icon-list-alt"></i> <span>Assigned Ctrl Number</span><span class="label label-important" id="s_assinged"></span></a> </li>
	 <li id="view_files"> <a href="#"><i class="icon-eye-open"></i><span>View Files</span></a> </li>
	  <li id="machine"><a href="#"><i class="icon-road"></i> <span>Machines</span></a> </li>
	<?php 	}?>	
	<?php if($_SESSION['department']=="accubend1"||$_SESSION['department']=="accubend"){ ?>
	<li id="estimated-finished"><a href="#"><i class="icon-calendar"></i> <span>Estimated Date Finish</span></a> </li>
	<li id="fhe_targetdate"><a href="#"><i class="icon-calendar"></i> <span>FHE Target Date</span></a> </li>
	<li id="delayed-control"><a href="#"><i class="icon-flag"></i> <span>Nearly / Delayed</span><span class="label label-important" id="nearlyDelayed"></span></a> </li>
    <li id="ctrl_list"><a href="#"><i class="icon-list-alt"></i> <span>Control Number Status</span></a> </li>
	<li id="uncreceived_item"><a href="#"><i class="icon-eye-close"></i> <span>Unreceived Parts</span></a> </li>
	<li><a href="#" id="overall"><i class="icon-external-link"></i> <span>Overall Transaction</span></a> </li>
	<li><a href="remarks_so.php"><i class="icon icon-pause"></i> <span>SO Item Remarks </span> <span
                    class="label label-important"></span></a></li> 
	<?php 	}?>	
  </ul>

</div>
<?php
	}
?>
