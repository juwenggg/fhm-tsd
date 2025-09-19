<?php
  session_start();
  include("../connection/connection.php");
  if(isset($_SESSION['username'])&&$_SESSION['department']=="tsd"){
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
<!--for the text -->
          <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><!-- make this to load faster-->
     <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Montserrat+Alternates:wght@300;400;600&family=Public+Sans&display=swap" rel="stylesheet">
         <style type="text/css">
    table{
        font-size: 16px;
        font-family: Courier New, monospace;
        letter-spacing: 2px;
        font-weight: 600;
        font-family: 'Montserrat', sans-serif;
    }
    td{
             font-family: 'Montserrat', sans-serif;
    }

   /* td:hover{
        background:#b3e0ff;
        transition: 5s ease;
        text-align: center !important; 
    }*/
    
    .icon-download{
        color: green;
        font-size: 30px;
        margin-left: 40%;
        margin-right: 50%;
    }
   /* .icon-trash{
        color: red;
        font-size: 30px;
        margin-left: 40%;
        margin-right: 50%;
    }
    .trash:hover{
        color: red !important;
    } */
  .download_tb:nth-child(odd){
        text-align: center;
        font-family: 'Montserrat', sans-serif;

      /*  font-weight: 600; */
       /*   background: #D6EAF8;
        color: #21618C  */;
    }
     .download_tb:nth-child(even){
        text-align: center;
        font-family: 'Montserrat', sans-serif;

   /*     font-weight: 600; */
          background:#f2f2f2;
         /* #AED6F1 
        color: #21618C*/;
    }
   .name_data{
        padding: 10px !important;
        text-align: center !important;
        font-family: 'Montserrat', sans-serif !important;
        font-size: 20px !important;
        font-weight: 600 !important;
        background:     #2E363F !important;
        color:  #a6a6a6 !important;
    /*    background: #2874A6 !important; */
      /*  color: #D6EAF8 !important; */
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

            <?php include("include/home.php")?>

        </div>
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span12">
                    <div class="widget-box">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Download Merchandise</h5>

                        </div>
                        

                  <!--  <div class="container-fluid">
                 <div class="row-fluid">
                     <div class="span15">
                         <div class="widget-box">
                             <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                 <h5>Add Item on Sales Order</h5>
                             </div>
    -->
                      


<h2>List of Uploaded Excel Files</h2>
<?php 
// Fetch all uploaded files from the database
$sql = "SELECT * FROM Boc_excel ORDER BY file_date DESC";
$result = $con->query($sql);

?>
        <div class="row-fluid">
                     <div class="span12">
                         <div class="widget-box">
                             <div class="widget-title"> <span class="icon"> <i class=" icon-list-ul"></i> </span>
                                 <h5>List of Items</h5>
                             </div>
                             <div class="widget-content" style="overflow-x:auto;">
                                    <!--  <table class="table table-bordered data-table" id="so_table"> -->
                                 <table class="table table-bordered data-table" id="so_table">
    <thead>
        <tr>
            <th class="name_data">File Name</th>
            <th class="name_data">So Number</th>
           <!-- <th class="name_data">Item Number</th> -->
            <th class="name_data">Uploader</th>
            <th class="name_data">Date</th>
             <th class="name_data">Download</th>
              <!--<th class="name_data">Delete</th>-->
        </tr>
    </thead>
        <tbody>
    <?php
    if ($result && $result->num_rows > 0) {
        // Display the list of uploaded files with download links and delete option in table rows
        while ($row = $result->fetch_assoc()) {
            $fileName = $row['file_name'];
            $filePath = $row['file_path'];
            $fileDate = $row['file_date'];
            $so_number = $row['so_number'];
           // $item = $row['item_number'];
            $uploader = $row['user_uploader'];
            echo "<tr class='download_tb'>";
            echo "<td>$fileName</td>";
            echo "<td>$so_number</td>";
            //echo "<td>$item</td>";
            echo "<td>$uploader</td>";
            echo "<td>$fileDate</td>";
       echo "<td> <a class='download' href='tsd_mer(action)download.php?file=$filePath' onclick='return confirmDownload(\"$fileName\", \"$filePath\")'><span class='icon icon-download'></a></td>";
//echo "<td> <a class='trash' href='tsd_mer(action)delete.php?file=$filePath' onclick='return confirmDelete(\"$fileName\", \"$filePath\")'><span class='icon icon-trash'></a></td>";

            /*echo "<td> <a class='download' href='tsd_mer(action)download.php?file=$filePath' onclick='return confirmDownload()'><span class='icon icon-download'></a></td>";
            echo "<td> <a class='trash' href='tsd_mer(action)delete.php?file=$filePath' onclick='return confirmDelete()'><span class='icon icon-trash'></a></td>";*/ // Change delete
            echo "</tr>";
        }
    } else {
        // Display a message if no files are uploaded yet
        echo "<tr><td colspan='7'>No files uploaded yet.</td></tr>";
    }
    ?>




</tbody>
</table>
</div>
</div>
<script>
function confirmDownload(filename, filepath) {
    return confirm("Do you want to download the file " + filename + "?");
}

function confirmDelete(filename, filepath) {
    return confirm("Do you want to delete the file " + filename + "?");
}
    //function confirmDownload() {
      //  return confirm("Are you sure you want to download this file?");
   // }
   // function confirmDelete() {
   //     return confirm("Are you sure you want to delete this file?");
  //  }
</script>

    <?php
  }else{
	  header("location:../index.php");
  } 
?>

</body>

         <script src="js/matrix.js"></script>
         <script src="js/matrix.tables.js"></script>
         <script src="js/jquery.min.js"></script>
         <script src="js/jquery.ui.custom.js"></script>
         <script src="js/bootstrap.min.js"></script>
         <script src="js/jquery.uniform.js"></script>
        <!-- <script src="js/select2.min.js"></script>--><!--dami neto minsan natatamaan -->
         <script src="js/jquery.dataTables.min.js"></script>
         <script type="text/javascript" src="javascript/chat.js"></script>
</html>                        
