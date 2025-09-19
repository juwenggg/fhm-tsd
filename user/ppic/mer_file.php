<?php
if (isset($_GET['filename'])) {
  $file = $_GET['filename'];
  $loc1 = '../boc_mer_files/';
  $loc2 = '../bom_mer_files/';
  $filepath1 = $loc1 . $file;
  $filepath2 = $loc2 . $file;

  if (file_exists($filepath1)) {
    $filepath = $filepath1;
  } elseif (file_exists($filepath2)) {
    $filepath = $filepath2;
  } else {
    echo "File not found in either location";
    exit;
  }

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
      header('Content-Disposition: inline; filename="'. $file. '"');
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