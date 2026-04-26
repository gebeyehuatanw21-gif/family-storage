<?php
include "db.php";
$user=$_SESSION['user_id'];

$data=mysqli_query($conn,"SELECT * FROM uploads WHERE user_id='$user' AND filetype='file'");
?>

<h2>Documents / Files</h2>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<p>
<a href="uploads/<?php echo $row['filename']; ?>" download>
<?php echo $row['filename']; ?>
</a>
</p>
<?php } ?>