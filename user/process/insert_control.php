<?php
session_start();
include("../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
if(isset($_SESSION['username'])&&$_SESSION['department']=="cad"){
	if(isset($_FILES["file_data_dwg2"]["name"])){
			$upload2 =$_FILES["file_data_dwg2"]["name"];
	}else{
		$upload2 = '';
	}
	$today = date("Y-m-d");
	$so_num = cleanVariable($con,$_POST['so_num']);
	$ctrl_num = cleanVariable($con,$_POST['ctrl_num']);
	$status = cleanVariable($con,$_POST['status']);
	$draw = cleanVariable($con,$_POST['draw']);
	$remarks = $_POST['remarks'];
	$user_id = $_POST['user_id'];
	$send_to = $_POST['send_to'];
	$file=$_FILES["file_data_project_name"]["name"];
	$dxf_file=$_FILES["file_data_mfg_dxf_file"]["name"];
	$mfg_upload = $_FILES["file_data_mfg"]["name"];
	$ctrl_filename = $ctrl_num.".pdf";
	$ctrl_filename_rar = $ctrl_num.".zip";
	$rush = $_POST['rush'];
	$mq = 0 ;
	$mfg_qty = 0;
	
	$items = json_decode($_POST['myCheckboxes']);
	if(move_uploaded_file($_FILES["file_data_project_name"]["tmp_name"], "../upload/".$ctrl_filename)&&move_uploaded_file($_FILES["file_data_mfg_dxf_file"]["tmp_name"], "../dxf_file/".$ctrl_filename_rar)&&move_uploaded_file($_FILES["file_data_mfg"]["tmp_name"], "../upload_mfg_approved_dwg/".$ctrl_filename)){	
		if($upload2!=''){
			move_uploaded_file($_FILES["file_data_dwg2"]["tmp_name"], "../upload1/".$ctrl_filename);
		}
		$i=0;
		while($i!=count($items)){
			$mfg = getMfgQty($con,$items[$i],$so_num);
			$accu = getAccuPrice($con,$so_num,$items[$i]);
			$fpft = getFpft($con,$items[$i],$so_num);
			
			$sql1 = "UPDATE approved_item SET isUploaded='yes' WHERE so_number ='$so_num' and item_number = '$items[$i]'";
			mysqli_query($con,$sql1);
			if($mfg>$accu['grand_total']){
				//$mfg_qty =  ceil($accu['grand_total']/$accu['item_price']);
				$mq = $accu['grand_total']/$accu['item_price'];
				if($mq<1){
					$mfg_qty = 0;
				}else{
					$mfg_qty =  ceil($accu['grand_total']/$accu['item_price']);
				}
				
				if($fpft['fpft_qty']>$mfg_qty){
					$sql_qa= "DELETE FROM fpft WHERE item_number = '$items[$i]' AND so_number = '$so_num'";
					mysqli_query($con,$sql_qa);
				}
				$sql_mfg = "UPDATE mfg_qty_made set item_done = '$mfg_qty' WHERE item_number = '$items[$i]' AND so_number = '$so_num'";
				mysqli_query($con,$sql_mfg);
				insertControl($con,$ctrl_num,$status,$remarks,$draw,$user_id,$today,$items[$i],$so_num,$send_to,$rush,$ctrl_filename,$ctrl_filename_rar,$upload2);
				echo 1;
				
			}else{
				//echo 'ok';
				insertControl($con,$ctrl_num,$status,$remarks,$draw,$user_id,$today,$items[$i],$so_num,$send_to,$rush,$ctrl_filename,$ctrl_filename_rar,$upload2);
				echo 1;
				//	echo $mq;
			}
			$i++;
		}
	}else{
			
			echo "Error in uploading!";
			//echo 2;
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
	function getAccuPrice($con,$so,$items){
			
			$qty = 0;
			$price = 0;
			$percent = 0;
			$total_perc = 0;
			$sub_total = 0;
			$grand_total = 0;
			$percent_total = 0;
			$item_price = 0;
			$input_price = 0;
			$sql1 = "
				SELECT  c.ctrl_num,i.`qty`*i.unit_price AS item_price,unit_price,i.`qty`,
				IFNULL((SELECT COUNT(p.barcode) FROM receiving p  WHERE p.`control_number` = c.ctrl_num),0) AS total_barcode ,
				IFNULL((SELECT COUNT(r.barcode) FROM receiving r  WHERE r.`control_number` = c.ctrl_num AND r.`receive_date` IS NOT NULL),0) AS total_receive
				FROM control_number c
				LEFT JOIN item i ON i.`so_number` = c.`so_number` AND i.`item_number` = c.`item_number`
				WHERE c.so_number = '$so' AND c.item_number = '$items'
			";
			$result1 = mysqli_query($con,$sql1);
			$count_res = mysqli_num_rows($result1);
			while($row = mysqli_fetch_assoc($result1)){
				if($row['total_receive']==0){
					$percent = 0;
				}else{
					$percent = $row['total_receive']/$row['total_barcode'];
				}
				
				$total_perc+=$percent;
				$price = $row['item_price'];
				$item_price = $row['unit_price'];
				$qty = $row['qty'];
			}
			
			$sub_total = $total_perc*$price;
			$count_res+=1;
			$grand_total = $sub_total/$count_res;
			
			$data['grand_total'] = $grand_total;
			$data['item_price'] = $item_price;
			return $data;
	}
	
	function getMfgQty($con,$item,$so){
		$sql1 = "
				SELECT 
					m.item_done*i.unit_price
				FROM 
					mfg_qty_made m
				LEFT JOIN 
					item i
				ON
					m.item_number = i.item_number AND m.so_number = i.so_number
				WHERE 
					m.so_number = '$so' AND m.item_number = '$item'
		";
		$query = mysqli_query($con,$sql1);
		$count = mysqli_num_rows($query);
		$data = mysqli_fetch_row($query);
		return $data[0];
		//echo $count;
		
	}
	function getFpft($con,$item,$so){
		$sql1 = "
				SELECT
					IFNULL(SUM(f.`fpft_actual`)*i.`unit_price`,0),
					IFNULL(SUM(f.`fpft_actual`),0),
					f.*
				FROM
					fpft f 
				LEFT JOIN 
					item i
				ON
					f.`so_number` = i.so_number AND f.`item_number` = i.item_number
				WHERE
					f.`so_number`  = '$so' and f.`item_number`  = '$item'
		";
		$query = mysqli_query($con,$sql1);
		$count = mysqli_num_rows($query);
		$row = mysqli_fetch_row($query);
		$data['price'] = $row[0];
		$data['fpft_qty'] = $row[1];
		return $data;
	}
	function insertControl($con,$ctrl_num,$status,$remarks,$draw,$user_id,$today,$item_num,$so_num,$send_to,$rush,$ctrl_filename,$ctrl_filename_rar,$upload2){
		if($upload2!=''){
			$sql = "INSERT INTO control_number (ctrl_num,dwg,dwg1,dwg2,dxf_file,status,remarks,draw_by,user_id,date,item_number,so_number,send_to,is_rush)
					VALUES ('$ctrl_num','$ctrl_filename','$ctrl_filename','$ctrl_filename','$ctrl_filename_rar','$status','$remarks','$draw','$user_id','$today','$item_num','$so_num','$send_to','$rush')";
			$query = mysqli_query($con,$sql);
		}else{
			$sql2 = "INSERT INTO control_number (ctrl_num,dwg,dwg1,dxf_file,status,remarks,draw_by,user_id,date,item_number,so_number,send_to,is_rush)
					VALUES ('$ctrl_num','$ctrl_filename','$ctrl_filename','$ctrl_filename_rar','$status','$remarks','$draw','$user_id','$today','$item_num','$so_num','$send_to','$rush')";
			$query2 = mysqli_query($con,$sql2);
		}
		
	}
		
		
		
		
  
  