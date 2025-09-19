<?php
session_start();
if (isset($_SESSION['username']) && $_SESSION['department'] == "accounting") {
    include("../../../connection/connection.php");


    $sql = "SELECT 
                md.* 
            FROM
                merchandising_dr md 
                LEFT JOIN item i 
                on md.`so_number` = i.`so_number` 
                and md.`item_number` = i.`item_number` 
                left join so_number s 
                on md.`so_number` = s.`so_number` 
            where md.`is_acctg_accepted` = 'no' 
                and i.`status` = 'pending' 
                and s.`status` = 'pending' ";
    $query = $con->query($sql);

    echo $query->num_rows;
}
