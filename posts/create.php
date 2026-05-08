<?php
include "../admin/auth.php";
include "../config/database.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Artikel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Tambah Artikel</h2>

<form action="store.php"
method="POST"
enctype="multipart/form-data">

<input type="text"
name="judul"
class="form-control mb-3"
placeholder="Judul">

<select name="category_id"
class="form-control mb-3">

<option>Pilih Kategori</option>

<?php
$kategori = mysqli_query($conn,"
SELECT * FROM categories
");

while($k=mysqli_fetch_array($kategori)):
?>

<option value="<?php echo $k['id']; ?>">
<?php echo $k['nama_kategori']; ?>
</option>

<?php endwhile; ?>

</select>

<textarea name="isi"
class="form-control mb-3"
rows="5"></textarea>

<input type="file"
name="gambar"
class="form-control mb-3">

<button class="btn btn-dark">
Simpan
</button>

</form>

</div>

</body>
</html>