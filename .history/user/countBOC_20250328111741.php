<?php
session_start();
include("../../connection/connection.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    $userId = $_SESSION['id'];
    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Check if user has checker/approver role
        $stmt = $pdo->prepare("SELECT r_id FROM user_role WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $roles = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (in_array(1, $roles) || in_array(2, $roles)) {
            // Count distinct SO numbers with status=1
            $stmt = $pdo->prepare("
                SELECT COUNT(DISTINCT h.so_number) 
                FROM item_boc_body b
                INNER JOIN item_boc_header h ON b.header_id = h.id
                WHERE b.current_status = 1
            ");
            $stmt->execute();
            echo $stmt->fetchColumn();
        } else {
            echo 0;
        }
    } catch (PDOException $e) {
        echo 0;
    }
} else {
    echo 0;
}
?>