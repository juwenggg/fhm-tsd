<?php
require '../connection/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['boc_item_qty'], $_POST['header_id'])) {
        $boc_item_qty = $_POST['boc_item_qty'];
        $header_id = $_POST['header_id'];

        try {
            // Ensure database connection
            $pdo = new PDO("mysql:host=$servername;dbname=$db;charset=utf8mb4", $username, $pw);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Update query using header_id (since boc_item_no and so_number don't exist in item_boc_body)
            $sql = "UPDATE item_boc_body SET boc_item_qty = :boc_item_qty WHERE header_id = :header_id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':boc_item_qty', $boc_item_qty, PDO::PARAM_INT);
            $stmt->bindParam(':header_id', $header_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                echo json_encode(["success" => true]);
            } else {
                echo json_encode(["success" => false, "error" => "Update failed."]);
            }
        } catch (PDOException $e) {
            echo json_encode(["success" => false, "error" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "error" => "Missing required fields."]);
    }
}
?>
