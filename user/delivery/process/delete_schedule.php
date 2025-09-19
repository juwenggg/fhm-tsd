<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		include("../../../connection/connection.php");
            if(isset($_POST['item_no'])){

                $item_no = cleanVariable($con,$_POST['item_no']);
             
                
                $sql = "DELETE FROM delivery_schedule WHERE id = '$item_no'";
                $query = mysqli_query($con,$sql);

            
                

            }
			
			//echo $itemid." ".$item_num." ".$so_number.'</br>';
		
			
		
		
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
	
	