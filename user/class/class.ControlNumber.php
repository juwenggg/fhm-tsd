<?php

class ControlNumber{
	private $control_id;
    private $ctrl_num;
    private $cad;
    private $datecreated;
    private $status;
    private $remarks;
	private $cad_incharge;
	private $total_item;
	private $item_numbers;
	private $so_number;
	private $cust_name;
	private $prject_name;
	private $so_date;
	private $panel_desc;
	private $section;
	private $totalitem;
	public function __construct($con,$control_id){
		$query="
				SELECT 
				  c.*,
				  u.`username`,
				  COUNT(ci.`item_id`) AS total_item,
				  GROUP_CONCAT(i.`item_number`) AS item_numbers,
				  COUNT(i.`item_number`) AS totalitem,
				  s.`so_number`,
				  s.`cust_name`,
				  s.`prject_name`,
				  s.`so_date`,
				  i.`panel_desc`,
				  i.`section`	
				FROM
				  cad_control_number c 
				  LEFT JOIN USER u 
					ON c.`cad_incharge` = u.`user_id` 
				  LEFT JOIN cad_controlitem ci 
					ON c.`control_number` = ci.`control_number` 
				  LEFT JOIN item i 
					ON ci.`item_id` = i.`item_id` 
				  LEFT JOIN so_number s 
					ON i.`so_number` = s.`so_number` 
				WHERE control_id = $control_id 
				GROUP BY ci.`control_number` 	
			";
				
        $result=$con->query($query);
        if($result->num_rows>0){
            $row=$result->fetch_assoc();
            $this->control_id=$row['control_id'];
            $this->ctrl_num=$row['control_number'];
            $this->cad=$row['cad_incharge'];
            $this->datecreated=$row['date_created'];
            $this->status=$row['status'];
            $this->remarks=$row['remarks'];
			$this->cad_incharge=$row['username'];
			$this->total_item=$row['total_item'];
			$this->item_numbers=$row['item_numbers'];
			$this->so_number=$row['so_number'];
			$this->cust_name=$row['cust_name'];
			$this->prject_name=$row['prject_name'];
			$this->so_date=$row['so_date'];
			$this->panel_desc=$row['so_date'];
			$this->section=$row['section'];
			$this->totalitem = $row['totalitem'];
		}
	}
	
	
	
	public function control_id(){
		return  $this->control_id;
	}
	public function ctrl_num(){
		return  $this->ctrl_num;
	}
	public function cad(){
		return  $this->cad;
	}
	public function datecreated(){
		return  $this->datecreated;
	}
	public function status(){
		return  $this->status;
	}
	public function getremarks(){
		if($this->remarks==''){
			return " ";
		}
		return  $this->remarks;
	}
	public function cad_incharge(){
		return  $this->cad_incharge;
	}
	public function total_item(){
		return  $this->total_item;
	}
	public function item_numbers(){
		return  $this->item_numbers;
	}
	public function so_number(){
		return  $this->so_number;
	}
	public function cust_name(){
		return  $this->cust_name;
	}
	public function prject_name(){
		return  $this->prject_name;
	}
	public function so_date(){
		return  $this->so_date;
	}
	public function panel_desc(){
		return  $this->panel_desc;
	}
	public function section(){
		return  $this->section;
	}
    public function totalitem(){
		return $this->totalitem ;
	}
	
	public static function __addControl($con,$ctrl_num,$cad,$datecreated,$remarks=null){
		if(self::__checkIfExistCtrl($con,$ctrl_num)<=0){
				try{
					$sql_add = "
						INSERT INTO cad_control_number(control_number,cad_incharge,date_created,remarks)
						VALUES('$ctrl_num','$cad','$datecreated','$remarks')
					";
					
					if($con->query($sql_add)){
						return 1;
					}else{
						throw new Exception("Invalid Query!");
					}
				}catch(Exception $e){
					return 3;
					
				}
			
		}else{
			return 2;
		}
	}
	
	
	public static function __checkIfExistCtrl($con,$control_number){
		$sql_exist = "
					SELECT
					IFNULL(COUNT(*),0) FROM cad_control_number
					where control_number = '$control_number'
				";
		$query_exist = $con->query($sql_exist);
		$data = $query_exist->fetch_row();
		return $data[0];
	}
	
