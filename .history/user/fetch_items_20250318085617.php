<?php
require '../connection/connection.php';

if (isset($_POST['so_number'])) {
    $so_number = $_POST['so_number'];

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT item_number FROM item_bom_header WHERE so_number = ?");
        $stmt->execute([$so_number]);

        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($items);
    } catch (Exception $e) {
        echo json_encode([]);
    }
}
?>
