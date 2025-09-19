<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="accounting"){
		include("../../../connection/connection.php");
		date_default_timezone_set("Asia/Manila");
		$date = date("Y-m-d");
		$person = $_SESSION['id'];
		if(isset($_POST['process'])){
			$process = cleanVariable($con,$_POST['process']);
			switch($process){
				case 1:
					if(isset($_POST['myCheckboxes'])){
						if(count($_POST['myCheckboxes']) > 0){
							foreach($_POST['myCheckboxes'] as $i){
								$sql = "UPDATE merchandising_dr SET is_acctg_accepted = 'yes' ,acc_date_accepted = '$date', acc_accepted_by = '$person' WHERE merchandising_drid = '$i'";
								$query = $con->query($sql);

							}
							echo 1;
						}else{
							//Please select dr number
							echo 2;
						}
					}
					/*if(isset($_POST['ddate'])&&isset($_POST['invoicenumber'])){
						$ddate =  $_POST['ddate'];
						$invoicenumber = $_POST['invoicenumber'];
						foreach($_POST['myCheckboxes'] as $key){
							
							
							$dr_number = $key['drnumber'];
							
								$sql = "UPDATE merchandising_dr SET is_billed  = 1 WHERE dr_number = '$dr_number'";
								$con->query($sql);
								
								
								$sql1 = "INSERT INTO merchandising_invoice(sales_invoice,dr_number,invoice_date,transaction_date,transacted_by) 
													VALUES('$invoicenumber','$dr_number','$ddate','$date','$person')";
								$con->query($sql1);
								
								
							
						}
					}*/
				break;
				case 2:
					if(isset($_POST['myCheckboxes'])){
						if(count($_POST['myCheckboxes']) > 0){
							foreach($_POST['myCheckboxes'] as $i){
								$sql = "UPDATE merchandising_dr SET is_acctg_accepted = 'no' ,acc_date_accepted = 'NULL', acc_accepted_by = 'NULL' WHERE merchandising_drid = '$i'";
								$query = $con->query($sql);

							}
							echo 1;
						}else{
							//Please select dr number
							echo 2;
						}
					}
				break;
				case 3:
					
					if(isset($_POST['ddate'])&&isset($_POST['invoicenumber'])){
						$ddate =  $_POST['ddate'];
						$invoicenumber = $_POST['invoicenumber'];
						foreach($_POST['myCheckboxes'] as $key){
							
							
							$invoice = $key['invoice'];
							
								$sql = "UPDATE merchandising_invoice SET sales_invoice  = '$invoicenumber',invoice_date = '$ddate' WHERE sales_invoice = '$invoice'";
								$con->query($sql);
								
								
						}
					}
				break;
			}
		
		}
	}
	
	
	function checkIfHasBilling($con,$so,$item){
		$sql = "SELECT * FROM merchandising_billing where so_number='$so' AND item_number = '$item'";
		$query = $con->query($sql);

		return $query->num_rows;	
	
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
	
	