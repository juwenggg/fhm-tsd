<?php
 
class BusductItem extends Busduct{
	
	
	public static function __insertBusductItem($con,$busduct_soid,$busduct_amount,$testing_and_commissioning,$bonds_others){
		$query2="INSERT INTO busduct_item(busduct_soid,busduct_amount,testing_and_commissioning,bonds_others) VALUES('$busduct_soid','$busduct_amount','$testing_and_commissioning','$bonds_others')";
		if($con->query($query2)){
			return 1;
		}
    }
	  public static function __fetchItem($con,$busduct_soid=""){
		   $query="
				select 
					b.`busduct_so`,
					bi.* 
				from
					busduct_so b 
				LEFT join busduct_item bi 
					ON b.`busduct_id` = bi.`busduct_soid` 
				WHERE b.`status` = 'new' 
					and if('$busduct_soid'<>'',busduct_soid='$busduct_soid',''='')
		    ";
				$result=$con->query($query);
				if($result->num_rows>0){
					return $result;
				}
				$result->close();
				$con->close();
				return 0;
		}
	public static function __deleteItem($con,$busduct_itemid){
		$query4="DELETE FROM busduct_item where busduct_itemid = '$busduct_itemid' ";
		if($con->query($query4)){
			return 1;
		}
	}		
	
}




?>