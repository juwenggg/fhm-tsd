<?php
	session_start();
	include("../../connection/connection.php");
		$ctrl_edit = cleanVariable($con,$_POST['ctrl_edit']);
		$ctrl_num = cleanVariable($con,$_POST['ctrl_num']);
		if(isset($ctrl_edit)){
			$sql = "UPDATE control_number SET 
					ctrl_num = '$ctrl_edit'
					WHERE ctrl_num = '$ctrl_num'";
			if(mysqli_query($con,$sql)){
				echo 1;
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
			$data = str_replace(' ',"",$data);
			$data = str_replace('(',"",$data);
			$data = str_replace(')',"",$data);
			$data = strtoupper($data);
			$data =  stripslashes($data);
			$data = strip_tags($data);
			$data = trim($data);
			$data = html_entity_decode($data);
			$data = mysqli_real_escape_string($con, $data);
			$data =  htmlspecialchars($data);
			return $data;
		}
		

		
		
	
		
?>
