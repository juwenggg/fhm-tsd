<?php
	session_start();
	include("../../../connection/connection.php");
	include('../include/functions.php');
	date_default_timezone_set("Asia/Manila");
	$barcode = $_POST['barcode'];
	$process = $_POST['process'];
	foreach($process as $value){
		switch($value){
			case 'metal_forming':
				  if(checkScanMetal($con,$barcode)=='yes'){
					  updateScan($con,1,$barcode); 
				  }
				  startNew($con,$barcode,'metal_forming');
				  break;
			case 'welding':
				  if(checkScanWelding($con,$barcode)=='yes'){
					  updateScan($con,2,$barcode); 
				  }
				  startNew($con,$barcode,'welding');
				  break;
			case 'painting':
				  if(checkScanPainting($con,$barcode)=='yes'){
					  updateScan($con,3,$barcode); 
				  }
				  startNew($con,$barcode,'painting');
				  startNew($con,$barcode,'conveyor');
				  deleteConveyor($con,$barcode);
				  break;
			case 'receiving':
				  startNew($con,$barcode,'receiving'); 
				  break;	  
		}
	}
	updateIsset($con,$barcode);
	deleteHistory($con,$barcode);
	updateStatus($con,$barcode,'REWORK');
	
	
	
	
