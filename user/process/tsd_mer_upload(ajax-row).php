<?php
session_start(); // Start the session
include("../../connection/connection.php");
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["rowData"])) {
    $receivedData = json_decode($_POST["rowData"]);
    if (!empty($receivedData)) {
        $_SESSION['rowData'] = $receivedData;
        echo "Received Row Data stored in session.";
    } else {
        echo "No data received or empty data.";
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["action"]) && $_GET["action"] === "clearSession") {
    // Clear the session (destroy session) if requested via GET with action=clearSession
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    echo "Session destroyed.";
    // Redirect or display any message as per your requirement
} else {
    // Display the stored session data if available
    // Retrieve data from the database
    $query = "SELECT * FROM merchandising_task";
    $result = mysqli_query($con, $query);
if (isset($_SESSION['rowData'])) {
    $storedData = $_SESSION['rowData'];
    $so_num = $storedData[0];
    $stat = $storedData[1];
    $query = "SELECT * FROM merchandising_task WHERE so_number LIKE '$so_num%' AND Status = '$stat'";
    $result = mysqli_query($con, $query);
    if ($result->num_rows > 0) {
        // Display the stored data dynamically
        echo "<tr class='base_name'><td colspan='4'>Data Below will be inserted by the files</td></tr>";
        echo "<tr class='center_name'>";
        echo "<th>So Number</th>";
        echo "<th>Item Number</th>";
       // echo "<th>Category</th>";
       // echo "<th>Department</th>";
        echo "<th>Status</th>";
        echo "<th>Date Started</th>";
        echo "<th>Date Updated</th>";
         echo "<th>Version</th>";
        echo "</tr>";

            while ($row = $result->fetch_assoc()) {

            if ($row['Department_Id'] == 1 && ($row['Category_Id'] == 1 || $row['Category_Id'] == 2 || $row['Category_Id'] == 3 || $row['Category_Id'] == 4)) {//double check
                echo "<tr>";
                echo "<td class='pick_name'>" . $row['so_number'] . "</td>";
                echo "<td class='pick_name'>" . $row['item_number'] . "</td>";
                echo "<td hidden>" . $row['Category_Id'] . "</td>";
                echo "<td hidden>" . $row['Department_Id'] . "</td>";
                echo "<td class='pick_name'>" . $row['Status'] . "</td>";
                echo "<td>" . $row['Status_Start_Date'] . "</td>";
                echo "<td>" . $row['Status_End_Date'] . "</td>";
                echo "<td>" . "0.0.0" . "</td>";
                echo "</tr>";
            }
        }
    
    } else {
        echo "<td class='no_data'>No stored data available for this one</td>";
    }
} else {
    echo "<td class='no_data'>No stored data available</td>";
}
}

?>


<style type="text/css">
    .no_data, .no_data:hover{
        text-align: center;
      font-family: 'Montserrat', sans-serif;
       /* font-family: 'Montserrat Alternates', sans-serif; */
        font-weight: 600;
        font-size: 20px;

        background: #CA6F1E;
        color: #FDF2E9;
        padding: 10px;
    }

.base_name{
     text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 20px;
        font-weight: 600;
        /*background: radial-gradient(circle at -1% 57.5%, rgb(19, 170, 82) 0%, rgb(0, 102, 43) 50%, rgb(19, 170, 82));*/
         /*background:#00662b;*/
      /*  background: radial-gradient(circle at -1% 57.5%, rgb(19, 170, 82) 0%, rgb(0, 102, 43) 50%, rgb(19, 170, 82));
        color: #EAFAF1;*/ 
}
.base_name:hover{
    /*
   background: radial-gradient(circle at -1% 57.5%, rgb(19, 170, 82) 0%, rgb(0, 102, 43) 50%, rgb(19, 170, 82));
      color: #EAFAF1;*/
}
.center_name, .center_name:hover{
/*    background: #EAFAF1;
        color: #239B56;*/
        background: #2E363F;
        color: #fff;
    font-family: 'Public Sans', sans-serif;
    letter-spacing: 3px;
    font-size: 16px;
}
.pick_name{

     text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 14px;
     /*   font-weight: 600; */
    /*    background:#00662b;
        color: #EAFAF1;*/
}
.pick_name:hover{
    /* background:#fff;
        color: #00662b;*/
}

   /* .base_name{
        text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 20px;
        padding: 5px;
    }

.base_name {
 width: 100%;  
 height: 10vh;
 background: linear-gradient(45deg, #f06, #60f, #06f, #f0f);
 background-size: 500% 500%;
 animation: infinite-movement 3s linear infinite;
 /*filter: blur(10px);*/
/*}

@keyframes infinite-movement {
  0% {
    background-position: 0% 0%;
 }
  100% {
    background-position: -100% 100%;
 }
}
*/
</style>