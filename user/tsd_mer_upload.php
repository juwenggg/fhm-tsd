<?php
session_start();
include("../connection/connection.php");
if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    include("include/cookie.php");
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <title>Fujihaya</title>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
        <link rel="stylesheet" href="css/uniform.css" />
        <link rel="stylesheet" href="css/select2.css" />
        <link rel="stylesheet" href="css/matrix-style.css" />
        <link rel="stylesheet" href="css/matrix-media.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
        <!-- swal yun dalawang link s baba  -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
        <!-- swal din too -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- eto yun font style na kinuha ko online Monstserrat Alternates -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><!-- make this to load faster-->
     <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Montserrat+Alternates:wght@300;400;600&family=Public+Sans&display=swap" rel="stylesheet">
            <style type="text/css">
        .simplexl {
            width: 100px;
            height: 100px;
        }

        td:hover {
         /*   background: #d6f5d6; */
        }

        .tab-container {
            width: 100%;
            height: 500px;
            overflow-x: auto;
        }

        .brows {
            padding: 10px;
            background: #002080;
            color: #fff;
            border: none;
            font-size: 20px;
            border-radius: 5px;
        }

        .result1 {
            color: green;
        }
/*this .save is on the tsd_mer_excel.php file */
.save {
 border: none;
 color: #fff;
 background: #1D8348;
 border-radius: 10px;
 background-size: 100% auto;
  letter-spacing: 3px;
 font-family: inherit;
 font-size: 17px;
 padding: 0.4em 1.2em;
}

.save:hover {
 background-position: right center;
 background-size: 200% auto;
 -webkit-animation: pulse 2s infinite;
 animation: savepulse1 1.5s infinite;
}

@keyframes savepulse1 {
 0% {
  box-shadow: 0 0 0 0 #58D68D;
 }

 70% {
  box-shadow: 0 0 0 10px rgb(218 103 68 / 0%);
 }

 100% {
  box-shadow: 0 0 0 0 rgb(218 103 68 / 0%);
 }
}

/*this .preview is on the tsd_mer_excel.php file */
.preview {
 border: none;
 color: #fff;
 background: #2E86C1;
 border-radius: 10px;
 background-size: 100% auto;
 font-family: inherit;
 letter-spacing: 3px;
 font-size: 17px;
 padding: 0.4em 1.2em;
}

.preview:hover {
 background-position: right center;
 background-size: 200% auto;
 -webkit-animation: pulse 2s infinite;
 animation: previewpulse2 1.5s infinite;
}

@keyframes previewpulse2 {
 0% {
  box-shadow: 0 0 0 0 #AED6F1;
 }

 70% {
  box-shadow: 0 0 0 10px rgb(218 103 68 / 0%);
 }

 100% {
  box-shadow: 0 0 0 0 rgb(218 103 68 / 0%);
 }
}


/*this .remove is on the tsd_mer_excel.php file */
.remove {
 border: none;
 color: #fff;
 background: #E74C3C;
 border-radius: 10px;
 background-size: 100% auto;
 letter-spacing: 3px;
 font-family: inherit;
 font-size: 17px;
 padding: 0.4em 1.2em;
}

.remove:hover {
 background-position: right center;
 background-size: 200% auto;
 -webkit-animation: pulse 2s infinite;
 animation: remove1 1.5s infinite;
}

@keyframes remove1 {
 0% {
  box-shadow: 0 0 0 0 #F5B7B1;
 }

 70% {
  box-shadow: 0 0 0 10px rgb(218 103 68 / 0%);
 }

 100% {
  box-shadow: 0 0 0 0 rgb(218 103 68 / 0%);
 }
}

/*this .clear is on the tsd_mer_excel.php file */
.clear {
 border: none;
 color: #fff;
 background: #BA4A00;
 border-radius: 10px;
 background-size: 100% auto;
 font-family: inherit;
  letter-spacing: 3px;
 font-size: 17px;
 padding: 0.4em 1.2em;
}

.clear:hover {
 background-position: right center;
 background-size: 200% auto;
 -webkit-animation: pulse 2s infinite;
 animation: clear1 1.5s infinite;
}

@keyframes clear1 {
 0% {
  box-shadow: 0 0 0 0 #EDBB99;
 }

 70% {
  box-shadow: 0 0 0 10px rgb(218 103 68 / 0%);
 }

 100% {
  box-shadow: 0 0 0 0 rgb(218 103 68 / 0%);
 }
}

/*this .reload is on the tsd_mer_excel.php file */
.reload {
 border: none;
 color: #fff;
 background: #2E86C1;
 border-radius: 10px;
 background-size: 100% auto;
 font-family: inherit;
  letter-spacing: 3px;
 font-size: 17px;
 padding: 0.4em 1.2em;
}

