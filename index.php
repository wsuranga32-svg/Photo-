<!DOCTYPE html>
<html>
<head>
    <title>Photo Upload Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Photo Upload</h2>

<form action="upload.php" method="post" enctype="multipart/form-data">
    <input type="file" name="photo" required>
    <br><br>
    <button type="submit">Upload Photo</button>
</form>

<br>
<a href="downloads.php">Download Photos</a>

</body>
</html>
