<?php
include '../config/koneksi.php';
$id = (int)$_GET['id'];
mysqli_query($koneksi, "DELETE FROM reviews WHERE review_id='$id'");
header("Location: index.php");
exit;
?>