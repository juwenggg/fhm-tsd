<?php
  session_start();
  include("../../../connection/connection.php");
  date_default_timezone_set("Asia/Manila");

if (isset($_SESSION['username']) && $_SESSION['department'] == "ppic") {

// Fetch all PO numbers from mer_po table
$result = $mysqli->query("SELECT po_number FROM mer_po");
$po_numbers = [];
while ($row = $result->fetch_assoc()) {
    $po_numbers[] = $row['po_number'];
}

// Check if the PO number already exists
if (isset($_POST['po_number']) && in_array($_POST['po_number'], $po_numbers)) {
    echo "The PO Number " . $_POST['po_number'] . " is already existing!";
} else {
    echo "The PO Number " . $_POST['po_number'] . " is not existing.";
}

$mysqli->close();
}
?>