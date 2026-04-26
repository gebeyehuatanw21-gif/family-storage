<?php
include "db.php";
$user=$_SESSION['user_id'];

$data=mysqli_query($conn,"SELECT * FROM uploads WHERE user_id='$user' AND filetype='video'");
?>

<h2>Videos</h2>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<video width="300" controls>
<source src="uploads/<?php echo $row['filename']; ?>">
</video>
<p><?php echo $row['filename']; ?></p>
<?php } ?>