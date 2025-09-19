<?php

use Shuchkin\SimpleXLSX;

ini_set('error_reporting', E_ALL);
ini_set('display_errors', true);
require_once('vendor/autoload.php');
/*if (isset($_SESSION['username']) && $_SESSION['department'] == "tsd") {
    include("include/cookie.php");
} */
//echo ($_SESSION['username']);
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["rowData"])) {
    // $receivedData = json_decode($_POST["rowData"]);
    $receivedData = json_decode($_POST["rowData"]);
    //to prevent any proceed
    if (!isset($receivedData)) {
        echo "No So Number Selected Pick First to proceed";
        exit;
    }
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
} else {
    function generateRandomString($length, &$randomString)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charLength - 1)];
        }
        return $randomString;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["rowData"])) {
    $receivedData = json_decode($_POST["rowData"]);
    if (!empty($receivedData)) {
        $_SESSION['rowData'] = $receivedData;
        echo "Received Row Data stored in session.";
    } else {
        echo "No data received or empty data.";
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["action"]) && $_GET["action"] === "clearSession") {
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    echo "Session destroyed.";
    // Redirect or display any message as per your requirement
} else {
    // Display the stored session data if available
    // Retrieve data from the database
if (isset($_SESSION['rowData'])) {
    $storedData = $_SESSION['rowData'];
    $so_num = $storedData[0];
    $stat = $storedData[1];
    $query = "SELECT * FROM merchandising_task WHERE so_number LIKE '$so_num%' AND Status = '$stat'";
    $result = mysqli_query($con, $query);
    if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
            if ($row['Department_Id'] == 1 && ($row['Category_Id'] == 1 || $row['Category_Id'] == 2 || $row['Category_Id'] == 3)) {//double check
           //     echo $row['so_number'] . "</td><br>";
            //    echo $row['item_number'] . "</td><br>";
             //   echo $row['Category_Id'] . "</td><br>";
             //   echo $row['Department_Id'] . "</td><br>";
             //   echo $row['Status'] . "</td>";
            }
        }
    
    } else {
        echo "<td class='no_data'>No stored data available for this color</td>";
    }
} else {
    echo "<td class='no_data'>No stored data available</td>";
}

//
}



        if (!isset($_SESSION['rowData']) || empty($_SESSION['rowData'])) {
            echo "<div class='re-error'>Please Pick first a So Number to Proceed.</div><br>";
            echo '<form method="post" action="' . $_SERVER['PHP_SELF'] . '">
                    <input type="submit" class="reload" name="reload" value="Continue" />
                  </form>';
            exit;
        } else {
            $targetDir = 'temp_upload/';
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);//to create a file folder
            }
            $uploadedFiles = $_FILES['file'];
            foreach ($uploadedFiles['name'] as $key => $name) {
                $filenameWithoutExtension = pathinfo($name, PATHINFO_FILENAME);
                $targetFilePath = $targetDir . $filenameWithoutExtension . generateRandomString(6, $_SESSION['randomString']) . '.' . pathinfo($name, PATHINFO_EXTENSION);
                $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
                if (move_uploaded_file($uploadedFiles['tmp_name'][$key], $targetFilePath)) {
                     //echo "File $name uploaded and stored in the 'uploads' folder and database.<br>";
                    echo "File $name <div class='prev-detail'>is currently preview<br>";
                    if ($fileType === 'xlsx') {
                        // Parse Excel files (parse mean scan)



if (isset($_SESSION['rowData'])) {
    $storedData = $_SESSION['rowData'];
    $so_num = $storedData[0];
    $stat = $storedData[1];
    $query = "SELECT * FROM merchandising_task WHERE so_number LIKE '$so_num%' AND Status = '$stat'";
    $result = mysqli_query($con, $query);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row['Department_Id'] == 1 && ($row['Category_Id'] == 1 || $row['Category_Id'] == 2 || $row['Category_Id'] == 3 || $row['Category_Id'] == 4)) {//double check
                $matchedData[] = $row['item_number'];
            }
        }
    } else {
        echo "<td class='no_data'>No stored data available for this color</td>";
    }
} else {
    echo "<td class='no_data'>No stored data available</td>";
}

