<?php
include("../../../connection/connection.php");
$sql_select_new = "SELECT ctrl_id FROM control_number WHERE is_approved='no' and is_Disapprove = 'no' and is_rush = '0' GROUP BY ctrl_num";
$result = mysqli_query($con, $sql_select_new);
$counter = mysqli_num_rows($result);
echo $counter;
       