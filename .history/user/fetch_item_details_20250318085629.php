<?php
require '../connection/connection.php';

if (isset($_POST['item_number']) && isset($_POST['so_number'])) {
    $item_number = $_POST['item_number'];
    $so_number = $_POST['so_number'];

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT bom_qty, unit_of_pcs, panel_name FROM item_bom_header WHERE so_number = ? AND item_number = ?");
        $stmt->execute([$so_number, $item_number]);

        $itemDetails = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($itemDetails);
    } catch (Exception $e) {
        echo json_encode([]);
    }
}
?>
