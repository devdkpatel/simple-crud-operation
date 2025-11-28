
<?php
function uploadFile( $inputName, $prefix ) {
  $targetDir = "uploads/";
  $fileExtension = pathinfo( $_FILES[ $inputName ][ "name" ], PATHINFO_EXTENSION );
  $newFileName = $prefix . '_' . time() . '.' . $fileExtension;
  $targetFile = $targetDir . $newFileName;
  move_uploaded_file($_FILES[$inputName]["tmp_name"], $targetFile);
  return $targetFile;
}
function uploadFile1($inputName, $prefix) {
    $targetDir = "uploads/";
    $imageName = basename($inputName);
    $fileExtension = pathinfo($imageName, PATHINFO_EXTENSION);
    $newFileName = $prefix . '_' . time() . '.' . $fileExtension;
    $targetFile = $targetDir . $newFileName;
    if (file_put_contents($targetFile, file_get_contents($inputName))) {
        return $targetFile;
    } else {
        return false;
    }
}
?>