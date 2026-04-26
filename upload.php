<?php
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$msg="";

if(isset($_POST['upload'])){

$file = $_FILES['file']['name'];
$tmp = $_FILES['file']['tmp_name'];
$size = round($_FILES['file']['size']/1024/1024,2)." MB";

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

if(in_array($ext,['jpg','jpeg','png','gif'])){
$type="image";
}
elseif(in_array($ext,['mp4','avi','mkv'])){
$type="video";
}
else{
$type="file";
}

move_uploaded_file($tmp,"uploads/".$file);

$user_id=$_SESSION['user_id'];

mysqli_query($conn,"INSERT INTO uploads(user_id,filename,filetype,filesize)
VALUES('$user_id','$file','$type','$size')");

$msg="File uploaded successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-center">
<h2>Upload New File</h2>
<p><?php echo $msg; ?></p>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="file" required>
<button type="submit" name="upload">Upload</button>
</form>

<a href="dashboard.php">Back Dashboard</a>
</div>

</body>
</html>