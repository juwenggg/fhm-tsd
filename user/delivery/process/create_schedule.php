<?php
	session_start();
	if(isset($_SESSION['username'])&&$_SESSION['department']=="delivery"){
		include("../../../connection/connection.php");
		date_default_timezone_set("Asia/Manila");
		$date = date("Y-m-d");

        if(isset($_POST['del_date'])&&count($_POST['myCheckboxes'])){
            $ddate =  $_POST['del_date'];
            foreach($_POST['myCheckboxes'] as $key){
                $item_no = $key['item_no'];
                $inputqty = $key['item_qty'];
                $remarks = $key['remarks'];
                $scheduledqty = 0;
                $totalqty = 0;
                $sql = "SELECT 
                            i.`qty`,
                            IFNULL(ds.total_scheduled, 0) AS total_scheduled 
                        FROM
                            item i 
                            LEFT JOIN 
                            (SELECT 
                                ds.*,
                                SUM(ds.`qty`) AS total_scheduled 
                            FROM
                                delivery_schedule ds 
                            GROUP BY ds.`item_id`) ds 
                            ON i.`item_id` = ds.item_id
                            
                        WHERE 
                        i.`item_id` = '$item_no'";

                $query =$con->query($sql);
                while($row = $query->fetch_assoc()){
                    $scheduledqty = $row['total_scheduled'];
                    $itemqty = $row['qty'];
                }

                $totalqty = $scheduledqty+$inputqty;

                if($totalqty<=$itemqty){
                    $sql1 = "INSERT INTO delivery_schedule(item_id,delivery_date,qty,remarks) VALUES('$item_no','$ddate','$inputqty','$remarks')";
					$con->query($sql1);
                }
                
            }
            echo 1;

        }
		
	}