if ($xlsx = SimpleXLSX::parse($targetFilePath)) {
    $_SESSION['previewData'] = $xlsx->rows();

    $xlsxData = array();
    echo '<h2 class="result1">File Result</h2>' .
         '<div class="tab-container">' .
         '<table class="simplexl" border="2" cellpadding="3" style="border-collapse: collapse">';

$startRowDisplay = 16; // Starting row for display (A16)
$startColDisplay = 'A'; // Starting column for display

$startRowCheck = 16; // Starting row for database checking (G16)
$startColCheck = 'G'; // Starting column for database checking

$startRowIndexDisplay = $startRowDisplay - 1;
$startColIndexDisplay = ord($startColDisplay) - ord('A');

$startRowIndexCheck = $startRowCheck - 1;
$startColIndexCheck = ord($startColCheck) - ord('A');

$dim = $xlsx->dimension();
$cols = $dim[0];
$data = $xlsx->rows();
// Iterate through rows to display the Excel data
foreach ($_SESSION['previewData'] as $rowIndex => $row) {
    echo '<tr>';
    // Iterate through columns to show data for the entire Excel range
    foreach ($row as $colIndex => $cellData) {
        echo '<td>';
        // Display data starting from A10
        if ($rowIndex >= $startRowIndexDisplay && $colIndex >= $startColIndexDisplay) {
            // Check if it's the checked row and column

            if ($rowIndex === $startRowIndexCheck && $colIndex >= $startColIndexCheck) {
                $cellValue = $_SESSION['previewData'][$rowIndex][$colIndex];
                if (in_array($cellValue, $matchedData)) {

                    echo $cellValue; // Display data normally if it exists in the database
                } else {

                    echo '<span style="color:red">' . $cellValue . '</span>'; // Highlight in red if not in database
                }
            } else {
                // Display normal data
                echo $cellData !== null ? $cellData : '&nbsp;';
            }
        }
        echo '</td>';
    }
    echo '</tr>';
}
echo '</table>' .
    '</div>';
} else {
    echo SimpleXLSX::parseError();
}
//start here
//$diffExcelDB = array_diff($xlsxData, $matchedData);
$diffDBExcel = array_diff($matchedData, $xlsxData);
if (!empty($diffDBExcel)) {
    echo '<p style="color:red">The following data was found in the database as the matching data:</p>';
    echo '<ul>';
    $_SESSION['diffDBExcel'] = $diffDBExcel;
    foreach ($diffDBExcel as $matchnumber) {
        echo '<li>' . $matchnumber . '</li>';
    }
    echo '</ul>';
} else {
    echo '<p style="color:green">All data in the database is present in the Excel file.</p>';
}


