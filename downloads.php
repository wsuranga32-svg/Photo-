<!DOCTYPE html>
<html>
<head>
    <title>Download Photos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Download Photos</h2>

<?php
$folder = "uploads/";
$files = scandir($folder);

foreach ($files as $file) {
    if ($file != "." && $file != "..") {
        echo "<a href='$folder$file' download>$file</a><br>";
    }
}
?>

<br>
<a href="index.php">Back to Upload</a>

</body>
</html>
