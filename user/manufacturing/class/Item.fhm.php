<?php
require_once 'connector.php';
//call the getItem here
class Item {
    private static $con; //static used :: instead of $this->conn to became self::$con
    public function __construct($con) {
        self::$con = $con; // Initialize the static property
    }
    public function getItems() {
    	$sql = "SELECT * FROM item";
    	$result = self::$con->query($sql);
    	return $result->fetchAll();
    }

    public static function getItem($item_number, $qty) {
    	$sql = "SELECT item_number,qty FROM item WHERE item_number = :item_number AND qty = :qty";
    	$stmt = self::$con->prepare($sql);
    	$stmt->bindParam(':item_number', $item_number);
    	$stmt->bindParam(':qty', $qty);
    	$stmt->execute();
    	return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}