/*if (!empty($diffExcelDB)) {
    echo '<p style="color:red">The following data was found in the Excel file but not in the database:</p>';
    echo '<ul>';
    foreach ($diffExcelDB as $matchnumber) {
        echo '<li>' . $matchnumber . '</li>';
    }
    echo '</ul>';
} else {
   // echo '<p style="color:green">All data in the Excel file is present in the database.</p>';
}*/



                    } elseif ($fileType === 'pdf') {
                        // Display PDF preview using an iframe
                        echo '<h2>PDF Preview</h2>' . $_SESSION['randomString'];
                        echo '<iframe src="temp_upload/' . $filenameWithoutExtension . $_SESSION['randomString'] . '.' . pathinfo($name, PATHINFO_EXTENSION) . '" width="100%" height="500px"></iframe>' . PHP_EOL;
                    } else {
                        echo "Unsupported file type: $fileType. Only Excel (XLSX) and PDF files are supported.<br>";
                    }
                } else {
                  //  echo "There is no file to preview?"; 
                }
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    if (isset($_POST['save']) && isset($_SESSION['previewData'])) {
                    $diffDBExcel = $_SESSION['diffDBExcel'];
                     //print_r($diffDBExcel);
                    //balikan too
                    //var_dump($diffDBExcel);
                     //unset($_SESSION['diffDBExcel']);
                        $sourceFolder = 'temp_upload/';
                        $destinationFolder = 'data_excel/';
                        if (!file_exists($destinationFolder)) {
                            if (!mkdir($destinationFolder, 0777, true)) {
                                $errorMessage = 'Failed to create the destination folder.';
                                // Handle the error accordingly
                            }
                        }
                        //pdf triggering 
                         $files = scandir($sourceFolder);
                        foreach ($files as $file) {
                            if ($file !== '.' && $file !== '..') {
                                $sourceFilePath = "$sourceFolder" . $file;
                                if (pathinfo($file, PATHINFO_EXTENSION) === 'pdf') {
                                      $destinationFilePath = $destinationFolder . $file;
                            //&& !empty($receivedData)
                            if (rename($sourceFilePath, $destinationFilePath)) {
                                    // Your logic to process the PDF file goes here
                                    $storedData = $_SESSION['rowData'];
                                    $name_target = ($_SESSION['username']);
                                    $ID = $storedData[0];
                                    $so_number = $storedData[1];
                                    $item_number = $storedData[2];
                                    $status = $storedData[3];
                                    $end_date = $storedData[4];
                                    // Insert file's filename and filepath
                                    $file_date = date('Y-m-d H:i:s');
                                    $stmt = $con->prepare("INSERT INTO boc_excel(file_name, file_path, file_date, user_uploader, so_number, item_number) VALUES (?, ?, ?, ?, ?, ?)");
                                    $stmt->bind_param('ssssss', $file, $destinationFilePath, $file_date, $name_target, $so_number, $item_number);
                                    $stmt->execute();
                                }
                            }
                        }
                        }
                        //
                        $files = scandir($sourceFolder);
                        foreach ($files as $file) {
                            if ($file !== '.' && $file !== '..') {
                                $sourceFilePath = $sourceFolder . $file;
                                if (pathinfo($file, PATHINFO_EXTENSION) === 'xlsx') {
                                    // Parse Excel files
                                    if ($xlsx = SimpleXLSX::parse($sourceFilePath)) {
                                        $_SESSION['previewData'] = $xlsx->rows();
                                        // Insert data into the database
                                        $startRow = 15;
                                        $endRow = count($_SESSION['previewData']);
                                        $startCol = 6;
                                        $endCol = count($_SESSION['previewData'][0]);
                                        $inserted = false; // Initialize a flag to track if at least one record is successfully inserted
                                        // false make the jump in column and rowzs
                                        // Loop through each column from G16 onward
                                        if (empty(!$startRow === 0)) {
                                            // echo "<div class='error_message'> The starting data for rows and column is missing it cannot be read the specific start is G16 for the excel.</div>";
                                        }


                         $matching_item_numbers = array_intersect($_SESSION['previewData'][$startRow], $diffDBExcel);
                         foreach ($matching_item_numbers as $item_number) {
                             for ($row = $startRow + 3; $row < $endRow; $row++) {
                                 $Boc_Qty = $_SESSION['previewData'][$row][$startCol];
                                 if (!empty($Boc_Qty)) {
                                     $Boc_Brand = $_SESSION['previewData'][$row][$startCol - 2];
                                     $Boc_Desc = $_SESSION['previewData'][$row][$startCol - 3];
                                     $Boc_Model = $_SESSION['previewData'][$row][$startCol - 4];
                                     $Boc_Type = $_SESSION['previewData'][$row][$startCol - 5];
                                     $stmt = $con->prepare('INSERT INTO boc_body (item_number, Boc_Type, Boc_Model, Boc_Desc, Boc_Brand, Boc_Qty) VALUES (?, ?, ?, ?, ?, ?)');
                                     $stmt->bind_param('ssssss', $item_number, $Boc_Type, $Boc_Model, $Boc_Desc, $Boc_Brand, $Boc_Qty);
                                     if ($stmt->execute()) {
                                         // Unset all session variables
                                         //session_unset();
                                         // Data successfully inserted into the database
                                     } else {
                                         echo "Error: " . $stmt->error;
                                     }
                                 }
                             }
                        }
                        // Move the file to the destination folder
                        $destinationFilePath = $destinationFolder . $file;
                                
    if (rename($sourceFilePath, $destinationFilePath)) {
            if (isset($_SESSION['rowData'])) {
            $query = "SELECT * FROM merchandising_task WHERE so_number LIKE '$so_num%' AND Status = '$stat'";
            $result = mysqli_query($con, $query);

            if ($result->num_rows > 0) {
                $rowIds = array();

                while ($row = $result->fetch_assoc()) {
                    if ($row['Department_Id'] == 1 && ($row['Category_Id'] == 1 || $row['Category_Id'] == 2 || $row['Category_Id'] == 3)) {//double check
                        $storedData = $_SESSION['rowData'];
                        $successMessage = 'File moved successfully to the destination folder.';
                        $file_date = date("Y-m-d H:i:s"); //for date too
                        $name_target = ($_SESSION['username']); //nasa labas na too session, include file to kaya wala too dito
                                              
                        $ID = $row['Task_Id'];
                        $so_number = $storedData[0];
                        $item_number = $row['item_number'];
                        $status = $storedData[1];
                        $end_date = $row['Status_End_Date'];
                        $date_upload = date('Y-m-d H:i:s');
                        array_push($rowIds, $ID);
                    }
                }

                // Insert only one row in the database
                $stmt = $con->prepare("INSERT INTO boc_excel(file_name, file_path, file_date, user_uploader, so_number) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param('sssss', $file, $destinationFilePath, $date_upload, $name_target, $so_number);
                $stmt->execute();

                if (!empty($rowIds)) { // prevent error on space
                       $diffDBExcel = $_SESSION['diffDBExcel'];
                    //   var_dump($diffDBExcel);
                $status_change = "contain data";
                $date_change = date("Y-m-d H:i:s");
                $rowIds = implode(',', $rowIds);
                $stmt = $con->prepare("UPDATE merchandising_task SET Status = ?, Status_Start_Date = ? WHERE Task_Id IN ({$rowIds})");
                $stmt->bind_param("ss", $status_change, $date_change);

                if ($stmt->execute()) {
                    echo "Update successfully.<br>";
                } else {
                    echo "Error: " . $stmt->error;
                }
                }
                } else {
                    echo "Error moving the file to the destination folder.";
             //       var_dump($rowIds);


                }
                } else {
                    echo SimpleXLSX::parseError();
                       }
                } else {
                echo "Error moving the file to the destination folder.";
             }




             }
//  
             }
//
//up to here first the 2nd one is for later
                      //2nd save for the second table for the boc_head

                            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                if (isset($_POST['save']) && isset($_SESSION['previewData'])) {
                            
                                    $startRow = 15; // this is G16 0->15 making it 6
                                    $endRow = count($_SESSION['previewData']);
                                    $startCol = 6; // this is the G idk why i cant not use 'G' but the number works
                                    $endCol = count($_SESSION['previewData'][0]); // Total columns in the dataset
                                    $inserted = false; // Initialize a flag to track if at least one record is successfully inserted
                                    // Get the matching item numbers between the preview data and the discrepancies array
                                    $matching_item_numbers = array_intersect($_SESSION['previewData'][$startRow], $diffDBExcel);
                                    // Initialize an index to keep track of the current column index
                                    $currentColIndex = 0;
                                    // Loop through each matching item number
                                    foreach ($matching_item_numbers as $item_number) {
                                        // Initialize sum for the values below the F3 column
                                        $sum = 0;
                                        $stat = "pending";
                                        // Loop through the subsequent rows below F3 to sum the values
                                        for ($row = $startRow + 3; $row < $endRow; $row++) {
                                            $cellValue = $_SESSION['previewData'][$row][$startCol + $currentColIndex]; // Get cell value below F3
                                            // Check if the cell value is numeric (assuming the values are numeric)
                                            if (is_numeric($cellValue)) {
                                                $sum += $cellValue; // Add the numeric value to the sum
                                            }
                                        }
                                        // Increment the current column index for the next item number
                                        $currentColIndex++;
                                        // Insert data into the database for each matching item number
                                        $stmt = $con->prepare('INSERT INTO boc_head (item_number, Boc_Total_Qty, Boc_Status) VALUES (?, ?, ?)');
                                        $stmt->bind_param('sss', $item_number, $sum, $stat);
                                        if ($stmt->execute()) {
                                            $inserted = true; // Set the flag to true if at least one record is successfully inserted
                                        } else {
                                            echo "Error: " . $stmt->error;
                                        }
                                    }
                                }
                            }
                                //this 4 bracket is for the reason of multi-dimension array
                            }
                        }
                    }
                }
                //for the change of folder location
         /*       if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    if (isset($_POST['save'])) {
                        $sourceFolder = 'temp_upload/'; // Replace with your source folder path
                        $destinationFolder = 'data_excel/'; // Replace with your destination folder path

                        // Check if the destination folder exists, if not, create it
                        if (!is_dir($destinationFolder)) {
                            if (!mkdir($destinationFolder, 0777, true)) {
                                $errorMessage = 'Failed to create the destination folder.';
                                // Handle the error accordingly
                            }
                        }
                        $files = scandir($sourceFolder);
                        foreach ($files as $file) {
                            if ($file !== '.' && $file !== '..') {
                                $sourceFilePath = $sourceFolder . $file;
                                $destinationFilePath = $destinationFolder . $file;

                                if (file_exists($sourceFilePath)) {
                                    if (rename($sourceFilePath, $destinationFilePath)) {
                                        $successMessage = 'All files moved successfully to the destination folder.';
                                    } else {
                                        $errorMessage = 'Failed to move files to the destination folder.';
                                    }
                                } else {
                                    $errorMessage = 'File not found in the source folder.';
                                }
                            }
                        }
                    } elseif (isset($_POST['remove'])) {
                        // Perform removal action if needed
                        // For example: unlink($destinationFolder . $fileName);
                        $successMessage = 'Files removed from the destination folder.';
                    }
                }  */

