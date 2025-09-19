<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		if(isset($_POST['mdl_sonum'])&&isset($_POST['mdl_itemid'])&&isset($_POST['mdl_qty'])&&isset($_POST['mdl_unitprice'])&&isset($_POST['mdl_paneldesc'])){
		
				$mdl_sonum = cleanVariable($con,$_POST['mdl_sonum']);	
				$mdl_itemid = cleanVariable($con,$_POST['mdl_itemid']);
				$mdl_qty = cleanVariable($con,$_POST['mdl_qty']);
				$mdl_unitprice = cleanVariable($con,$_POST['mdl_unitprice']);
				$mdl_paneldesc = cleanVariable($con,$_POST['mdl_paneldesc']);
				$sql = "UPDATE item SET panel_desc = '$mdl_paneldesc',qty='$mdl_qty',unit_price='$mdl_unitprice'  WHERE item_id = '$mdl_itemid'";
				if(mysqli_query($con,$sql)){
					echo 1;
				}
		}		
	}
	function cleanVariable($con,$data){
		$data = str_replace("/","",$data);
		$data = str_replace('""',"",$data);
		$data = str_replace('&',"",$data);
		$data = str_replace('^',"",$data);
		$data = str_replace('<',"",$data);
		$data = str_replace('>',"",$data);
		$data = str_replace(',',"",$data);
		$data = str_replace('{',"",$data);
		$data = str_replace('}',"",$data);
		$data = str_replace('`',"",$data);
		$data = str_replace('*',"",$data);
		$data = str_replace('[',"",$data);
		$data = str_replace(']',"",$data);
		$data = str_replace('{',"",$data);
		$data = str_replace('}',"",$data);
		$data =  stripslashes($data);
		$data = strip_tags($data);
		$data = trim($data);
		$data = html_entity_decode($data);
		$data = mysqli_real_escape_string($con, $data);
		$data =  htmlspecialchars($data);
		return $data;
	}


	