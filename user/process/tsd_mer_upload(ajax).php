<?php
//eto yun yun page nun nalabas ang table at ang pinagkukuhanan nan result
session_start();
include("../../connection/connection.php");

if (isset($_GET['selectedOption'])) {
    $selectedOption = $_GET['selectedOption'];

    $sql = "SELECT Status, COUNT(*) as statusCount FROM merchandising_task WHERE so_number = '$selectedOption' AND Department_Id = 1 GROUP BY Status";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr class='data_pick'>
                 <td>" . $selectedOption . "</td>
                 <td class='count_text'>" . $row['Status'] . "</td>
                  <td class='count_digit'><div class='count_num'>" . $row['statusCount'] . "</div></td>
                  <td class='blank'> </td>
                    <td class='blank'> </td>
                 </tr>";
        }
    }
}

//both of the text below if its change the javascript that prevent them for being selected
//even a sinlge text change it must be 100% the same value :)
/*if (count($uniqueBaseNums) == 0) {
    echo "<tr class='finish'><td colspan='5' disable>No current file needed to update</td></tr>";
} else {
    echo "<tr class='finish'><td colspan='5' disable>No data available or this is the last part of the data</td></tr>";
} */

$con->close();
?>
<style type="text/css">
    .count_num{
        color:#fff;
        padding: 10px;
        border-radius: 5px;
        background: red;
        display:inline-flex;
}
.count_digit{
    left: 0;
    text-align: left;
    border-left: none;
        border-right: none;
}
.count_text{
    text-align: right;
    border-right: none;
right: 120px;
}
.blank{
    border-right: none;
        border-left: none;
}
    td{
        padding: 10px;
    }
    .data_pick:nth-child(odd){
        text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 18px;
      /*  font-weight: 600; */
      /*   background: #D6EAF8;
        color: #21618C; */
    }
     .data_pick:nth-child(even){
        text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 18px;
   /*     font-weight: 600; */
   /* #AED6F1 */
       /*
          background:#EBF5FB;  
        color: #21618C; */
    }
    .finish, .finish:hover{
          background: radial-gradient(circle at -1% 57.5%, #3498DB 0%, #2874A6 50%, #3498DB);
           text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 18px;
        font-weight: 600;
 color: #D4E6F1;
    }
</style>