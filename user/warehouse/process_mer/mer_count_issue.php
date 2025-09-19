<?php
    session_start();
    include("../../../connection/connection.php");
    if (isset($_SESSION['username']) && $_SESSION['department'] == "warehouse") {
/*SELECT
COUNT(qa_status) AS qa_issue
 FROM mer_qa
 WHERE qa_status = 'defective'*/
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

