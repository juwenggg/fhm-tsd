<?php
    session_start();
    include("../../../connection/connection.php");
        $sql = "
            SELECT
            COUNT(pur_status) AS mer_issue
            FROM merchandising_defectivelogs
            WHERE pur_status = 'pending' ";
        $result = mysqli_query($con,$sql);
        $row = mysqli_fetch_row($result);
        echo $row[0];
