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
        //$result->close();
        //$con->close();
    }
	
	
	public static function __insertBusductSo($con,$busduct_so,$project_id,$cust_id,$busduct_sodate,$date_input,$input_by){
		$query1="INSERT INTO busduct_so(busduct_so,project_id,cust_id,busduct_sodate,date_input,input_by) VALUES('$busduct_so','$project_id','$cust_id','$busduct_sodate','$date_input','$input_by')";
		if($con->query($query1)){
			return 1;
		}
    }
	public static function __deleteBusduct($con,$id){
		$query_del="DELETE FROM busduct_so WHERE busduct_id = '$id' ";
		if($con->query($query_del)){
			return 1;
		}
	
    }
	/*public static function __insertBusductItem($con,$busduct_soid,$busduct_amount,$testing_and_commissioning,$bonds){
		$query2="INSERT INTO busduct_item(busduct_soid,busduct_amount,testing_and_commissioning,bonds_others) VALUES('$busduct_soid','$busduct_amount','$testing_and_commissioning','$bonds')";
		if($con->query($query2)){
			return 1;
		}
    }*/
	
	public static function __updateBusduct($con,$busduct_soid,$busduct_so,$project_id,$cust_id,$busduct_sodate){
		$query3="UPDATE busduct_so SET busduct_so = '$busduct_so' ,project_id = '$project_id', cust_id= '$cust_id', busduct_sodate = '$busduct_sodate' WHERE busduct_id = '$busduct_soid' ";
		if($con->query($query3)){
			return 1;
		}
    }
	public static function __updateBusductStatus($con,$busduct_soid,$status){
		$sql_status="UPDATE busduct_so SET status = '$status'  WHERE busduct_id = '$busduct_soid' ";
		if($con->query($sql_status)){
			return 1;
		}
    }
	
	/*public static function __updateBusductDateordered($con,$busduct_soid,$date){
		$query3="UPDATE busduct_so SET date_ordered = '$date'  WHERE busduct_id = '$busduct_soid' ";
		if($con->query($query3)){
			return 1;
		}
    }*/
	/*public static function __updateBusductDateDelivered($con,$busduct_soid,$date){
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
	*/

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
	public static function countPerStatus($con,$status){
		$sql_c_ordered = "SELECT * FROM busduct_so WHERE status = '$status' ";
		$res = $con->query($sql_c_ordered);
		return $res->num_rows;
	}

	public static function busductAmount($con,$bid){
		$sql_amount  = "
						SELECT 
						  b.`busduct_id`,
						  IFNULL(
							IFNULL(bi.amount, 0) + IFNULL(bi.tac, 0) + IFNULL(bi.bonds, 0),
							0
						  ) AS amount,
						  IFNULL(bi.amount, 0) AS b_amount ,
						   IFNULL(bi.tac, 0) AS tac,
						   IFNULL(bi.bonds, 0) AS bonds
						FROM
						  busduct_so b 
						  LEFT JOIN 
							(SELECT 
							  bi.`busduct_soid`,
							  SUM(bi.`busduct_amount`) AS amount,
							  SUM(bi.testing_and_commissioning) AS tac,
							  SUM(bonds_others) AS bonds 
							FROM
							  busduct_item bi 
							GROUP BY bi.`busduct_soid`) AS bi 
							ON b.`busduct_id` = bi.`busduct_soid` 
						  LEFT JOIN busduct_delivered bd 
							ON b.`busduct_id` = bd.`busduct_so` 
												 
												WHERE b.`busduct_id`= '$bid'
					";
		$query_amt = $con->query($sql_amount);
		//$result = $query_amt->fetch_assoc();
		if($query_amt->num_rows>0){
			return $query_amt;
		}else{
			return 0;
		}
	
		
	}
	public static function updateIfMatch($con,$bid){
		
		$busduct_gt = self::busductAmount($con,$bid);
		$row_bgt = $busduct_gt->fetch_row();
		$busduct_grandtotal = str_replace(',','',number_format($row_bgt[1],2));
		
		$busduct_billed = BusductBilled::busductBilled($con,$bid);
		$row_billed = $busduct_billed->fetch_row();
		$busduct_totalbilled = str_replace(',','',number_format($row_billed[1],2));
		
		if($busduct_grandtotal==$busduct_totalbilled){
			return self::__updateBusductStatus($con,$bid,'billed');
		}
		
		
	}
	
}

