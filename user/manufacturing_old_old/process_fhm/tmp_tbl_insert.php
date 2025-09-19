<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");
if(isset($_SESSION['username'])&&$_SESSION['department']=="mfg"){
	$user_id = $_SESSION['id'];// the id of the user
  $datetime = date('Y-m-d H:i:s');
//the category_base_data , slice_data and outer_data is the main data for the tables
  $category_base_data = json_decode($_POST['cat_data'], true);// with categories
  $slice_data = json_decode($_POST['cat_none'], true);// data that being cut by the categories and also no categories
  $outer_data = json_decode($_POST['cat_out'], true);// higher then categories or no categories
 	$name_data = json_decode($_POST['name_data'], true); //string ❌ not needed
  $desc_data = json_decode($_POST['desc_data'], true); //string ❌ not needed
  $type_data = json_decode($_POST['type_data'], true); //this string
  $so = json_decode($_POST['sonum'], true); //this string
  $itm = json_decode($_POST['itm'], true);
  $encl_data = json_decode($_POST['encl_move'], true); //this string
  $gen_data = json_decode($_POST['gen_move'], true);
	$control_number = json_decode($_POST['control_num'], true);



//with categories only and data below them
foreach ($category_base_data as $category_base) {
  	$cb_name = $category_base_names[] = $category_base['category'];
  	$sql_find = "SELECT item_id,item_number, so_number FROM item WHERE so_number = '$so' AND item_number = '$itm' ";
  	$res_find = $con->query($sql_find);
  	if($res_find->num_rows>0){
  		while($row = $res_find->fetch_assoc()){
  			$itm_id = $row['item_id'];
  		}
  	}
  //pasok muna una sa item_category para kahit wala data sa datacols papasok
  $sql_sel1 = "SELECT category FROM item_category WHERE category = '$cb_name' ";
				$res_sel1 = $con->query($sql_sel1);
				if($res_sel1->num_rows>0){
					//break;
				}else{
					$sql_ins1 = "INSERT INTO item_category(category) VALUES ('$cb_name')";
					$res_ins1 = $con->query($sql_ins1);
				}

			$cb_data = $category_base['data'];
			foreach ($cb_data as $key => $value) {
		  $col3 = $data_cols['col1'][$key][] = $value[1];
		  $col4 = $data_cols['col2'][$key][] = $value[2];
		  $col5 = $data_cols['col3'][$key][] = $value[3];
		  $col6 = $data_cols['col4'][$key][] = $value[4];
//echo  "NAME:" . "COL3: " . $col3 . "COL4:" . $col4 . "COL5" . $col5 . "<br>";
		  	$sql_sel2 = "SELECT * FROM item_category WHERE category = '$cb_name'";
		  	$sql_res2 = $con->query($sql_sel2);
		  		if($sql_res2->num_rows>0){
		  			while($row = $sql_res2->fetch_assoc()){
		  			$cat_id = $row['id'];
		  			}
		  		}
		  	$itm_mat_id = $cat_id; // this id is crucial
				$sql_ins2 = "INSERT INTO item_material(description,category_id) VALUES ('$col3', '$itm_mat_id')";
		  	$res_ins2 = $con->query($sql_ins2);

		  	$sql_ins3 = "INSERT INTO item_part_body(item_id,category_id,description,qty,uom,remarks) VALUES('$itm_id','$itm_mat_id','$col3', '$col4', '$col5', '$col6')";
		  	$res_ins3 = $con->query($sql_ins3);

		  	$sql_ins4 = "INSERT INTO item_part_header(prepared_by, date_prepared, fpft_number, item_id,remarks, enc_type) VALUES ('$user_id', '$datetime','$control_number','$itm_id', '$gen_data', '$encl_data')";
		  	$res_ins4 = $con->query($sql_ins4);

		  	if(($res_ins2 && $res_ins3 && $res_ins4 ) == TRUE){
		  		$sql_up1 = "UPDATE item SET is_fpft_created = 'yes' WHERE so_number = '$so' AND item_number = '$itm' ";
		  		$res_up1 = $con->query($sql_up1);
		  	}
		  }
}

//this the data that is cut by the categories
foreach($slice_data as $sd_data){
	  $sd_name = $category_slice_names[] = $sd_data['category']; // will result as none
	  $sql_find = "SELECT item_id,item_number, so_number FROM item WHERE so_number = '$so' AND item_number = '$itm' ";
  	$res_find = $con->query($sql_find);
  	if($res_find->num_rows>0){
  		while($row = $res_find->fetch_assoc()){
  			$itm_id = $row['item_id'];
  		}
  	}
		$sd = $sd_data['data'];
			foreach ($sd as $key => $value) {
				 $col3 = $data_cols['col1'][$key][] = $value[1];
				 $col4 = $data_cols['col2'][$key][] = $value[2];
				 $col5 = $data_cols['col3'][$key][] = $value[3];
				 $col6 = $data_cols['col4'][$key][] = $value[4];
			}
				$sql_ins5 = "INSERT INTO item_material(description,category_id) VALUES ('$col3', '0')";
		  	$res_ins5 = $con->query($sql_ins5);

		  	$sql_ins6 = "INSERT INTO item_part_body(item_id,category_id,description,qty,uom,remarks) VALUES('$itm_id','0','$col3', '$col4', '$col5', '$col6')";
		  	$res_ins6 = $con->query($sql_ins6);

		  	$sql_ins7 = "INSERT INTO item_part_header(prepared_by, date_prepared, fpft_number, item_id,remarks, enc_type) VALUES ('$user_id', '$datetime','$control_number', '$itm_id', '$encl_data', '$gen_data')";
		  	$res_ins7 = $con->query($sql_ins7);

		  	if(($res_ins5 && $res_ins6 && $res_ins7 ) == TRUE){
		  		$sql_up2 = "UPDATE item SET is_fpft_created = 'yes' WHERE so_number = '$so' AND item_number = '$itm' ";
		  		$res_up2 = $con->query($sql_up2);
		  	}

}




//this data is before category is set or there was never a category
foreach($outer_data as $od_data){
	  $od_name = $category_outer_names[] = $od_data['category']; // will result as none
	  $sql_find = "SELECT item_id,item_number, so_number FROM item WHERE so_number = '$so' AND item_number = '$itm' ";
  	$res_find = $con->query($sql_find);
  	if($res_find->num_rows>0){
  		while($row = $res_find->fetch_assoc()){
  			$itm_id = $row['item_id'];
  		}
  	}
		$od = $od_data['data'];
			foreach ($od as $key => $value) {
				 $col3 = $data_cols['col1'][$key][] = $value[1];
				 $col4 = $data_cols['col2'][$key][] = $value[2];
				 $col5 = $data_cols['col3'][$key][] = $value[3];
				 $col6 = $data_cols['col4'][$key][] = $value[4];

				$sql_ins8 = "INSERT INTO item_material(description,category_id) VALUES ('$col3', '0')";
		  	$res_ins8 = $con->query($sql_ins8);

		  	$sql_ins9 = "INSERT INTO item_part_body(item_id,category_id,description,qty,uom,remarks) VALUES('$itm_id','0','$col3', '$col4', '$col5', '$col6')";
		  	$res_ins9 = $con->query($sql_ins9);

		  	$sql_ins10 = "INSERT INTO item_part_header(prepared_by, date_prepared, fpft_number, item_id,remarks, enc_type) VALUES ('$user_id', '$datetime','$control_number','$itm_id', '$encl_data', '$gen_data')";
		  	$res_ins10 = $con->query($sql_ins10);

		  	if(($res_ins8 && $res_ins9 && $res_ins10 ) == TRUE){
		  		$sql_up3 = "UPDATE item SET is_fpft_created = 'yes' WHERE so_number = '$so' AND item_number = '$itm' ";
		  		$res_up3 = $con->query($sql_up3);
		  	}
			}
}





}//session