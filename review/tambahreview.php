<?php
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/meta.php';

$cafe = isset($_GET['cafe']) ? (int)$_GET['cafe'] : 0;
?>

<h2 class="page-title">Tambah Review</h2>

<div class="card-form">
  <form method="post">

    <div class="form-group">
      <label>Pilih Caffe</label>
      <select name="cafe_id" required>
        <option value="">-- Pilih Caffe --</option>

        <?php 
        $c = mysqli_query($koneksi, "SELECT cafe_id, name FROM cafes ORDER BY name");
        while($row = mysqli_fetch_assoc($c)){
          $selected = ($cafe == $row['cafe_id']) ? "selected" : "";
          echo "<option value='{$row['cafe_id']}' $selected>".htmlspecialchars($row['name'])."</option>";
        }
        ?>

      </select>
    </div>

    <div class="form-group">
      <label>Reviewer</label>
      <input type="text" name="reviewer" required>
    </div>

    <div class="form-group">
      <label>Pros (Kelebihan)</label>
      <textarea name="pros" required></textarea>
    </div>

    <div class="form-group">
      <label>Cons (Kekurangan)</label>
      <textarea name="cons" required></textarea>
    </div>

    <div class="form-group">
      <label>Rating</label>
      <input type="number" step="0.01" min="0" max="10" name="rating" required>
    </div>
    <button name="save" class="btn">Simpan</button>
  </form>
</div>

<?php
if (isset($_POST['save'])) {
    $cafe_id  = intval($_POST['cafe_id']);
    $reviewer = mysqli_real_escape_string($koneksi, $_POST['reviewer']);
    $pros     = mysqli_real_escape_string($koneksi, $_POST['pros']);
    $cons     = mysqli_real_escape_string($koneksi, $_POST['cons']);
    $rating   = floatval($_POST['rating']);

    $sql = "INSERT INTO reviews (cafe_id, reviewer, pros, cons, rating)
            VALUES ('$cafe_id', '$reviewer', '$pros', '$cons', '$rating')";

    mysqli_query($koneksi, $sql);

    echo "<script>window.location='index.php';</script>";
}
?>

<?php include '../includes/footer.php'; ?>
