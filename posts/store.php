<?php
include "../config/database.php";

$judul = $_POST['judul'];
$category_id = $_POST['category_id'];
$isi = $_POST['isi'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp,"upload/".$gambar);

mysqli_query($conn,"
INSERT INTO posts(category_id,judul,isi,gambar)
VALUES('$category_id','$judul','$isi','$gambar')
");

header("Location: index.php");