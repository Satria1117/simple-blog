<?php
include "../admin/auth.php";
include "../config/database.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Kategori</h2>

<form action="store.php" method="POST">

<input type="text"
name="nama_kategori"
class="form-control mb-3"
placeholder="Nama kategori">

<button class="btn btn-dark">
Tambah
</button>

</form>

<hr>

<?php
$data = mysqli_query($conn,"
SELECT * FROM categories
");

while($d=mysqli_fetch_array($data)) :
?>

<div class="d-flex justify-content-between border p-2 mb-2">

<?php echo $d['nama_kategori']; ?>

<a href="delete.php?id=<?php echo $d['id']; ?>"
class="btn btn-danger btn-sm">
Hapus
</a>

</div>

<?php endwhile; ?>

</div>

</body>
</html>