<?php
include "../config/database.php";

$nama = $_POST['nama_kategori'];

mysqli_query($conn,"
INSERT INTO categories(nama_kategori)
VALUES('$nama')
");

header("Location: index.php");