	public static function  __updateControlNumber($con,$ctrl_num,$oldctrl,$remarks){
		$status = 0;
		try{
			$sql_updateparts = "UPDATE cad_control_number set control_number ='$ctrl_num' ,remarks = '$remarks'  WHERE control_number = '$oldctrl' ";
			$query_up = $con->query($sql_updateparts);
			if($query_up){
				$status = 1;
			}else{
				throw new Exception("sql problem");
			}
		}catch(Exception $e){
			$status = $e->getMessage();
		}
		
		return $status;
	}
	
	public static function  __updateControlNumberInItem($con,$ctrl_num,$oldctrl){
		$status = 0;
		try{
			$sql_updateparts = "UPDATE cad_controlitem set control_number ='$ctrl_num'  WHERE control_number = '$oldctrl' ";
			$query_up = $con->query($sql_updateparts);
			if($query_up){
				$status = 1;
			}else{
				throw new Exception("sql problem");
			}
		}catch(Exception $e){
			$status = $e->getMessage();
		}
		
		return $status;
	}
	public static function  __updateControlNumberInParts($con,$ctrl_num,$oldctrl){
		$status = 0;
		try{
			$sql_updateparts = "UPDATE cad_partsordered set control_number ='$ctrl_num'  WHERE control_number = '$oldctrl' ";
			$query_up = $con->query($sql_updateparts);
			if($query_up){
				$status = 1;
			}else{
				throw new Exception("sql problem");
			}
		}catch(Exception $e){
			$status = $e->getMessage();
		}
		
		return $status;
	}
	
	public static function __updateItemQty($con,$qty,$ctrl,$partid){
		$status = 0;
		try{
			$sql_updateqty = "UPDATE cad_partsordered SET qty ='$qty' WHERE control_number = '$ctrl' AND part_id = '$partid' ";
			$query_qty = $con->query($sql_updateqty);
			if($query_qty){
				$status = 1;
			}else{
				throw new Exception("sql problem");
			}
		}catch(Exception $e){
			$status = $e->getMessage();
		}
		
		return $status;
	}
	
	public static function __deleteControl($con,$control_id,$control_number,$item=null,$part_id=null){
		$sql_delete = "DELETE FROM cad_control_number WHERE control_id = '$control_id'";
		$query = $con->query($sql_delete);
		if($query){
			self::deleteItemInCtrl($con,$control_number,$item);
			self::deletePartsInCtrl($con,$control_number,$part_id);
		}
		echo 1;
	}
	public static function deleteItemInCtrl($con,$ctrlnum,$item = null){
		$sql_delitem = "DELETE FROM cad_controlitem WHERE control_number = '$ctrlnum' AND IF('$item'<>'',item_id ='$item',''='' )";
		if($con->query($sql_delitem)){
			return 1;
		}
	}
	public static function deletePartsInCtrl($con,$ctrlnum,$part_id = null){
		$sql_delp = "DELETE FROM cad_partsordered WHERE control_number = '$ctrlnum' AND IF('$part_id'<>'',cad_partorderedid ='$part_id',''='' )";
		if($con->query($sql_delp)){
			
			return 1;
		}
	}
	
	public static function __getallControlNumber($con,$cad=null,$ctrlid=null,$status=null){
		try{
			$query_parts = "
							SELECT
							  c.`control_id`,	
							  c.`control_number`,
							  cc.so_number,
							  cc.prject_name,
							  cc.cust_name,
							  cc.item_numbers,
							  cc.item_id,
							  c.`date_created`,
							  c.`remarks`,
							  c.`status`,
							  u.`username`
							   
							FROM
							  cad_control_number c 
							  LEFT JOIN 
								(SELECT 
								  s.`so_number`,
								  s.`prject_name`,
								  s.`cust_name`,
								  cc.`control_number`,
								  GROUP_CONCAT(i.`item_number`) AS item_numbers ,
								  GROUP_CONCAT(i.`item_ID`) AS item_id 
								FROM
								  cad_controlitem cc 
								  LEFT JOIN item i 
									ON cc.`item_id` = i.`item_id` 
								  LEFT JOIN so_number s 
									ON i.`so_number` = s.`so_number` 
								WHERE i.`status` = 'pending' 
								  AND s.`status` = 'pending' 
								GROUP BY cc.`control_number`) cc 
								ON c.`control_number` = cc.`control_number` 
							   LEFT JOIN USER u 
								ON c.`cad_incharge` = u.`user_id` 
							WHERE 
							IF('$cad'<>'', c.`cad_incharge` = '$cad', ''='') and
							IF('$ctrlid'<>'', c.`control_id` = '$cad', ''='') and
							IF('$status'<>'', c.`status` = '$status', ''='')
							
						";
			$r=$con->query($query_parts);
			if($r){
				return $r;
			}
			throw new Exception("Invalid!");
		}catch(Exception $e){
		}
	}
	public static function __addPartsToControl($con,$control_number,$part_id,$qty){
		
		$sql_addp = "INSERT INTO cad_partsordered(control_number,part_id,qty) VALUES('$control_number','$part_id','$qty')";
		if($con->query($sql_addp)){
			return 1;
		}
		
	}
	public static function __addItemToControl($con,$control_number,$item_id){
		
		$sql_addi = "INSERT INTO cad_controlitem(item_id,control_number) VALUES('$item_id','$control_number')";
		if($con->query($sql_addi)){
			return 1;
		}
		
	}
	
