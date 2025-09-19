<?php

class MetalParts{
	private $metal_id;
    private $part_name;
    private $part_dwg;
    private $part_dxf;
    private $date_uploaded;
    private $cad_incharge;
    private $w;
    private $cmp;
	private $is_standard;
	
	
	
	
	public function __construct($con,$metal_id){
		$query="
				SELECT
				* FROM metal_parts
				where metal_id = $metal_id";
				
        $result=$con->query($query);
        if($result->num_rows>0){
            $row=$result->fetch_assoc();
            $this->metal_id=$row['metal_id'];
            $this->part_name=$row['part_name'];
            $this->part_dwg=$row['part_dwg'];
            $this->part_dxf=$row['part_dxf'];
            $this->date_uploaded=$row['date_uploaded'];
            $this->w=$row['w'];
            $this->cmp=$row['cmp'];
            $this->is_standard=$row['is_standard'];
        }
	}
	
	
	
	public function metal_id(){
		return  $this->metal_id;
	}
	public function part_name(){
		return  $this->part_name;
	}
	public function part_dwg(){
		return  $this->part_dwg;
	}
	public function part_dxf(){
		return  $this->part_dxf;
	}
	public function date_uploaded(){
		return  $this->date_uploaded;
	}
	public function w(){
		return  $this->w;
	}
	public function cmp(){
		return  $this->w;
	}
	public function is_standard(){
		return  $this->w;
	}
	
	public static function __addParts($con,$part_name,$part_dwg,$p_dwg,$part_dxf,$p_dxf,$date_uploaded,$cad_incharge,$w,$cmp,$is_standard,$dxf_targetfile,$dwg_targetfile){
		if(self::__checkIfExist($con,$part_name)==0){
			if(move_uploaded_file($part_dwg, $dwg_targetfile)&&move_uploaded_file($part_dxf, $dxf_targetfile)){
				$sql_add = "
					INSERT INTO metal_parts(part_name,part_dwg,part_dxf,date_uploaded,cad_incharge,w,cmp,is_standard)
					VALUES('$part_name','$p_dwg','$p_dxf','$date_uploaded','$cad_incharge','$w','$cmp','$is_standard')
				";
				if($con->query($sql_add)){
					return 1;
				}else{
					return 6;
				}
			}else{
				return 7;
			}
		}else{
			return 5;
		}
	}
	
	
	public static function __checkIfExist($con,$part_name){
		$sql_exist = "
					SELECT
					m.*
					FROM 
						metal_parts m
					where m.`part_name` = '$part_name'
				";
		$query_exist = $con->query($sql_exist);
		return $query_exist->num_rows;
	}
	
	public static function  __updatePartname($con,$part_name,$metal_id,$w,$cmp,$is_standard){
		$status = 0;
		try{
			$sql_updateparts = "UPDATE metal_parts set part_name ='$part_name' ,w ='$w' ,cmp ='$cmp' ,is_standard ='$is_standard'  WHERE metal_id = '$metal_id' ";
			$query_up = $con->query($sql_updateparts);
			if($query_up){
				$status = 1;
			}else{
				throw new Exception("sql problem");
			}
		}catch(Exception $e){
			$e->getMessage();
		}
		
		return $status;
	}
	
	public static function __changeDwg($con,$mid,$part_name,$part_dwg,$dwg_targetfile,$oldfile){
		if(self::removeImg(($oldfile)==1)){
			try{
				if(move_uploaded_file($part_dwg, $dwg_targetfile)){
					$sql_updateparts = "UPDATE metal_parts set part_dwg = '$part_name' WHERE metal_id = '$mid' ";
					$query_update  = $con->query($sql_updateparts);
					if($query_update){
						return 1;
					}
				}else{
					throw new Exception("Cant upload");
				}
			}catch(Exception $e){
				//problem with uploading
				return 3;
			}
		}else{
			//File not found
			return 2;
		}
		
	}
	public static function __changeDxf($con,$mid,$part_name,$part_dxf,$dxf_targetfile,$dxfoldfile){
		if(self::removeImg(($dxfoldfile))==1){
			if(move_uploaded_file($part_dxf, $dxf_targetfile)){
				$sql_updateparts = "UPDATE metal_parts set part_dxf = '$part_name' WHERE metal_id = '$mid' ";
				$query_update  = $con->query($sql_updateparts);
				if($query_update){
					return 1;
				}
				
			}else{
				return 3;
			}
		}else{
			return 2;
		}
		
	}
	
	public static function removeImg($file){
	   $status_r = 0;
       try{
		   if(file_exists($file)){
			   unlink($file);
			   return $status_r = 1;
		   }else{
			   throw new Exception("File not found!");
		   }
	   }catch(Exception $e){
		  return  $e->getMessage();
	   }
    }
	
	
	public static function __deletePart($con,$id,$file){
		if(self::removeImg($file)==1){
			try{
				$sql_delete = "DELETE FROM metal_parts WHERE metal_id = $id";
				$query = $con->query($sql_delete);
				if($query){
					return 1;
				}else{
					throw new Exception("Problem with query!");
				}
			}catch(Exception $e){
				return 3;
			}
		}else{
			return 2;
		}
	}
	
	public static function __getallParts($con,$ctrl = null){
		try{
			$query_parts = "
							SELECT 
							  m.*,
							  u.`username` 
							FROM
							  metal_parts m 
							  LEFT JOIN USER u 
								ON m.`cad_incharge` = u.`user_id` 
							WHERE IF('$ctrl' <> '',
							  m.`metal_id` NOT IN 
							  (SELECT 
								c.`part_id` 
							  FROM
								cad_partsordered c 
							  WHERE c.`control_number` = '$ctrl'),
							  '' = '' 
							
							
							)
						";
			$r=$con->query($query_parts);
			if($r){
				return $r;
			}
			throw new Exception("Invalid!");
		}catch(Exception $e){
		}
	}
	


}




?>