<?php
  session_start();
  include("../../../connection/connection.php");
  date_default_timezone_set("Asia/Manila");

    if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {

if (isset($_POST['search'])) {
    $search = mysqli_real_escape_string($con, $_POST['search']);

    $query = "SELECT DISTINCT rr_number FROM mer_rr WHERE rr_number LIKE '%{$search}%'";
    $result = mysqli_query($con, $query);

    $response = array();
    while ($row = mysqli_fetch_array($result)) {
        $response[] = array("value" => $row['rr_number'], "label" => $row['rr_number']);
    }

    echo json_encode($response);
}
exit;

}
 ?>