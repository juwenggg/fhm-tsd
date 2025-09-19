<?php
session_start();
date_default_timezone_set('Asia/Manila');
include("../../../connection/connection.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
    $user_id = $_SESSION['id'];
    $datetime = date('Y-m-d H:i:s');
    
    // Get the selected QA engineer and FPFT IDs
    if (isset($_POST['qa_engineer']) && isset($_POST['fpft_ids'])) {
        $qa_engineer = $_POST['qa_engineer'];
        $fpft_ids = $_POST['fpft_ids'];
        
        // Get the user_id of the selected QA engineer
        $query = "SELECT user_id FROM user WHERE fullname = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("s", $qa_engineer);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $assigned_qa_id = $row['user_id'];
            
            // Update the qa_header table for each selected FPFT
            $success = true;
            $updated_count = 0;
            
            foreach ($fpft_ids as $fpft_id) {
                $update_query = "UPDATE qa_header SET assigned_to = ? WHERE fpft_id = ?";
                $update_stmt = $con->prepare($update_query);
                $update_stmt->bind_param("is", $assigned_qa_id, $fpft_id);
                
                if ($update_stmt->execute()) {
                    $updated_count++;
                } else {
                    $success = false;
                    break;
                }
            }
            
            if ($success) {
                echo json_encode([
                    "status" => "success",
                    "message" => "$updated_count items successfully assigned to $qa_engineer"
                ]);
            } else {
                echo json_encode([
                    "status" => "error",
                    "message" => "Failed to update some assignments"
                ]);
            }
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Selected QA engineer not found"
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Missing required parameters"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access"
    ]);
}
?>