<?php

class Busduct{
	private $busductid;
    private $busduct_so;
    private $project;
    private $cust;
    private $busduct_sodate;
    private $status;
    private $date_input;
    private $input_by;
   

    public function __construct($busduct_so,$con){
        $query="
				SELECT 
				  b.* ,
				  c.`cust_name`,
				  p.`project_name`
				FROM
				  busduct_so b
				  left join customer c
				  on b.`cust_id` = c.`cust_id`
				  LEFT JOIN project p 
				  on b.`project_id` = p.`project_id`
				WHERE 
					b.busduct_so = '$busduct_so'";
        $result=$con->query($query);
        if($result->num_rows>0){
            $row=$result->fetch_assoc();
            $this->busductid=$row['busduct_id'];
            $this->busduct_so=$row['busduct_so'];
            $this->project=$row['project_name'];
            $this->cust=$row['cust_name'];
            $this->busduct_sodate=$row['busduct_sodate'];
            $this->status=$row['status'];
            $this->date_input=$row['date_input'];
            $this->input_by=$row['input_by'];
        }
        $result->close();
        //$con->close();
    }
	
	public static function __insertBusductSo($con,$busduct_so,$project_id,$cust_id,$busduct_sodate,$date_input,$input_by){
		$query1="INSERT INTO busduct_so(busduct_so,project_id,cust_id,busduct_sodate,date_input,input_by) VALUES('$busduct_so','$project_id','$cust_id','$busduct_sodate','$date_input','$input_by')";
		if($con->query($query1)){
			return 1;
		}
    }
	
	public static function __insertBusductItem($con,$busduct_soid,$busduct_amount,$testing_and_commissioning,$bonds){
		$query2="INSERT INTO busduct_item(busduct_soid,busduct_amount,testing_and_commissioning,bonds_others) VALUES('$busduct_soid','$busduct_amount','$testing_and_commissioning','$bonds')";
		if($con->query($query2)){
			return 1;
		}
    }
	public static function __updateBusduct($con,$busduct_soid,$busduct_so,$project_id,$cust_id,$busduct_sodate){
		$query3="UPDATE busduct_so SET busduct_so = '$busduct_so' ,project_id = '$project_id', cust_id= '$cust_id', busduct_sodate = '$busduct_sodate' WHERE busduct_id = '$busduct_soid' ";
		if($con->query($query3)){
			return 1;
		}
    }
	public static function __updateBusductStatus($con,$busduct_soid,$status){
		$query3="UPDATE busduct_so SET status = '$status'  WHERE busduct_id = '$busduct_soid' ";
		if($con->query($query3)){
			return 1;
		}
    }
	public static function __updateBusductDateordered($con,$busduct_soid,$date){
		$query3="UPDATE busduct_so SET date_ordered = '$date'  WHERE busduct_id = '$busduct_soid' ";
		if($con->query($query3)){
			return 1;
		}
    }
	public static function __updateBusductDateDelivered($con,$busduct_soid,$date){
		$query3="UPDATE busduct_so SET date_delivered = '$date'  WHERE busduct_id = '$busduct_soid' ";
		if($con->query($query3)){
			return 1;
		}
    }
	public static function __updateBusductDateBilled($con,$busduct_soid,$date){
		$query4="UPDATE busduct_so SET date_billed = '$date'  WHERE busduct_id = '$busduct_soid' ";
		if($con->query($query4)){
			return 1;
		}
    }
	public static function __deleteBusductItem($con,$busduct_itemid){
		$query4="DELETE FROM busduct_item where busduct_itemid = '$busduct_itemid' ";
		if($con->query($query4)){
			return 1;
		}
    }

	public function busductid(){
		return $this->busductid;
	}
	public function busduct_so(){
		return $this->busduct_so;
	}
	public function project(){
		return $this->project;
	}
	
	public function cust(){
		return $this->cust;
	}
	public function busduct_sodate(){
		return $this->busduct_sodate;
	}
	public function status(){
		return $this->status;
	}
	public function date_input(){
		return $this->date_input;
	}
	public function input_by(){
		return $this->input_by;
	}
	
	
}

