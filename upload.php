<?php

$targetFolder = "uploads/";

$fileName = basename($_FILES["photo"]["name"]);
$targetFile = $targetFolder . $fileName;

if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
    echo "Photo uploaded successfully.<br>";
    echo "<a href='index.php'>Go Back</a>";
} else {
    echo "Upload failed.";
}

?>
