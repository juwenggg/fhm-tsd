<?php

  session_start();
  include("../../../connection/connection.php");
  date_default_timezone_set("Asia/Manila");

    if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") { 

$sql = "SELECT MAX(rr_id) AS max_rr_num FROM mer_rr";
$result = $con->query($sql);
$row = mysqli_fetch_assoc($result);

mysqli_close($con);

//$next_rr_num = $row["max_rr_num"] + 1;
                        //O5 to add the 4 zeros
$next_rr_num = sprintf("%05d", $row["max_rr_num"] + 1);
// Output the next RR number as JSON
echo json_encode($next_rr_num);
    } 
  ?>