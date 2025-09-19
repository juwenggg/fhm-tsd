<?php
require_once 'connector.php';

class SoNumber {
	private static $con;
	private static $SoNum;
    private static $SoNumItem;
    public static function activateCon($con) {
        self::$con = $con;
    }

    private static function SoNumberAll() {
        $sql = "SELECT * FROM so_number";
        $stmt = self::$con->prepare($sql);
        $stmt->execute();
        self::$SoNum = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function So() {
        self::SoNumberAll();
        $so_number = array();
        foreach (self::$SoNum as $row) {
            $so_number[] = $row['so_number'];
        }
        return $so_number;
    }



    private static function SoNumberItemAll(){
        $sql2 = "SELECT
                i.so_number
                FROM item i
                LEFT JOIN so_number s
                ON i.so_number = s.so_number
                WHERE i.is_bocUpload IN ('no')
                AND s.`status` IN ('pending')
                AND i.`status` IN ('pending')
                GROUP BY i.so_number";
        $stmt2 = self::$con->query($sql2);
        $stmt2->execute();
        self::$SoNumItem = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    }
    //W means With instead of A of and
    public static function SoWItem(){
        self::SoNumberItemAll();
        $SoItem = array();
        foreach(self::$SoNumItem as $row){
            $SoItem[] = $row['so_number'];
        }
        return $SoItem;
    }




}


//use later
/*
    $sql_getSo = "SELECT
                                                i.so_number
                                                FROM item i
                                                LEFT JOIN so_number s
                                                ON i.so_number = s.so_number
                                                WHERE i.is_bocUpload IN ('no')
                                                AND s.`status` IN ('pending')
                                                AND i.`status` IN ('pending')
                                                GROUP BY i.so_number";
*/



/*    public static function SoAll() {
        return self::$SoNum;
   }
*/
