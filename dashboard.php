<?php
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM uploads WHERE user_id='$user_id'"))['total'];

$images = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM uploads WHERE user_id='$user_id' AND filetype='image'"))['total'];

$videos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM uploads WHERE user_id='$user_id' AND filetype='video'"))['total'];

$files = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM uploads WHERE user_id='$user_id' AND filetype='file'"))['total'];

$recent = mysqli_query($conn,"SELECT * FROM uploads WHERE user_id='$user_id' ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
<h2>Family Cloud</h2>
<a href="dashboard.php">Dashboard</a>
<a href="images.php">Images</a>
<a href="videos.php">Videos</a>
<a href="files.php">Files</a>
<a href="upload.php">Upload</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h1>Welcome <?php echo $_SESSION['fullname']; ?></h1>

<div class="cards">
<div class="card">Total Files<br><?php echo $total; ?></div>
<div class="card">Images<br><?php echo $images; ?></div>
<div class="card">Videos<br><?php echo $videos; ?></div>
<div class="card">Documents<br><?php echo $files; ?></div>
</div>

<h2>Recent Uploads</h2>

<table>
<tr>
<th>Name</th>
<th>Type</th>
<th>Size</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($recent)){ ?>
<tr>
<td><?php echo $row['filename']; ?></td>
<td><?php echo $row['filetype']; ?></td>
<td><?php echo $row['filesize']; ?></td>
<td><?php echo $row['uploaded_at']; ?></td>
<td><a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a></td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>