//dont delete this
/*
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save'])) {
        $sourceFolder = 'temp_upload/'; 
        $destinationFolder = 'data_excel/'; 

        // Check if the destination folder exists, if not, create it
        if (!is_dir($destinationFolder)) {
            if (!mkdir($destinationFolder, 0777, true)) {
                $errorMessage = 'Failed to create the destination folder.';
            }
        }
        $uploadedFiles = $_FILES['file'];
        $previewData = $_SESSION['previewData'];
        $files = scandir($sourceFolder);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                $sourceFilePath = $sourceFolder . $file;
                $isSimilar = false;
                foreach ($uploadedFiles['name'] as $key => $name) {
                    $filenameWithoutExtension = pathinfo($name, PATHINFO_FILENAME);
                    similar_text($filenameWithoutExtension, $file, $percentage);
                    if ($percentage > 80) {
                        $isSimilar = true;
                        break;
                    }
                }
                similar_text($previewData, $file, $percentage);
                if ($percentage > 80) {
                    $isSimilar = true;
                }
                // If the file is similar, move it to the destination directory
                if ($isSimilar) {
                    $destinationFilePath = $destinationFolder . $file;
                    if (file_exists($sourceFilePath)) {
                        if (rename($sourceFilePath, $destinationFilePath)) {
                            $successMessage = 'All files moved successfully to the destination folder.';
                        } else {
                            $errorMessage = 'Failed to move files to the destination folder.' . $sourceFilePath . ' - ' . $destinationFilePath;
                        }
                    } else {
                        $errorMessage = 'File not found in the source folder.';
                    }
                }
            }
        }
    } elseif (isset($_POST['remove'])) {
        // Perform removal action if needed
        // For example: unlink($destinationFolder . $fileName);
        $successMessage = 'Files removed from the destination folder.';
    }
} 

*/


                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    if (isset($_POST['remove_all'])) {
                        $targetFolder = 'temp_upload/';

                        // Check if the directory exists
                        if (is_dir($targetFolder)) {
                            // Open a directory handle
                            if ($dh = opendir($targetFolder)) {
                                // Iterate through the directory
                                while (($file = readdir($dh)) !== false) {
                                    // Ensure it's not the current directory or parent directory
                                    if ($file != '.' && $file != '..') {
                                        $filePath = $targetFolder . $file;

                                        // Check if it's a file (not a directory)
                                        if (is_file($filePath)) {
                                            // Delete the file
                                            if (unlink($filePath)) {
                                                echo 'File ' . $file . ' remove successfully.<br>';
                                            } else {
                                                echo 'Failed to delete ' . $file . '.<br>';
                                            }
                                        }
                                    }
                                }
                                // Close the directory handle
                                closedir($dh);
                            }
                        } else {
                            echo 'Directory not found.';
                        }
                    }
                }
            }
        }


      /*   if (isset($_SESSION['rowData'])) {
             $storedData = $_SESSION['rowData'];
             $var1 = $storedData[0];
             $var2 = $storedData[1];
             $var3 = $storedData[2];
             $var4 = $storedData[3];
             $var5 = $storedData[4];
             echo "<h1>Data Below will be inserted by the files</h1>";
             echo "<table>"; var_dump($var4);
             foreach ($storedData as $data) {
                 echo "<td>" . $data . "</td>";           
             }
             echo "</table>";
         } else {
             echo "<p>No stored data available.</p>";
         } */

        //
    }
    // yun meron i do need this part 
}
?>

