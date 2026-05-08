<?php
include "config/database.php";
include "layout/header.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT posts.*, categories.nama_kategori
FROM posts
LEFT JOIN categories
ON posts.category_id = categories.id
WHERE posts.id='$id'
");

$d = mysqli_fetch_array($data);
?>

<div class="card shadow">

<img src="posts/upload/<?php echo $d['gambar']; ?>"
class="img-fluid">

<div class="card-body">

<h1><?php echo $d['judul']; ?></h1>

<p>
Kategori:
<?php echo $d['nama_kategori']; ?>
</p>

<hr>

<p><?php echo $d['isi']; ?></p>

</div>
</div>

<?php include "layout/footer.php"; ?>