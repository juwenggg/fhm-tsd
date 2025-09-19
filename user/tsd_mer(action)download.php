<?php
if (isset($_GET['file'])) {
    $filePath = $_GET['file'];
    $fileName = $_GET['file'];
    // Check if the file exists and is readable
    if (file_exists($filePath) && is_readable($filePath)) {
        // Set appropriate headers for the file download
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($filePath));
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        ob_clean();
        flush();
        readfile($filePath);
        exit;
    } else {
        echo 'File not found or inaccessible.'; //. $filePath . $fileName; 
    }
} else {
    echo 'Invalid file request.';
}
?>


<?php /*<?php
if (isset($_GET['file'])) {
    $filePath = $_GET['file'];

    // Check if the file exists and is readable
    if (file_exists($filePath) && is_readable($filePath)) {
        // Set appropriate headers for the file download
        $fileName = basename($filePath);
        $fileSize = filesize($filePath);
        $fileExtension = strtolower(substr(strrchr($fileName, "."), 1));

        switch ($fileExtension) {
            case "pdf": $ctype="application/pdf"; break;
            case "exe": $ctype="application/octet-stream"; break;
            case "zip": $ctype="application/zip"; break;
            case "mp3": $ctype="audio/mpeg"; break;
            case "pdf": $ctype="application/pdf"; break;
            case "xls": $ctype="application/vnd.ms-excel"; break;
            case "ppt": $ctype="application/vnd.ms-powerpoint"; break;
            case "doc": $ctype="application/msword"; break;
            case "gif": $ctype="image/gif"; break;
            case "png": $ctype="image/png"; break;
            case "jpeg":
            case "jpg": $ctype="image/jpg"; break;
            default: $ctype="application/force-download";
        }

        header("Pragma: public"); 
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Cache-Control: private",false); 
        header("Content-Type: $ctype");
        header("Content-Disposition: attachment; filename=\"".basename($filePath)."\";");
        header("Content-Transfer-Encoding: binary");
        header("Content-Length: ".$fileSize);
        ob_clean();
        flush();
        readfile($filePath);
        exit;
    } else {
        echo 'File not found or inaccessible.';
    }
} else {
    echo 'Invalid file request.';
}
?> */?>