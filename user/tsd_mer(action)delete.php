<?php
  session_start();
  include("../connection/connection.php");
   include("include/cookie.php");
if (isset($_GET['file'])) {
    $filePath = $_GET['file'];

    // Perform necessary checks for the file path to prevent unauthorized deletion and ensure security
    // For example, verify user authentication, validate file path format, etc.

    // Check if the file exists before attempting deletion
    if (file_exists($filePath)) {
        // Perform additional checks, such as user authentication/authorization, before deleting
        // Here, you can add more security checks before allowing the file deletion
        
        // Attempt to delete the file from the file system
        if (unlink($filePath)) {
            // File deleted successfully from the file system

            // Delete file entry from the database
            $stmt = $con->prepare("DELETE FROM boc_excel WHERE file_path = ?");
            $stmt->bind_param('s', $filePath);
            if ($stmt->execute()) {
                // File entry deleted from the database
                echo "<center>File deleted successfully.</center>";
                 header( "refresh:0;url=tsd_mer_download.php" );
            } else {
                echo "Error: Unable to delete file entry from the database.";
            }
        } else {
            echo "Error: Unable to delete the file from the file system.";
        }
    } else {
        echo "Error: File not found.";
    }
} else {
    echo "Error: No file specified for deletion.";
}



$con->close();

 ?>