<!--<h2>Upload Form</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="file[]" multiple accept=".xlsx, .pdf" />&nbsp;&nbsp;
        <input type="submit" name="preview" value="Preview" />
        <input type="submit" name="save" value="Save" />&nbsp;
        <input type="submit" name="upload_again" value="Remove" />
        <input type="submit" name="remove_all" value="Remove All Files" />
    </form>-->
<?php
//session_start(); // Start the session
//include("../../connection/connection.php");

function clearSessionData()
{
    if (isset($_SESSION['rowData'])) {
        unset($_SESSION['rowData']);
    }
    if (isset($_SESSION['StoredData'])) {
        unset($_SESSION['StoredData']);
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save"])) {
    clearSessionData();
   // echo "Session data cleared.";
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["clear"])) {
    clearSessionData();
    //echo "Session data cleared.";
}
?>
<form method="post" enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <input type="file" name="file[]" multiple accept=".xlsx, .pdf" />&nbsp;&nbsp;
    <input type="submit" class="preview" name="preview" value="Preview" />
    <input type="submit" class="save" name="save" value="Save" onclick="return clearSessionData();" />&nbsp;
    <!--<input type="submit" name="upload_again" value="Remove" />-->
    <input type="submit" class="remove" name="remove_all" value="Remove Files" />
    <input type="submit" class="clear" name="clear" value="Clear Selection" />
