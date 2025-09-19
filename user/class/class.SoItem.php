<?php

class SoItem{
	
	
	
	public static function __getSoItem($con,$itemid){
		try{
			$query_so = "
							SELECT
							item_number,
							so_number
							FROM
							item 
							WHERE
							item_id = '$itemid'
						";
			$r=$con->query($query_so);
			if($r){
				return $r;
			}else{
				throw new Exception("Invalid Data!");
			}
		}catch(Exception $e){
			$e->getMessage();
		}
	}


}




?>