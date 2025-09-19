<?php

class CadItem{
	
	
	
	public static function __cadAssignedSo($con,$user,$is_uploaded = null){
		try{
			$query_parts = "
							SELECT 
							  a.so_number 
							FROM
							  approved_item a 
							  LEFT JOIN so_number s 
								ON a.so_number = s.so_number 
							  LEFT JOIN item i 
								ON a.`item_number` = i.`item_number` 
								AND a.`so_number` = i.`so_number` 
							WHERE a.process = 'cad' 
							  AND s.status = 'pending' 
							  AND a.cadInCharge = '$user' 
							  AND i.`status` = 'pending' 
							  AND 
							  (IF('$is_uploaded'<>'',a.isUploaded='$is_uploaded',''=''))
							
						";
			$r=$con->query($query_parts);
			if($r){
				return $r;
			}else{
				throw new Exception("Invalid Data!");
			}
		}catch(Exception $e){
			$e->getMessage();
		}
	}
	public static function __cadAssingedItem($con,$user,$so){
		
		try{
			$sql = "
					SELECT 
						i.* 
					FROM
						approved_item a 
					LEFT JOIN item i 
						ON a.`item_number` = i.`item_number` 
							AND a.`so_number` = i.`so_number` 
					WHERE a.so_number = '$so' 
						AND a.process = 'cad' 
						AND a.cadInCharge = '$user' 
						AND i.`status` = 'pending' 
					ORDER BY a.item_number * 1 ASC 
				";
			$query = $con->query($sql);
			if($query){
				return $query;
			}
			throw new Exception("Invalid Query!");
		}catch(Exception $e){
			$e->getMessage();
		}
			
			
	}
	
	
	


}




?>