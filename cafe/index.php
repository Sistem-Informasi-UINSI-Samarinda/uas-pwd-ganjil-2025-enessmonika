<?php
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/meta.php';
?>

<h2 class="page-title">Manage Cafes</h2>

<div class="card">
  <a href="tambahcafe.php" class="btn">+ Tambah Cafe</a>
</div>

<div class="card">
<table class="table">
  <thead>
    <tr>
      <th>Foto</th>
      <th>Nama</th>
      <th>Rating</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $q = mysqli_query($koneksi, "SELECT * FROM cafes ORDER BY cafe_id DESC");
    while($r = mysqli_fetch_assoc($q)){ ?>
      <tr>
        <td>
          <?php if(!empty($r['gambar_cafe'])) { ?>
              <img src="../uploads/<?= $r['gambar_cafe'] ?>" class="thumb" width="300">
          <?php } else { ?>
              <img src="/assets/css/placeholder.png" class="thumb" width="300">
          <?php } ?>
        </td>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= rtrim(rtrim(number_format((float)$r['rating'], 2), '0'), '.') ?></td>
        <td><?= htmlspecialchars($r['price_range']) ?></td>
        <td>
      <a class="btn" href="editcafe.php?id=<?= $r['cafe_id'] ?>">Edit</a>
      <a class="btn btn-danger"
      href="hapuscafe.php?id=<?= $r['cafe_id'] ?>"
      onclick="return confirm('Yakin ingin menghapus cafe ini beserta semua fotonya?')">Hapus</a>
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>
</div>

<?php include '../includes/footer.php'; ?>
