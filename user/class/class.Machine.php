<?php

class Machine{

	

	public static function __countMachineLoad($con,$machinename=""){
		$con->next_result();
		try{
			$sql = 'CALL sp_machine("'.$machinename.'")';
			$query = $con->query($sql);
			if($query){
				return $query->num_rows;
			}
			throw new Exception("Invalid");
		}catch(Exception $e){
			$e->getMessage();
		}
	}
	
	public static function __machineLoads($con,$machinename=""){
		$con->next_result();
		try{
			$sql = 'CALL sp_machine("'.$machinename.'")';
			//$query = $con->query($sql);
			//if($query){
				return $query = $con->query($sql);
			//}
			throw new Exception("Invalid");
		}catch(Exception $e){
			$e->getMessage();
		}
	}
	
	
	public static function __countSheet($con,$machinename = ''){
		$con->next_result();
		try{
			$total = 0;
			$sql = 'CALL sp_machine("'.$machinename.'")';
			$query = $con->query($sql);
			if($query){
				while($row = $query->fetch_assoc()){
					$total+=$row['totalsheet'];
				}
				return $total;
			}
			throw new Exception("Invalid");
		}catch(Exception $e){
			$e->getMessage();
		}
	}		
}


