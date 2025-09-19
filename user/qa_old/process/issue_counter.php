<?php
session_start();
date_default_timezone_set("Asia/Manila");
include("../../../connection/connection.php");
include("../../include/function.php");

if (isset($_SESSION['username']) && $_SESSION['department'] == "qa") {
	$user = cleanVariable($con, $_SESSION['id']);
$sql = "
SELECT
COUNT(logsid) AS qa_issue
FROM merchandising_defectivelogs
";
$result = mysqli_query($con, $sql);

if (!$result) {
    echo "Error: " . mysqli_error($con);
} else {
    if (mysqli_num_rows($result) > 0) {
        // Fetch the first row
        $row = mysqli_fetch_row($result);
        echo $row[0];
    } else {
        // No data found leave it blank
       // echo ;
    }

    // Free result set
    mysqli_free_result($result);
}

// Close connection
mysqli_close($con);

}