	public static function __cadOrdered($con,$ctrlnum,$standard = null){
		try{
			$sql_ordered = "SELECT 
								c.*,
								m.*
							FROM
								  cad_partsordered c 
							LEFT JOIN
								metal_parts m
							 ON 
							 c.`part_id` = m.`metal_id`  
							  
							WHERE c.`control_number` = '$ctrlnum' 
							AND IF('$standard'<>'', m.`is_standard` = '$standard',''='')";
			$query = $con->query($sql_ordered);
			if($query){
				return $query;
			}else{
				throw new Exception("Invalid query!");			
			}
		}catch(Exception $e){
			return $e->getMessage();
		}			
	}
	
	
	public static function __cadItemWithOrdered($con,$ctrl,$so_number,$cad){
		try{
			$sql_items = "SELECT 
								c.*,
								m.*
							FROM
								  cad_partsordered c 
							LEFT JOIN
								metal_parts m
							 ON 
							 c.`part_id` = m.`metal_id`  
							  
							WHERE c.`control_number` = '$ctrlnum' 
							AND IF('$standard'<>'', m.`is_standard` = '$standard',''='')";
			$query = $con->query($sql_items);
			if($query){
				return $query;
			}else{
				throw new Exception("Invalid query!");			
			}
		}catch(Exception $e){
			return $e->getMessage();
		}
		
	}
	
	
	public static function __cadItemSelected($con,$cad,$control_number,$so){
		try{
			$sql = "
					SELECT 
					  i.`item_id`,
					  i.`item_number`,
					  i.`qty`,
					  i.`section`,
					  i.`lcf`,
					  i.`ium`,
					  i.`panel_desc`,
					  i.`prod_line`,
					  i.`edw`,
					  i.`delivery_date`,
					  c.control_number,
					  c.control_id	
					FROM
					  approved_item a 
					  LEFT JOIN item i 
						ON a.`so_number` = i.`so_number` 
						AND a.`item_number` = i.`item_number` 
					  LEFT JOIN 
						(SELECT 
						  c.`item_id`,
						  c.`control_number`,
						  cc.`control_id`						  
						FROM
						  cad_controlitem c 
						LEFT JOIN 
						  cad_control_number cc
						ON 
						  c.`control_number` = cc.`control_number`   
						WHERE c.`control_number` = '$control_number') c 
						ON i.`item_id` = c.item_id 
					WHERE a.`cadInCharge` = '$cad' 
					  AND a.`so_number` = '$so' 
					";
					
			$query = $con->query($sql);
			if($query){
				return $query;
			}
			throw new Exception("Invalid data!");
		}catch(Exception $e){
			return $e->getMessage();
		}			
	}
	
	public static function __countCtrlItem($con,$itemid){
		try{
			$sql = "SELECT count(*) FROM cad_controlitem WHERE item_id = '$itemid' ";
			$query = $con->query($sql);
			if($query){
				$data = $query->fetch_row();
				return $data[0];
			}else{
				throw new Exception("Invalid data!");
			}
		}catch(Exception $e){
			return $e->getMessage();
		}	
	}
	
	public static function __changeStatus($con,$ctrlid,$date,$status,$user,$remarks=null){
		
		try{
			$sql = "UPDATE cad_control_number SET status = '$status',status_date = '$date',status_by = '$user' WHERE control_id = '$ctrlid' ";
			if($con->query($sql)){
				if($status = "disapproved"){
					$sql_disapprove = "INSERT into cad_disapprovedctrl(control_id,remarks,date,disapprovedby) VALUES ('$ctrlid','$remarks','$date','$user')";
					$con->query($sql_disapprove);
				}
				return 1;
			}else{
				throw new Exception("Invalid!");
			}
		}catch(Exception $e){
			return $e->getMessage();
		}
	}

}




?>