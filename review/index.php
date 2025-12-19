<?php
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/meta.php';

$cafe = isset($_GET['cafe']) ? (int)$_GET['cafe'] : 0;

$sql = "SELECT r.*, c.name
        FROM reviews r
        LEFT JOIN cafes c ON c.cafe_id = r.cafe_id";

if ($cafe > 0) {
    $sql .= " WHERE r.cafe_id = $cafe";
}

$sql .= " ORDER BY r.review_id DESC";

$reviews = mysqli_query($koneksi, $sql);
?>
<div class="card">
  <a href="tambahreview.php" class="btn">+ Tambah Review</a>
</div>

<div class="card">
  <table class="table">
    <thead>
      <tr>
        <th>Caffe</th>
        <th>Reviewer</th>
        <th>Pros</th>
        <th>Cons</th>
        <th>Rating</th>
        <th>Waktu</th>
        <th>Aksi</th>
      </tr>
    </thead>

    <tbody>
      <?php while($row = mysqli_fetch_assoc($reviews)) { ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['reviewer']) ?></td>
        <td><?= nl2br(htmlspecialchars($row['pros'])) ?></td>
        <td><?= nl2br(htmlspecialchars($row['cons'])) ?></td>
        <td><?= rtrim(rtrim(number_format($row['rating'], 2), '0'), '.') ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
    <a href="editreview.php?id=<?= $row['review_id'] ?>" class="btn btn-warning">Edit</a>
    <a href="hapusreview.php?id=<?= $row['review_id'] ?>"
    class="btn btn-danger"
    onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>

        </td>
      </tr>
      <?php } ?>
    </tbody>

  </table>
</div>

<?php include '../includes/footer.php'; ?>
