<?php
include 'config/koneksi.php';
include 'includes/meta.php';
include 'includes/header.php';
?>
<!-- ========== BANNER DASHBOARD ========== -->
<div class="dashboard-banner">
    <div class="banner-content">
        <h1>Caffe Notes ☕</h1>
        <p>Cerita Caffé dalam Setiap Catatan, Tempat Rasa, Suasana, dan Kenangan Bertemu</p>
    </div>
</div>
<!-- ========== DASHBOARD ========== -->
<div class="dashboard-cards">

    <div class="dash-card">
        <div class="dash-icon">☕</div>
        <h3>Kelola Caffe</h3>
        <p>Kelola data caffe beserta informasi dan harga.</p>
        <a href="cafe/index.php" class="dash-btn">Lihat</a>
    </div>

    <div class="dash-card">
        <div class="dash-icon">📷</div>
        <h3>Kelola Photos</h3>
        <p>Tambah dan atur galeri foto setiap caffe.</p>
        <a href="fotocafe/index.php" class="dash-btn">Kelola</a>
    </div>

    <div class="dash-card">
        <div class="dash-icon">📝</div>
        <h3>Kelola Reviews</h3>
        <p>Kelola review dan penilaian caffe.</p>
        <a href="review/index.php" class="dash-btn">Lihat</a>
    </div>

</div>
<?php include 'includes/footer.php'; ?>