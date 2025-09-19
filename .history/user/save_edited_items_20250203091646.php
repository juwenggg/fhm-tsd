<?php
require 'vendor/autoload.php';
include("../connection/connection.php");

$data = json_decode(file_get_contents("php://input"), true);
if (!isset($data['editedItems'])) {
    echo json_encode(["status" => "error", "message" => "Invalid data."]);
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=fhe_mer", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->beginTransaction();

    foreach ($data['editedItems'] as $item) {
        $stmt = $pdo->prepare("UPDATE item_boc_body SET boc_type = ?, boc_model = ?, boc_ord_code = ?, boc_description = ?, boc_brand = ? WHERE id = ?");
        $stmt->execute([$item['boc_type'], $item['boc_model'], $item['boc_ord_code'], $item['boc_description'], $item['boc_brand'], $item['id']]);
    }

    $pdo->commit();
    echo json_encode(["status" => "success", "message" => "Items updated successfully."]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
