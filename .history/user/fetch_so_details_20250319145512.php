<?php
// fetch_so_details.php
require '../connection/connection.php';

header('Content-Type: application/json');

if (!isset($_POST['so_number'])) {
    echo json_encode(['success' => false, 'message' => 'SO number is required']);
    exit;
}

$soNumber = $_POST['so_number'];

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch project name and customer name from item_boc_header
    $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM item_boc_header WHERE so_number = :so_number LIMIT 1");
    $stmt->execute(['so_number' => $soNumber]);
    $details = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($details) {
        echo json_encode([
            'success' => true, 
            'project_name' => $details['prject_name'], 
            'customer_name' => $details['cust_name']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No details found for this SO number']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>