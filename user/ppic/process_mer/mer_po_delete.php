<?php
session_start();
include("../../../connection/connection.php");
date_default_timezone_set("Asia/Manila");
if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {
$po_del = $_POST['po_number'];

$sql_del = "DELETE FROM mer_po WHERE po_number = '$po_del'";
if ($con->query($sql_del) === TRUE) {
    echo "PO Number $po_del has been deleted.";
} else {
    echo "Error deleting PO Number $po_number: " . $con->error;
}

}
?>