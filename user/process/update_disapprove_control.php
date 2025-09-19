<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
		$ctrl_edit = cleanVariable($con,$_POST['ctrl_edit']);
		$new_name = $ctrl_edit.".pdf";
		$ctrl_filename_rar = $ctrl_edit.".rar";
		if(isset($_FILES["file_data_mfg"]["name"])){
			$file_data_mfg=$_FILES["file_data_mfg"]["name"];
			removeFile($con,'mfg_file',$ctrl_edit);
			move_uploaded_file($_FILES["file_data_mfg"]["tmp_name"], "../upload_mfg_approved_dwg/".$new_name);
		}else{
			$file_data_mfg = '';
		}
		if(isset($_FILES["file_data_cad"]["name"])){
			$file_data_cad=$_FILES["file_data_cad"]["name"];
			removeFile($con,'cad_file',$ctrl_edit);
			move_uploaded_file($_FILES["file_data_cad"]["tmp_name"], "../upload/".$new_name);
		}else{
			$file_data_cad = '';
		}
		if(isset($_FILES["file_data_opt"]["name"])){
			$file_data_opt=$_FILES["file_data_opt"]["name"];
			removeFile($con,'opt_file',$ctrl_edit);
			move_uploaded_file($_FILES["file_data_opt"]["tmp_name"], "../upload1/".$new_name);
		}else{
			$file_data_opt = '';
		}
		if(isset($_FILES["file_data_dxf_file"]["name"])){
			$file_data_dxf_file=$_FILES["file_data_dxf_file"]["name"];
			removeFile($con,'dxf_file',$ctrl_edit);
			move_uploaded_file($_FILES["file_data_dxf_file"]["tmp_name"], "../dxf_file/".$ctrl_filename_rar);
		}else{
			$file_data_dxf_file = '';
		}
		$sql = "UPDATE control_number SET 
				dwg = IF('$file_data_cad'<>'','$new_name',dwg) ,
				dwg1 = IF('$file_data_mfg'<>'','$new_name',dwg1) ,
				dwg2 = IF('$file_data_opt'<>'','$new_name',dwg2) ,
				dxf_file = IF('$file_data_dxf_file'<>'','$ctrl_filename_rar',dxf_file) 
				WHERE ctrl_num = '$ctrl_edit'	
				";
		mysqli_query($con,$sql);
		$sql_update_disapprove = "UPDATE control_number set 
								  mfg_remarks = NULL ,is_Disapprove = 'no', date_Disapprove = NULL , disapproved_By = NULL
								  WHERE ctrl_num = '$ctrl_edit'	
								  ";
		$query_update = mysqli_query($con,$sql_update_disapprove);
		if($query_update){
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
		function removeFile($con,$file_type,$control_number){
			$sql = "Select * from control_number where ctrl_num = '$control_number'";
			$query  = mysqli_query($con,$sql);
			$count = mysqli_num_rows($query);
			if($count!=0){
				$row = mysqli_fetch_row($query);
				switch($file_type){
					case "cad_file":
						unlink("../upload/".$row[3]);
						break;
					case "mfg_file":
						unlink("../upload_mfg_approved_dwg/".$row[4]);
						 break;
					case "opt_file":
						unlink("../upload1/".$row[5]);
						break;
					case "dxf_file":
						unlink("../dxf_file/".$row[6]);
						break;
				}
			}
		}
		

		
		
	
		
?>
