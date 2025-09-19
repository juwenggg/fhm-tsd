<?php
// fetch_so_details.php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    if (!isset($_POST['so_number']) || empty($_POST['so_number'])) {
        throw new Exception("SO number is required");
    }
    
    $so_number = $_POST['so_number'];
    
    // Create database connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch project name and customer name from the item_boc_header table
    $stmt = $pdo->prepare("SELECT prject_name, cust_name FROM item_boc_header WHERE so_number = :so_number LIMIT 1");
    $stmt->execute(['so_number' => $so_number]);
    $details = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($details) {
        echo json_encode([
            'success' => true,
            'prject_name' => $details['prject_name'],
            'cust_name' => $details['cust_name']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No details found for the selected SO number'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>