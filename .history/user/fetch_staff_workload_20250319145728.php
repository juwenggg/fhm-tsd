<?php
// fetch_staff_workload.php
require '../connection/connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch staff workload
    $stmt = $pdo->prepare("
        SELECT 
            u.fullname as staff_name,
            ia.so_number,
            COUNT(ia.id) as assigned_items,
            CASE 
                WHEN COUNT(ia.id) > 0 AND SUM(CASE WHEN ia.status = 'Completed' THEN 1 ELSE 0 END) = COUNT(ia.id) THEN 'Completed'
                WHEN COUNT(ia.id) > 0 AND SUM(CASE WHEN ia.status = 'In Progress' THEN 1 ELSE 0 END) > 0 THEN 'In Progress'
                ELSE 'Pending'
            END as status
        FROM 
            user u
        LEFT JOIN 
            item_assignments ia ON u.user_id = ia.staff_id
        WHERE 
            u.department = 'tsd'
        GROUP BY 
            u.user_id, ia.so_number
        ORDER BY 
            u.fullname, ia.so_number
    ");
    
    $stmt->execute();
    $workload = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'workload' => $workload]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>