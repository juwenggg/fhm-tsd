<?php
 
class BusductOrdered extends Busduct{
	
	private $busduct_ordered_id;
	private $po_number;
	private $date_ordered;
	private $ordered_by;
	private $estimated_deliverydate;
	private $date_input;
	private $date_received;
	private $received_by;

	
	public function __construct($con,$busduct_id){
		$sql_bo="
				SELECT 
				  bo.* 
				FROM
				  busduct_ordered bo 
				WHERE bo.`busduct_id` = '$busduct_id' 
			   ";
        $result=$con->query($sql_bo);
        if($result->num_rows>0){
            $row=$result->fetch_assoc();
            $this->busduct_ordered_id=$row['busduct_ordered_id'];
            $this->po_number=$row['po_number'];
            $this->date_ordered=$row['date_ordered'];
            $this->ordered_by=$row['ordered_by'];
            $this->estimated_deliverydate=$row['estimated_deliverydate'];
            $this->date_input=$row['date_input'];
            $this->date_received=$row['date_received'];
            $this->received_by=$row['received_by'];
        }
		
	}
	
	
	public function busduct_ordered_id(){
		return $this->busduct_ordered_id;
	}
	public function po_number(){
		return $this->po_number;
	}
	public function date_ordered(){
		return $this->date_ordered;
	}
	public function ordered_by(){
		return $this->ordered_by;
	}
	public function estimated_deliverydate(){
		return $this->estimated_deliverydate;
	}
	public function date_input(){
		return $this->date_input;
	}
	public function date_received(){
		return $this->date_received;
	}
	public function received_by(){
		return $this->received_by;
	}
	
	
	public static function __insertOrderDetails($con,$busduct_id,$po_number,$date_ordered,$ordered_by,$estimated_deliverydate,$date_input){
		
		
		$sql_ordered="INSERT INTO busduct_ordered(busduct_id,po_number,date_ordered,ordered_by,estimated_deliverydate,date_input) 
				VALUES('$busduct_id','$po_number','$date_ordered','$ordered_by','$estimated_deliverydate','$date_input')";
		if($con->query($sql_ordered)){
			return 1;
		}
    }
	public static function __deleteOrder($con,$id){
		$sql_d="DELETE FROM busduct_ordered where busduct_id ='$id'";
		if($con->query($sql_d)){
			return 1;
		}
	}
	public static function __updateOrder($con,$id,$po,$date_ordered,$estimated_deliverydate){
		$query4 = "UPDATE busduct_ordered 
					SET 
						po_number = '$po' ,
						date_ordered = '$date_ordered', 
						estimated_deliverydate = '$estimated_deliverydate'
				WHERE 
						busduct_id = '$id'
						";
		if($con->query($query4)){
			return 1;
		}				
						
	}
	public static function __updateReceived($con,$id,$date_received,$received_by){
		
		$sql_received = "UPDATE busduct_ordered 
						SET 
							date_received = if('$date_received' IS NULL,NULL,'$date_received') ,
							received_by = if('$received_by' IS NULL ,NULL,'$received_by')
						WHERE 
							busduct_id = '$id'
						";
		if($con->query($sql_received)){
			return 1;
		}				
						
	}
	

}




?>