<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {
    if (isset($_POST['ppic_id'])) {
        $id =  stripslashes($_POST['ppic_id']);
        $sql = "
                SELECT 
                    ep.*,
                    po.etac,
                    po.supplier
                FROM
                    mer_ppic ep 
                LEFT JOIN mer_po po ON ep.po_number = po.po_number
                WHERE ep.`ppic_id` = '$id'";
        $result = $con->query($sql);
        if ($result->num_rows  > 0) {
            $row = $result->fetch_assoc();
            $po_number =  $row['po_number'];
            $remarks =  $row['bo_remarks'];
            $etac =  $row['etac'];
            //data contain will send back to populate the data form
            $data = array('po_number' => $po_number, 'bo_remarks' => $remarks, 'etac' => $etac,'supplier' =>$row['supplier']);
            echo json_encode($data);
        }
    }
}
