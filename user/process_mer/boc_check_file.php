<?php
session_start();
include("../../connection/connection.php");
// Get the filename from the AJAX request
$filename = $_GET['filename'];
$so_num = $_GET['so_number_edit'];
$item_num = $_GET['myCheckboxes'][0];
// Check if the filename exists in the database
$sql = "SELECT * FROM boc_mer WHERE mer_boc_file = ?  AND so_number = ? AND item_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sss', $filename, $so_num, $item_num);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // File exists, return overwrite message
    echo 'File exists and will be overwritten.';
} else {
    // File does not exist, return insert message
    echo 'File will be inserted.';
}

// Close the database connection
$stmt->close();
$conn->close();







/*

$file = $_POST['file_edit[]'];
$so_num = $_POST['so_number_edit'];
$item_num = $_POST['myCheckboxes'][0];

$filepath = '../boc_mer_file' . $file;

$query = "SELECT COUNT(*) FROM boc_mer WHERE mer_boc_file = ? AND so_number = ? AND item_number = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$file, $so_num, $item_num]);
$count = $stmt->fetchColumn();
if ($count > 0) {
    echo 1;
} else {
    echo 0;
}
header('Content-Type: application/json');
echo json_encode(['filename_exists' => false]);
exit;
echo json_encode($response);
*/
?>