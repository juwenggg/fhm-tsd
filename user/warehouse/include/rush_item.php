<?php
include("../../../connection/connection.php");
$sql_rush = "SELECT ctrl_num FROM control_number WHERE is_approved='no' AND is_Disapprove = 'no' AND is_rush = '1' GROUP BY ctrl_num";
$result = mysqli_query($con, $sql_rush);
$count = mysqli_num_rows($result);
echo $count;
       