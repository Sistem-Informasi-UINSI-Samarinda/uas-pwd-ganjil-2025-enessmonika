<?php
include '../config/koneksi.php';
include '../includes/header.php';

// WAJIB: cafe_id dikirim dari URL
$cafe_id = isset($_GET['cafe']) ? (int)$_GET['cafe'] : 0;
if ($cafe_id == 0) {
    die("Cafe tidak dipilih.");
}
?>

<h2 class="page-title">Upload Foto Cafe</h2>

<div class="card">
  <form method="post" enctype="multipart/form-data">

    <div class="form-group">
      <label>Pilih Foto</label>
      <input type="file" name="photo[]" multiple required>
    </div>

    <button name="upload" class="btn">Upload</button>
  </form>
</div>

<?php
if (isset($_POST['upload'])) {

    foreach ($_FILES['photo']['tmp_name'] as $i => $tmp) {

        if ($_FILES['photo']['error'][$i] === 0) {
            $name = time().'_'.$i.'_'.basename($_FILES['photo']['name'][$i]);
            move_uploaded_file($tmp, "../uploads/".$name);

            mysqli_query($koneksi, "
                INSERT INTO cafe_photos (cafe_id, photo, created_at)
                VALUES ('$cafe_id', '$name', NOW())
            ");
        }
    }

    echo "<script>alert('Foto berhasil diupload'); window.location='index.php';</script>";
}
?>

<?php include '../includes/footer.php'; ?>
