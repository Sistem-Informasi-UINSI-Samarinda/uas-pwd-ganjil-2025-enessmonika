<?php
include '../config/koneksi.php';
$id = (int)$_GET['id'];

// optionally delete files for that cafe's photos
$photos = mysqli_query($koneksi, "SELECT filename FROM photos WHERE cafe_id='$id'");
{
  $path = '../uploads/'.$p['gambar_cafe'];
  if(file_exists($path)) @unlink($path);
}

// delete records (photos cascade)
mysqli_query($koneksi, "DELETE FROM cafes WHERE cafe_id='$id'");

header("Location: index.php");
exit;
?> 