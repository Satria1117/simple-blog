<?php
include "../admin/auth.php";
include "../config/database.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Artikel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Data Artikel</h2>

<a href="create.php"
class="btn btn-dark mb-3">
Tambah Artikel
</a>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Judul</th>
<th>Aksi</th>
</tr>

<?php
$no=1;

$data = mysqli_query($conn,"
SELECT * FROM posts
ORDER BY id DESC
");

while($d=mysqli_fetch_array($data)) :
?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $d['judul']; ?></td>

<td>

<a href="edit.php?id=<?php echo $d['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete.php?id=<?php echo $d['id']; ?>"
class="btn btn-danger btn-sm">
Hapus
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>