.reload:hover {
 background-position: right center;
 background-size: 200% auto;
 -webkit-animation: pulse 2s infinite;
 animation: reload1 1.5s infinite;
}

@keyframes reload1 {
 0% {
  box-shadow: 0 0 0 0 #AED6F1;
 }

 70% {
  box-shadow: 0 0 0 10px rgb(218 103 68 / 0%);
 }

 100% {
  box-shadow: 0 0 0 0 rgb(218 103 68 / 0%);
 }
}
/*this .re-error is on the tsd_mer_excel.php file */
.re-error{
    padding: 5px;
    background: red;
    color: #fff;
    letter-spacing: 2px;
    font-size: 15px;
    font-family: impact;
    text-align: center;
}
/*this .pre-name is on the tsd_mer_excel.php file */
.pre-name{
  /*  color: green; */
    font-size: 14px;
    display: flex;
}
/*this .pre-detail is on the tsd_mer_excel.php file */


        .save_message{
            color: #fff;
            font-size: 2.1em;
             border-radius: 5px;
            background: #009900;
            padding: 10px;
            margin: 5px;
        }
        .error_message{
            color: #fff;
            font-size: 2.1em;
            background: #cc0000;
            border-radius: 5px;
            padding: 10px;
            margin: 5px;
        }
        .load{
             color: #fff;
            font-size: 2.1em;
            background: blue;
            border-radius: 5px;
            padding: 10px;
            margin: 5px;
            position: absolute;
            top:63%;
            width: 98.5%;
            height: 35%;
        }

         .data_table_design{
                
             /*  background: #fff;*/ 
                right: 0;
            }
            .data_tb{
                margin-top: 1%;
                padding: 5px;
                width: 100%;
             /*   color: green;*/
            }
            .data_selection{
               text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 16px;
        font-weight: 600;
        /*background: radial-gradient(circle at -1% 57.5%, rgb(19, 170, 82) 0%, rgb(0, 102, 43) 50%, rgb(19, 170, 82));*/
         /*background:#00662b;*/
      /*   background: radial-gradient(circle at -1% 57.5%, #3498DB 0%, #2874A6 50%, #3498DB);*/
      /*  color: #D6EAF8 */;
            }
                .data_title{
               text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 18px;
        font-weight: 600;
        background: #2E363F;
        color: #fff;
        /* background: #154360; */
       /* color: #D4E6F1; */
       /**/
            }
            .selected, .selected:hover {
        font-family: 'Montserrat', sans-serif !important;
        color: #fff;
        background: #1529d6;
      /*  color: #fff !important; */
        font-size: 18px !important;
     /*   background-color: green !important; */
}
.control-label{
      font-family: 'Montserrat', sans-serif;
      font-size: 16px;
}
    </style>
    </head>

    <body>

        <!--Header-part-->
        <div id="header">
            <h1></h1>
        </div>
        <!--close-Header-part-->
        <!--top-Header-menu-->

        <?php
        include("include/header.php");

        ?>
        <!--close-top-Header-menu-->
        <!--sidebar-menu-->
        <?php
        include("include/sidebar.php");
        ?>
        <div id="content">
            <div id="content-header">
                <?php include("include/home.php") ?>
            </div>
            <style>
            /*    .widget-title{
                    display: inline-flex;
                }
                a{
                    align-self: center;
                } */
             </style>
            <div class="container-fluid ">
                <div class="row-fluid">
                    <div class="span16">
                        <div class="widget-box data_table_design span12">
                            <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                <h5>Data Table</h5>
                            </div>
                             <!--  <div class="widget-title"><span class="icon"> <i class="icon-info-sign"></i> </span>
                                <a href="">Data Finish</a> 
                            </div>-->
                          <div class="widget-content">
                            <form action="" method="post" class="form-horizontal">
                                <div class="control-group">

                                    <label class="control-label">SELECT SO NUMBER :</label>
                                    <div class="controls">
                                        <select name="so_number" id="so_number" class="span4" onchange="updateTable()">
                                            <option value="">----------------------------------</option>
                                            <?php
                                            $sql = "SELECT DISTINCT so_number FROM merchandising_task";
                                            $result = $con->query($sql);
                                                if ($result->num_rows > 0) {
                                                // Output data of each row
                                                while ($row = $result->fetch_assoc()) {
                                            ?>
                                            <option value="<?php  echo $row['so_number']; ?>">
                                                <?php echo $row['so_number']; ?></option>
                                            <?php
                                                  }
                                              }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </form>
                             
                        <?php
                        // sa session talaga too
                    } else {
                        header("location:../index.php");
                    }
                        ?>

        <table class="data_tb" border="1"><!--yung class neto nasa script nan ajax -->
        <thead>
            <tr><th colspan="5" class="data_selection">SO Number►► Data Selection ◄◄</th></tr>
            <tr>
                <th class="data_title">So Number</th>
                <!--<th class="data_title">Item Number</th>-->
                <th colspan="4" class="data_title">Status</th>
                <!--<th class="data_title">Start Date</th>-->
                <!--<th>Department ID</th>-->
               
            </tr>
        </thead>
               
            <tbody id="tableData">
            <!-- Table data will appear here -->
            </tbody>

            </table>


            <table class="data_tb" border="1">
            <tbody id="tableDynamic">
            <!-- current data use will appear heres -->
            </tbody>
                </table>
            </div>
            </div>  

                <div class="row-fluid">
                     <div class="span12">
                         <div class="widget-box">
                             <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                 <h5>Upload Merchandise</h5>
                             </div>


    </body>
    </html>
    <?php //inlcude "tsd_mer_excel.php" ?>
   
 <script>
        function updateTable() {
            var selectedOption = document.getElementById("so_number").value;
            var xhttp = new XMLHttpRequest();

            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("tableData").innerHTML = this.responseText;

                    // Add event listeners to each table row for selection
                    var rows = document.querySelectorAll("#tableData tr");
                    rows.forEach(function(row) {
                        row.addEventListener("click", function() {
                            displayRowData(row);
                        });
                    });
                }
            };
            xhttp.open("GET", "process/tsd_mer_upload(ajax).php?selectedOption=" + selectedOption, true);
            xhttp.send();
        }
