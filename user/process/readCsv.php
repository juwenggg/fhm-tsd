<?php
	session_start();
	include("../../connection/connection.php");
	date_default_timezone_set('Asia/Manila');
	if(isset($_SESSION['username'])&&$_SESSION['department']=="admin"){
		$sonum = $_POST['sonum'];
		$file=$_FILES["file_data"]["name"];
		$docu = fopen($_FILES["file_data"]["tmp_name"],'r');
		fgetcsv($docu);
		while($row = fgetcsv($docu)){
			if($row[6]!=""){
				$item_number = cleanVariable1($con,$row[0]);
				$lcf = cleanVariable($con,$row[1]);
				$panel_desc = cleanVariable($con,$row[2]);
				$so_number = cleanVariable($con,$row[3]);
				$qty = cleanVariable($con,$row[4]);
				$unit_price = cleanVariable($con,$row[5]);
				$lt = cleanVariable($con,$row[6]);
				$today=date('Y-m-d H:i:s');


				if($sonum!=$so_number){
					echo 2;
					die();
				}else{
					if(checkSoItem($con,$so_number,$item_number)==0){

						$sql_lt="INSERT INTO item_lead_time(so_number,item_number,lead_time) VALUES ('$sonum','$item_number','$lt')";
						mysqli_query($con,$sql_lt);	

						$sql = "Insert into item(item_number,lcf,panel_desc,so_number,qty,unit_price,item_dateinput) VALUES ('$item_number','$lcf','$panel_desc','$so_number','$qty','$unit_price','$today')";
						$query = mysqli_query($con,$sql);
						if($query){
							echo 1;
						}
					}else{
						echo 3;
					}
					
				}
			}
		}
	}
		function checkSoItem($con,$so_number,$item_number){
			$sql = "Select * from item where item_number = '$item_number' and so_number = '$so_number'";
			$query = mysqli_query($con,$sql);
			$count = mysqli_num_rows($query);
			return $count;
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
			$data = str_replace("'",'',$data);
			$data =  stripslashes($data);
			$data = strip_tags($data);
			$data = trim($data);
			$data = html_entity_decode($data);
			$data = mysqli_real_escape_string($con, $data);
			$data =  htmlspecialchars($data);
			return $data;
		}
		function cleanVariable1($con,$data){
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
			$data = str_replace("'",'',$data);
			$data = str_replace(".",'-',$data);
			$data =  stripslashes($data);
			$data = strip_tags($data);
			$data = trim($data);
			$data = html_entity_decode($data);
			$data = mysqli_real_escape_string($con, $data);
			$data =  htmlspecialchars($data);
			return $data;
		}
	
?>
