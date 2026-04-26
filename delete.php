<?php
include "db.php";

$id=$_GET['id'];

$get=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM uploads WHERE id='$id'"));

unlink("uploads/".$get['filename']);

mysqli_query($conn,"DELETE FROM uploads WHERE id='$id'");

header("Location: dashboard.php");
?>