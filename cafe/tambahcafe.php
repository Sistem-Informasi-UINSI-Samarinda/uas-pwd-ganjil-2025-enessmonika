<?php

include '../includes/header.php';
include '../includes/meta.php';
include '../config/koneksi.php';
?>

<h2 class="page-title">Tambah Caffe</h2>

<section class="card-form">

    <form action="" method="POST" enctype="multipart/form-data">

        <label>Nama Cafe</label><br>
        <input type="text" name="name" placeholder="Masukkan nama cafe" required>
        <br><br>

        <label>Address (Alamat)</label><br>
        <textarea name="address" rows="3" cols="60" placeholder="Alamat cafe" required></textarea>
        <br><br>

        <label>Location (Lokasi)</label><br>
        <input type="text" name="location" placeholder="Lokasi cafe" required>
        <br><br>

        <label>Description</label><br>
        <textarea name="description" rows="5" cols="60" placeholder="Deskripsi cafe"></textarea>
        <br><br>

        <label>Rating</label><br>
        <input type="number" name="rating"  step="0.01" min="1" max="10" placeholder="0 - 10">
        <br><br>

        <label>Price Range</label><br>
        <input type="text" name="price_range" placeholder="Contoh: Rp20.000 - Rp100.000">
        <br><br>

        <label>Gambar Cafe (Opsional)</label><br>
        <input type="file" name="gambar_cafe">
        <br><br>

        <button type="submit" name="simpan">Simpan Cafe</button>

    </form>

</section>

<?php
if (isset($_POST['simpan'])) {

    $name         = $_POST['name'];
    $address      = $_POST['address'];
    $location     = $_POST['location'];
    $description  = $_POST['description'];
    $rating       = $_POST['rating'];
    $price_range  = $_POST['price_range'];

    // Upload gambar
    $gambar = $_FILES['gambar_cafe']['name'];
    $temp   = $_FILES['gambar_cafe']['tmp_name'];
    $folder = '../uploads/';

    $nama_file = "";

    if (!empty($gambar)) {
        $nama_file = uniqid() . "_" . $gambar;
        move_uploaded_file($temp, $folder . $nama_file);
    }

    $query = "
        INSERT INTO cafes (name, address, location, description, rating, price_range, gambar_cafe, created_at)
        VALUES ('$name', '$address', '$location', '$description', '$rating', '$price_range', '$nama_file', NOW())
    ";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Cafe berhasil ditambahkan!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Database error: " . mysqli_error($koneksi);
    }
}
?>

<?php include '../includes/footer.php'; ?>
