<?php

session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
    if (isset($_POST['bill'])) {
        $bill =  stripslashes($_POST['bill']);
        $sql = "select 
                    mb.* 
                from
                    mer_billing mb 
                where mb.`id`  = '$bill'";
        $result = $con->query($sql);
        if ($result->num_rows  > 0) {
            $row = $result->fetch_assoc();

            $invoice_number =  $row['invoice_number'];
            $date_billed =  $row['date_billed'];
            $amount =  $row['amount'];
            $billing_type =  $row['billing_type'];

            $data = array('invoice_number' => $invoice_number, 'date_billed' => $date_billed,'amount'=>$amount,'billing_type'=>$billing_type);
            echo json_encode($data);
        }
    }
}
