<?php
 
class BusductDelivered extends Busduct{
	
	private $bd_id;
	private $busduct_so;
	private $dr_number;
	private $date_delivered;
	private $input_by;
	private $date_input;
	
	
	public function __construct($con,$busduct_id){
		$sql_bo="
				SELECT 
				  bo.* 
				FROM
				  busduct_delivered bo 
				WHERE bo.`busduct_so` = '$busduct_id' 
			   ";
        $result=$con->query($sql_bo);
        if($result->num_rows>0){
            $row=$result->fetch_assoc();
            $this->bd_id=$row['bd_id'];
            $this->busduct_so=$row['busduct_so'];
            $this->dr_number=$row['dr_number'];
			$this->input_by=$row['input_by'];
            $this->date_delivered=$row['date_delivered'];
            $this->date_input=$row['date_input'];
        }
		
	}
	
	
	public function bd_id(){
		return $this->bd_id;
	}
	public function busduct_so(){
		return $this->busduct_so;
	}
	public function dr_number(){
		return $this->dr_number;
	}
	public function date_delivered(){
		return $this->date_delivered;
	}
	public function input_by(){
		return $this->input_by;
	}
	public function date_input(){
		return $this->date_input;
	}
	
	
	public static function __insertDelivered($con,$busduct_so,$dr_number,$date_delivered,$input_by,$date_input){
		
		
		$sql_r="INSERT INTO busduct_delivered(busduct_so,dr_number,date_delivered,input_by,date_input) 
				VALUES('$busduct_so','$dr_number','$date_delivered','$input_by','$date_input')";
		if($con->query($sql_r)){
			return 1;
		}
    }
	public static function __deleteReceived($con,$id){
		$sql_d="DELETE FROM busduct_delivered where busduct_so ='$id'";
		if($con->query($sql_d)){
			return 1;
		}
	}
	public static function __updateDelivered($con,$busduct_so,$dr_number,$date_delivered,$input_by,$date_input){
		$query4 = "UPDATE busduct_delivered 
					SET 
						dr_number = '$dr_number' ,
						date_delivered = '$date_delivered', 
						input_by = '$input_by',
						date_input = '$date_input'
				WHERE 
						busduct_so = '$busduct_so'
						";
		if($con->query($query4)){
			return 1;
		}				
						
	}
	
	

}




?>