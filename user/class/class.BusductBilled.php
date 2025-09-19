<?php
 
class BusductBilled extends Busduct{
	
	private $bd_id;
	private $busduct_id;
	private $fsar_number;
	private $invoice_number;
	private $date_billed;
	private $date_input;
	private $input_by;
	
	
	public function __construct($con,$busduct_id){
		$sql_bo="
				SELECT 
				  bb.* 
				FROM
				  busduct_billed bb 
				WHERE bb.`busduct_id` = '$busduct_id' 
			   ";
        $result=$con->query($sql_bo);
        if($result->num_rows>0){
            $row=$result->fetch_assoc();
            $this->bb_id=$row['bb_id'];
            $this->busduct_id=$row['busduct_id'];
            $this->fsar_number=$row['fsar_number'];
			$this->invoice_number=$row['invoice_number'];
            $this->date_billed=$row['date_billed'];
            $this->date_input=$row['date_input'];
			$this->input_by=$row['input_by'];
        }
		
	}
	
	
	public function bb_id(){
		return $this->bb_id;
	}
	public function busduct_so(){
		return $this->busduct_so;
	}
	public function busduct_id(){
		return $this->busduct_id;
	}
	public function fsar_number(){
		return $this->fsar_number;
	}
	public function invoice_number(){
		return $this->invoice_number;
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
	
	
	public static function __insertBilled($con,$busduct_id,$fsar_number,$invoice_number,$date_billed,$date_input,$input_by,$busduct_amount,$testing_and_commissioning,$bonds){
	
			$sql_r="INSERT INTO busduct_billed(busduct_id,fsar_number,invoice_number,date_billed,date_input,input_by,busduct_amount,testing_and_commissioning,bonds) 
					VALUES('$busduct_id','$fsar_number','$invoice_number','$date_billed','$date_input','$input_by','$busduct_amount','$testing_and_commissioning','$bonds')";
			if($con->query($sql_r)){
				return 1;
			}
	}
	public static function __insertBusductAmount($con,$busduct_id,$fsar_number,$invoice_number,$date_billed,$date_input,$input_by,$busduct_amount){
	
			$sql_r="INSERT INTO busduct_billed(busduct_id,fsar_number,invoice_number,date_billed,date_input,input_by,busduct_amount) 
					VALUES('$busduct_id','$fsar_number','$invoice_number','$date_billed','$date_input','$input_by','$busduct_amount')";
			if($con->query($sql_r)){
				return 1;
			}
	}
	public static function __insertBonds($con,$busduct_id,$fsar_number,$invoice_number,$date_billed,$date_input,$input_by,$bonds){
	
			$sql_r="INSERT INTO busduct_billed(busduct_id,fsar_number,invoice_number,date_billed,date_input,input_by,bonds) 
					VALUES('$busduct_id','$fsar_number','$invoice_number','$date_billed','$date_input','$input_by','$bonds')";
			if($con->query($sql_r)){
				return 1;
			}
	}
	public static function __insertTac($con,$busduct_id,$fsar_number,$invoice_number,$date_billed,$date_input,$input_by,$testing_and_commissioning){
	
			$sql_r="INSERT INTO busduct_billed(busduct_id,fsar_number,invoice_number,date_billed,date_input,input_by,testing_and_commissioning) 
					VALUES('$busduct_id','$fsar_number','$invoice_number','$date_billed','$date_input','$input_by','$testing_and_commissioning')";
			if($con->query($sql_r)){
				return 1;
			}
	}
	public static function __deleteBilled($con,$id){
		$sql_d="DELETE FROM busduct_billed where bb_id ='$id'";
		if($con->query($sql_d)){
			return 1;
		}
	}
	public static function __deleteWholeBusduct($con,$id){
		$sql_d="DELETE FROM busduct_billed where busduct_id ='$id'";
		if($con->query($sql_d)){
			return 1;
		}
	}
	public static function __updateBilled($con,$fsar_number,$invoice_number,$date_billed,$date_input,$input_by,$busduct_id){
		$query4 = "UPDATE busduct_billed 
					SET 
						fsar_number = '$fsar_number' ,
						invoice_number = '$invoice_number', 
						date_billed = '$date_billed',
						date_input = '$date_input',
						input_by = '$input_by'
						
				WHERE 
						busduct_id = '$busduct_id'
						";
		if($con->query($query4)){
			return 1;
		}				
						
	}
	public static function busductBilled($con,$bid){
		$sql_amount  = "
						SELECT 
						  bb.`busduct_id`,
						  (IFNULL(SUM(bb.`busduct_amount`),0)+
						  IFNULL(SUM(bb.`testing_and_commissioning`),0)+
						  IFNULL(SUM(bb.`bonds`),0))
						  AS total_billed,
						  IFNULL(SUM(bb.`busduct_amount`),0) AS busduct_amount,
						  IFNULL(SUM(bb.`testing_and_commissioning`),0) busduct_tac,
						  IFNULL(SUM(bb.`bonds`),0) AS busduct_bonds
						FROM
						  busduct_billed bb 
						WHERE 
						 bb.`busduct_id` =   '$bid'
						GROUP BY bb.`busduct_id` 
					";
		$query_amt = $con->query($sql_amount);
		//$result = $query_amt->fetch_assoc();
		//if($query_amt->num_rows>0){
			return $query_amt;
		//}else{
			//return 0;
		//}
	
		
	}
	public static function deleteWhole($con,$bid,$invoice_number){
		$sql_billed = "DELETE FROM busduct_billed WHERE busduct_id = '$bid' and invoice_number = '$invoice_number'";
		$con->query($sql_billed);
	}
	
	
	
	
	
	

}




?>