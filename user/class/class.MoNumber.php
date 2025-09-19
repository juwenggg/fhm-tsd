<?php

class MoNumber{
	
	
	public function __construct(){
	}
	
	public static function __checkMoPo($con,$mo_number,$ponumber){
		try{
			$query_so = "
							SELECT 
							  m.* 
							FROM
							  mo_po m 
							WHERE m.`mo_number` = '$mo_number' 
							  AND m.`po_number` = '$ponumber' 
						";
			$r=$con->query($query_so);
			if($r){
				$data = $r->fetch_row();
				if($data[0]==''){
					return 1;
				}
			}else{
				throw new Exception("Invalid Data!");
			}
		}catch(Exception $e){
			$e->getMessage();
		}
	}

	public static function __po($con,$ponum=null){
		try{
			$sql = "SELECT * FROM po_number WHERE IF('$ponum'<>'',po_number = '$ponum',''='')";
			$query = $con->query($sql);
			if($query){
				return $query;
			
			}else{
				throw new Exception("Problem with query!");
			}				
		}catch(Exception $e){
			$e->getMessage();
		}
	}
	public static function __mo($con,$monum=null,$sonumber=null,$itemnumber=null){
		
		try{
			$sql = "SELECT * FROM mo_number WHERE IF('$monum'<>'',mo_number = '$monum',''='') 
					AND IF('$sonumber'<>'',so_number = '$sonumber',''='')
					AND IF('$itemnumber'<>'',item_number = '$itemnumber',''='')	";
			$query = $con->query($sql);
			if($query){
				return $query;
			}else{
				throw new Exception("Problem with query!");
			}				
		}catch(Exception $e){
			$e->getMessage();
		}
	}

	public static function __addMoToPo($con,$mo,$po){
		try{
			$sql = "INSERT INTO mo_po(mo_number,po_number) VALUES('$mo','$po')";
			if($con->query($sql)){
				return 1;
			}
		}catch(Exception $e){
			$e->getMessage();
		}
		
	}
	public static function __addPo($con,$po_number,$po_dueDate,$addedBy,$date,$monumber){
		
		try{
			$checkpo = self::__po($con,$po_number);
			$datapo = $checkpo->fetch_row();
			if($datapo[0]==''){
				
				$sql1 = "INSERT INTO po_number(po_number,po_dueDate,addedBy,transaction_date) VALUES('$po_number','$po_dueDate','$addedBy','$date')";
				$con->query($sql1);
			}
			
			$datamo = MoNumber::__checkMoPo($con,$monumber,$po_number);
			if($datamo[1]!=$monumber&&$datamo[2]!=$po_number){
				$checkpo1= self::__po($con,$po_number);
				$datapo1 = $checkpo1->fetch_row();
				if($datapo1[0]!=''){
					self::__addMoToPo($con,$monumber,$po_number);
				}
			}
			
		}catch(Exception $e){
			$e->getMessage();
		}
		
	}
	public static function addMo($con,$monumber,$so_number,$item_number,$date,$user){
		try{
			$sql_insert = "INSERT INTO mo_number(mo_number,so_number,item_number,date_created,create_by) 
							VALUES('$monumber','$so_number','$item_number','$date','$user')";
			if($con->query($sql_insert)){
				return 1;
			}
		}catch(Exception $e){
			$e->getMessage();
		}
		
	}
	public static function __updatePo($con,$ponumber,$status){
		try{
			$sql_update = "UPDATE po_number SET status = '$status' WHERE po_number = '$ponumber' ";
			if($con->query($sql_update)){
				return 1;
			}
		}catch(Exception $e){
			$e->getMessage();
		}
	}
}




?>