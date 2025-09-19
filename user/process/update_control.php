<?php
	session_start();
	include("../../connection/connection.php");
	if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
		$so_num = $_POST['so_num'];
		$user_id = $_POST['user_id'];
		$file=$_FILES["file_data_project_name"]["name"];
		$dxf_file=$_FILES["file_data_mfg_dxf_file"]["name"];
		$mfg_upload = $_FILES["file_data_mfg"]["name"];
		$ctrl_num = cleanVariable($con,$_POST['ctrl_num']);
		$ctrl_filename = $ctrl_num.".pdf";
		$ctrl_filename_rar = $ctrl_num.".rar";
		/*$target_dir = "../upload/";
		$target_dir1 = "../dxf_file/";
		$target_dir2 = "../upload_mfg_approved_dwg/";
		$target_dir3 = "../upload1/";
		$target_file = $target_dir . basename($file);
		$target_file1 = $target_dir1.basename($dxf_file);
		$target_file2 = $target_dir2.basename($mfg_upload);
		$target_file3 = $target_dir3.basename($upload2);
		$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
		$imageFileType1 = pathinfo($target_file1,PATHINFO_EXTENSION);
		$imageFileType2 = pathinfo($target_file2,PATHINFO_EXTENSION);
		$imageFileType3 = pathinfo($target_file3,PATHINFO_EXTENSION);*/
		if(isset($_FILES["file_data_dwg2"]["name"])){
			$upload2 =$_FILES["file_data_dwg2"]["name"];
		}else{
			$upload2 = '';
		}
		$sql = "update control_number set
				dwg = '$ctrl_filename' , 
				dwg1 = '$ctrl_filename',
				dwg2 = IF('$upload2'<>'','$ctrl_filename',dwg2) ,
				dxf_file = '$ctrl_filename_rar' 
				WHERE dwg IS NULL and user_id = '$user_id' and 
				so_number = '$so_num'";
		if(mysqli_query($con,$sql)){
			move_uploaded_file($_FILES["file_data_project_name"]["tmp_name"], "../upload/".$ctrl_filename);
			move_uploaded_file($_FILES["file_data_mfg_dxf_file"]["tmp_name"], "../dxf_file/".$ctrl_filename_rar);
			move_uploaded_file($_FILES["file_data_mfg"]["tmp_name"], "../upload_mfg_approved_dwg/".$ctrl_filename);
			if($upload2!=''){
				move_uploaded_file($_FILES["file_data_dwg2"]["tmp_name"], "../upload1/".$ctrl_filename);
			}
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
			$data =  stripslashes($data);
			$data = strip_tags($data);
			$data = trim($data);
			$data = html_entity_decode($data);
			$data = mysqli_real_escape_string($con, $data);
			$data =  htmlspecialchars($data);
			return $data;
		}


		
		
	
		
?>
