<?php
session_start();
include("../../../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {
   $sql = "
   SELECT
   COUNT(DISTINCT so_number, item_number) AS line_item
   FROM merchandising_task
   WHERE department_id = 3
   AND STATUS != 'completed'
   AND status_start_date != 0000-00-00
   ";
   $result = mysqli_query($con, $sql);

   if (!$result) {
    echo "Error: " . mysqli_error($con);
} else {
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_row($result);
        echo $row[0];
    } else {
        // No data found leave it blank
    }

    // Free result set
    mysqli_free_result($result);
}

// Close connection
mysqli_close($con);

}