</form>


<script>
    function confirmAction() {
        if (event.submitter.name === "save") {
            return confirm("Are you sure you want to save?");
        } else if (event.submitter.name === "upload_again") {
            return confirm("Are you sure you want to remove?");
        }
        return false;
    }
</script>
<script>
/*function confirmSave() {
    // Check if there are discrepancies between Excel and Database at G16
    // Assuming $diffExcelDB and $diffDBExcel have been calculated before this point
    <?php
   // if (!empty($diffExcelDB) || !empty($diffDBExcel)) {
  //      echo 'if (!confirm("There are differences between the Excel file and the database at G16. Do you want to continue saving?")) {';
  //      echo 'return false;'; // Prevent form submission if user cancels
 //       echo '}';
  //  }
    ?>
   // return true; // Allow form submission if there are no discrepancies
} */
</script> 


<?php
//old insert
/*

   for ($currentCol = $startCol; $currentCol < $endCol; $currentCol++) {
                                            $item_number = $_SESSION['previewData'][$startRow][$currentCol];
                                            if (!empty($item_number)) {
                                                for ($row = $startRow + 3; $row < $endRow; $row++) {
                                                    $Boc_Qty = $_SESSION['previewData'][$row][$startCol];
                                                    if (!empty($Boc_Qty)) {
                                                        $Boc_Brand = $_SESSION['previewData'][$row][$startCol - 2];
                                                        $Boc_Desc = $_SESSION['previewData'][$row][$startCol - 3];
                                                        $Boc_Model = $_SESSION['previewData'][$row][$startCol - 4];
                                                        $Boc_Type = $_SESSION['previewData'][$row][$startCol - 5];
                                                        $stmt = $con->prepare('INSERT INTO boc_body (item_number, Boc_Type, Boc_Model, Boc_Desc, Boc_Brand, Boc_Qty) VALUES (?, ?, ?, ?, ?, ?)');
                                                        $stmt->bind_param('ssssss', $item_number, $Boc_Type, $Boc_Model, $Boc_Desc,  $Boc_Brand, $Boc_Qty);
                                                        if ($stmt->execute()) {
                                                            // Unset all session variables
                                                            //session_unset();
                                                            // Data successfully inserted into the database
                                                        } else {
                                                            echo "Error: " . $stmt->error;
                                                        }

                                                    }
                                                }
                                            }*/


 //old insert 2 for boc head
 /*if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                    if (isset($_POST['save']) && isset($_SESSION['previewData'])) {

                                        $startRow = 15; // this is G16 0->15 making it 6
                                        $endRow = count($_SESSION['previewData']);
                                        $startCol = 6; // this is the G idk why i cant not use 'G' but the number works
                                        $endCol = count($_SESSION['previewData'][0]); // Total columns in the dataset
                                        $inserted = false; // Initialize a flag to track if at least one record is successfully inserted

                                        // Loop through each column from F3 onward
                                        for ($currentCol = $startCol; $currentCol < $endCol; $currentCol++) {
                                            $item_number = $_SESSION['previewData'][$startRow][$currentCol]; // Get the item from current column and F3 row
                                            // Check if the key exists in the array before accessing it
                                            if (!empty($item_number)) {
                                                // Initialize sum for the values below the F3 column
                                                $sum = 0;
                                                $stat = "pending";
                                                // Loop through the subsequent rows below F3 to sum the values
                                                for ($row = $startRow + 3; $row < $endRow; $row++) {
                                                    $cellValue = $_SESSION['previewData'][$row][$currentCol]; // Get cell value below F3
                                                    // Check if the cell value is numeric (assuming the values are numeric)
                                                    if (is_numeric($cellValue)) {
                                                        $sum += $cellValue; // Add the numeric value to the sum
                                                    }
                                                }
                                                // Insert data into the database for each column starting from F3
                                                $stmt = $con->prepare('INSERT INTO boc_head (item_number, Boc_Total_Qty, Boc_Status) VALUES (?, ?, ?)');
                                                $stmt->bind_param('sss', $item_number, $sum, $stat);

                                                if ($stmt->execute()) {
                                                    $inserted = true; // Set the flag to true if at least one record is successfully inserted
                                                } else {
                                                    echo "Error: " . $stmt->error;
                                                }
                                            } else {
                                                // Handle the case when the key (item) is not present in the array
                                                // echo "The starting data for rows and column is missing it cannot be read the specific start is G16, column $currentCol and row $startRow.";
                                            }
                                        }
                                    }
                                }*/                                           

 ?>