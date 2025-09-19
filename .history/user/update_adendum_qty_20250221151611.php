<?php
require '../connection/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $boc_item_no = $_POST['boc_item_no'];
    $so_number = $_POST['so_number'];
    $boc_item_qty = $_POST['boc_item_qty'];

    // Ensure database connection
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "UPDATE item_boc_body SET boc_item_qty = :boc_item_qty WHERE boc_item_no = :boc_item_no AND so_number = :so_number";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':boc_item_qty', $boc_item_qty);
        $stmt->bindParam(':boc_item_no', $boc_item_no);
        $stmt->bindParam(':so_number', $so_number);

        if ($stmt->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
}
?>
