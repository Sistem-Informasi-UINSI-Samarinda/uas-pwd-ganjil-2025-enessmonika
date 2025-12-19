<?php
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/meta.php';

// ambil semua cafe
$cafes = mysqli_query($koneksi, "
    SELECT cafe_id, name, gambar_cafe 
    FROM cafes
");
?>

<h2 class="page-title">Jejak Visual Caffé</h2>

<div class="gallery-container">

<?php while ($cafe = mysqli_fetch_assoc($cafes)) { ?>

<?php
// AMBIL FOTO GALERI
$photos = mysqli_query($koneksi, "
    SELECT photo 
    FROM cafe_photos 
    WHERE cafe_id = {$cafe['cafe_id']}
    LIMIT 4
");

// jika TIDAK ADA foto sama sekali → skip cafe
if (
    mysqli_num_rows($photos) == 0 &&
    empty($cafe['gambar_cafe'])
) {
    continue;
}
?>

<div class="gallery-card">

    <h4><?= htmlspecialchars($cafe['name']) ?></h4>

    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;">

        <!-- FOTO UTAMA (dari tambahcafe.php) -->
        <?php if (!empty($cafe['gambar_cafe'])) { ?>
            <img
              src="../uploads/<?= htmlspecialchars($cafe['gambar_cafe']) ?>"
              style="width:100%;height:130px;object-fit:cover;border-radius:8px">
        <?php } ?>

        <!-- FOTO TAMBAHAN (dari cafe_photos) -->
        <?php while ($p = mysqli_fetch_assoc($photos)) { ?>
            <img
              src="../uploads/<?= htmlspecialchars($p['photo']) ?>"
              style="width:100%;height:130px;object-fit:cover;border-radius:8px">
        <?php } ?>

    </div>

    <a href="tambahfoto.php?cafe=<?= $cafe['cafe_id'] ?>" class="btn" style="margin-top:8px">
        + Tambah Foto
    </a>

</div>

<?php } ?>

</div>

<?php include '../includes/footer.php'; ?>
