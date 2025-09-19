<?php
 
class BusductTac extends Busduct{
	
	private $b_tacid;
	private $busduct_id;
	private $date_billed;
	private $date_input;
	private $input_by;
	private $fsar_number;
	private $invoice_number;
	
	
	
	public function __construct($con,$busduct_id){
		$sql_bo="
				SELECT 
				  bb.* 
				FROM
				  busduct_tac bb 
				WHERE bb.`busduct_id` = '$busduct_id' 
			   ";
        $result=$con->query($sql_bo);
        if($result->num_rows>0){
            $row=$result->fetch_assoc();
            $this->b_tacid=$row['b_tacid'];
            $this->busduct_id=$row['busduct_id'];
            $this->date_billed=$row['date_billed'];
			$this->date_input=$row['date_input'];
            $this->input_by=$row['input_by'];
			$this->fsar_number=$row['fsar_number'];
			$this->invoice_number=$row['invoice_number'];
        }
		
	}
	
	
	public function b_tacid(){
		return $this->b_tacid;
	}
	public function busduct_id(){
		return $this->busduct_id;
	}
	public function date_billed(){
		return $this->date_billed;
	}
	public function date_input(){
		return $this->date_input;
	}
	public function input_by(){
		return $this->input_by;
	}
	public function fsar_number(){
		return $this->fsar_number;
	}
	public function invoice_number(){
		return $this->invoice_number;
	}
	
	
	public static function __insertTac($con,$busduct_id,$fsar_number,$invoice_number,$date_billed,$date_input,$input_by,$amount_paid){
		
			$sql_r="INSERT INTO busduct_tac(busduct_id,fsar_number,invoice_number,date_billed,date_input,input_by,amount_paid) 
				VALUES('$busduct_id','$fsar_number','$invoice_number','$date_billed','$date_input','$input_by','$amount_paid')";
			if($con->query($sql_r)){
				return 1;
			}
		
		
    }
	public static function __deleteTac($con,$id){
		$sql_d="DELETE FROM busduct_tac where busduct_id ='$id'";
		if($con->query($sql_d)){
			return 1;
		}
	}
	public static function __updateTac($con,$busduct_id,$fsar_number,$invoice_number,$date_billed,$date_input,$input_by){
		$query4 = "UPDATE busduct_tac 
					SET 
						fsar_number = '$fsar_number',
						invoice_number = '$invoice_number',
						date_billed = '$date_billed' ,
						date_input = '$date_input', 
						input_by = '$input_by'
						
						
				WHERE 
						busduct_id = '$busduct_id'
						";
		if($con->query($query4)){
			return 1;
		}				
						
	}
	
	

}




?>