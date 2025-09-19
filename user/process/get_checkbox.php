<?php
  session_start();
  include("../../connection/connection.php");
  	
	if(isset($_POST['upload'])){
		try{
		$i=0;
			while(isset($_POST['selectitem'][$i])){
				$id = $_POST['selectitem'][$i];	
				
			}
		}catch(Exception $e ){
			
		}
		echo $id;
	}

?>