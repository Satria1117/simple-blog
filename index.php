<?php
include "config/database.php";
include "layout/header.php";

$data = mysqli_query($conn,"
SELECT posts.*, categories.nama_kategori
FROM posts
LEFT JOIN categories
ON posts.category_id = categories.id
ORDER BY posts.id DESC
");
?>

<div class="row">

<?php while($d = mysqli_fetch_array($data)) : ?>

<div class="col-md-4 mb-4">

<div class="card shadow">

<img src="posts/upload/<?php echo $d['gambar']; ?>">

<div class="card-body">

<h5><?php echo $d['judul']; ?></h5>

<p>
Kategori:
<?php echo $d['nama_kategori']; ?>
</p>

<a href="post.php?id=<?php echo $d['id']; ?>"
class="btn btn-dark">
Baca
</a>

</div>
</div>
</div>

<?php endwhile; ?>

</div>

<?php include "layout/footer.php"; ?>