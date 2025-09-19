<?php
require '../connection/connection.php';


session_start();
if($_SESSION['department']=="tsd"){
    $userId = $_SESSION['id'];
    
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $so_number = $_GET['so_number'] ?? '';

        $query = "SELECT DISTINCT item_number FROM item_bom_header WHERE so_number = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$so_number]);

        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['items' => $items]);
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>