function displayRowData(row) {
    var cells = row.getElementsByTagName("td");
    //all of this is to validate the no table in the file of the tsd_mer_upload(ajax).php need to be the same value to work
 if (cells.length == 0 || cells[0].innerText == "" ||  cells[0].innerText == "No current file needed to update" || cells[0].innerText == "No data available or this is the last part of the data") {
    //alert("no you cannot select this");
    return;
}
    var rowData = [];
    for (var i = 0; i < cells.length; i++) {
        rowData.push(cells[i].innerText);
    }
    var rowDataString = JSON.stringify(rowData); // Convert rowData to a string
  // First XMLHttpRequest for the first file
var xhttp1 = new XMLHttpRequest();
xhttp1.onreadystatechange = function() {
    if (this.readyState == 4) {
        if (this.status == 200) {
        } else {
            console.error("Error something went wrong for the first file Status:", this.status);
        }
    }
};
xhttp1.open("POST", "process/tsd_mer_upload(ajax-row).php", true);
xhttp1.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
xhttp1.send("rowData=" + encodeURIComponent(rowDataString)); // Send rowData to tsd_mer_upload(ajax-row).php

// Second XMLHttpRequest for the second file
var xhttp2 = new XMLHttpRequest();
xhttp2.onreadystatechange = function() {
    if (this.readyState == 4) {
        if (this.status == 200) {
        } else {
            console.error("Error something went wrong for the second file Status:", this.status);
        }
    }
};
xhttp2.open("POST", "tsd_mer_excel(ajax-row).php", true);
xhttp2.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
xhttp2.send("rowData=" + encodeURIComponent(rowDataString)); // Send rowData to tsd_mer_excel(ajax-row).php
    // Highlight the selected row if needed
    var allRows = document.querySelectorAll("#tableData tr");
    allRows.forEach(function(row) {
        row.classList.remove("selected");
    });
    row.classList.add("selected");
}

function updateTableWithSessionData() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
      if (this.readyState == 4) {
        if (this.status == 200) {
      //    console.log("Data received successfully from tsd_mer_upload(ajax-row).php");
      // Update the table with the response from tsd_mer_upload(ajax-row).php
          document.getElementById("tableDynamic").innerHTML = this.responseText;
        } else {
          console.error("Error receiving data from tsd_mer_upload(ajax-row).php Status:", this.status);
        }
      }
    };
    xhttp.open("GET", "process/tsd_mer_upload(ajax-row).php", true);
    xhttp.send();
 }







 // Periodically check for updates in the session data
 setInterval(updateTableWithSessionData, 1000);// equal to 1sec
    </script>
<?php include "tsd_mer_excel.php"; ?>
    <script>
        $('#loading_spinner').show();
    </script>
    <script src="js/matrix.js"></script>
    <script src="js/matrix.tables.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.ui.custom.js"></script>
    <script src="js/bootstrap.min.js"></script><!-- design breaker-->
    <script src="js/jquery.uniform.js"></script>
    <script src="js/select2.min.js"></script><!--dami neto minsan natatamaan -->
    <script src="js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="javascript/chat.js"></script>