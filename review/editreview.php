<?php
include '../config/koneksi.php';
include '../includes/header.php';

// Pastikan ID dikirim
if (!isset($_GET['id'])) {
    die("ID review tidak ditemukan.");
}

$id = intval($_GET['id']);

// Ambil data review lama
$ambil = mysqli_query($koneksi, "SELECT * FROM reviews WHERE review_id = $id");
$review = mysqli_fetch_assoc($ambil);

if (!$review) {
    die("Review tidak ditemukan.");
}
?>

<h2 class="page-title">Edit Review</h2>

<div class="card">
  <form method="post">

    <div class="form-group">
      <label>Nama Reviewer</label>
      <input type="text" name="reviewer" value="<?= htmlspecialchars($review['reviewer']) ?>" required>
    </div>

    <div class="form-group">
      <label>Pros (Kelebihan)</label>
      <textarea name="pros" required><?= htmlspecialchars($review['pros']) ?></textarea>
    </div>

    <div class="form-group">
      <label>Cons (Kekurangan)</label>
      <textarea name="cons" required><?= htmlspecialchars($review['cons']) ?></textarea>
    </div>

    <div class="form-group">
      <label>Rating (0 - 10)</label>
      <input type="number" step="0.01" min="0" max="10" name="rating"
             value="<?= $review['rating'] ?>" required>
    </div>

    <button name="update" class="btn">Update Review</button>
  </form>
</div>

<?php
if (isset($_POST['update'])) {

    $reviewer = mysqli_real_escape_string($koneksi, $_POST['reviewer']);
    $pros     = mysqli_real_escape_string($koneksi, $_POST['pros']);
    $cons     = mysqli_real_escape_string($koneksi, $_POST['cons']);
    $rating   = floatval($_POST['rating']);

    $sql = "UPDATE reviews SET
                reviewer='$reviewer',
                pros='$pros',
                cons='$cons',
                rating='$rating'
            WHERE review_id = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>
                alert('Review berhasil diperbarui!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal update: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<?php include '../includes/footer.php'; ?>
