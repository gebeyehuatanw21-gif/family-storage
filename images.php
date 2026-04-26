<?php
include "db.php";
$user=$_SESSION['user_id'];

$data=mysqli_query($conn,"SELECT * FROM uploads WHERE user_id='$user' AND filetype='image'");
?>

<h2>Images</h2>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<img src="uploads/<?php echo $row['filename']; ?>" width="200">
<p><?php echo $row['filename']; ?></p>
<?php } ?>