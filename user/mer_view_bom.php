<?php
if (isset($_GET['filename'])) {
  $file = $_GET['filename'];
  $loc = 'bom_mer_files/';
  $filepath = $loc . $file;

  // Determine the file type
  $file_parts = explode('.', $file);
  $extension = strtolower(array_pop($file_parts));

  switch ($extension) {
    case 'pdf':
      // PDF file
      header('Content-Type: application/pdf');
      header('Content-Disposition: inline; filename="' . $file . '"');
      @readfile($filepath);
      break;
    case 'xls':
    case 'xlsx':
      // Excel file
      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: inline; filename="' . $file . '"');
      header('Content-Transfer-Encoding: Binary');
      header('Accept-Ranges: bytes');
      @readfile($filepath);
      break;
    default:
      // Unsupported file type
      echo "Unsupported file type: {$extension}";
  }
}
?>
