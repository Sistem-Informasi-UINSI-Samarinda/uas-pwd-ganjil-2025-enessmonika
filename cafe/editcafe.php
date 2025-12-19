<?php
include '../config/koneksi.php';
include '../includes/header.php';

// cek id
if (!isset($_GET['id'])) {
    die("ID cafe tidak ditemukan");
}

$id = (int)$_GET['id'];

// ambil data cafe lama
$ambil = mysqli_query($koneksi, "SELECT * FROM cafes WHERE cafe_id=$id");
$row = mysqli_fetch_assoc($ambil);

if (!$row) {
    die("Data cafe tidak ditemukan");
}
?>

<h2 class="page-title">Edit Cafe</h2>

<div class="card">
  <form method="post" enctype="multipart/form-data">

    <div class="form-group">
      <label>Nama Cafe</label>
      <input type="text" name="name"
             value="<?= htmlspecialchars($row['name']) ?>" required>
    </div>

    <div class="form-group">
      <label>Alamat</label>
      <input type="text" name="address"
             value="<?= htmlspecialchars($row['address']) ?>">
    </div>

    <div class="form-group">
      <label>Lokasi</label>
      <textarea name="location"><?= htmlspecialchars($row['location']) ?></textarea>
    </div>

    <div class="form-group">
      <label>Deskripsi</label>
      <textarea name="description"><?= htmlspecialchars($row['description']) ?></textarea>
    </div>

    <div class="form-group">
      <label>Rating (0 - 10)</label>
      <input type="number" name="rating" step="0.1" min="0" max="10"
             value="<?= $row['rating'] ?>">
    </div>

    <div class="form-group">
      <label>Harga</label>
      <input type="text" name="price_range"
             value="<?= htmlspecialchars($row['price_range']) ?>">
    </div>

    <div class="form-group">
      <label>Gambar Cafe (Opsional)</label>
      <input type="file" name="foto">
      <?php if (!empty($row['gambar_cafe'])) { ?>
        <img src="../uploads/<?= $row['gambar_cafe'] ?>"
             style="max-width:180px;margin-top:10px">
      <?php } ?>
    </div>

    <button type="submit" name="update" class="btn">Update Cafe</button>
  </form>
</div>

<?php
if (isset($_POST['update'])) {

    $name   = mysqli_real_escape_string($koneksi, $_POST['name']);
    $addr   = mysqli_real_escape_string($koneksi, $_POST['address']);
    $loc    = mysqli_real_escape_string($koneksi, $_POST['location']);
    $desc   = mysqli_real_escape_string($koneksi, $_POST['description']);
    $rating = (float)$_POST['rating'];
    $price  = mysqli_real_escape_string($koneksi, $_POST['price_range']);

    // default gambar lama
    $gambar = $row['gambar_cafe'];

    // upload baru jika ada
    if (!empty($_FILES['foto']['name'])) {
        $fn = uniqid() . '_' . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/' . $fn);
        $gambar = $fn;
    }

    $update = "
      UPDATE cafes SET
        name='$name',
        address='$addr',
        location='$loc',
        description='$desc',
        rating='$rating',
        price_range='$price',
        gambar_cafe='$gambar'
      WHERE cafe_id=$id
    ";

    if (mysqli_query($koneksi, $update)) {
        echo "<script>
                alert('Cafe berhasil diperbarui!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal update');</script>";
    }
}
?>

<?php include '../includes/footer.php'; ?>
