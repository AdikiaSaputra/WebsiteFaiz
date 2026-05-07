<?php
include 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header("location:index.php"); exit();
}

$q = mysqli_query($konek, "SELECT * FROM games WHERE id='$id' LIMIT 1");
$data = mysqli_fetch_assoc($q);
if (!$data) {
  header("location:index.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($data['judul']) ?> — GAMEREV</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">GAMEREV</a>
    <div class="ms-auto d-flex gap-3 align-items-center">
      <a class="nav-link" href="index.php">Home</a>
      <a class="btn-nav" href="login.php">Admin</a>
    </div>
  </div>
</nav>

<section class="section-main">
  <div class="container">

    <div class="detail-header">
      <a class="btn-sec" href="index.php">← Kembali</a>
      <div class="detail-title-wrap">
        <h2 class="detail-title"><?= htmlspecialchars($data['judul']) ?></h2>
        <div class="detail-meta">
          <span class="genre-tag"><?= htmlspecialchars($data['genre']) ?></span>
          <span class="detail-dev"><?= htmlspecialchars($data['developer']) ?></span>
        </div>
      </div>

      <div class="detail-score">
        <div class="rating-score"><?= (int)$data['rating'] ?></div>
        <div class="score-max">/100</div>
        <?php if((int)$data['rating'] > 80): ?>
          <span class="badge-bagus mt-2">⭐ Rating Bagus</span>
        <?php else: ?>
          <span class="badge-biasa mt-2">Rating Biasa</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="detail-grid">
      <div class="detail-image">
        <?php if(!empty($data['gambar'])): ?>
          <img src="uploads/<?= htmlspecialchars($data['gambar']) ?>" alt="<?= htmlspecialchars($data['judul']) ?>">
        <?php else: ?>
          <div class="detail-image-empty">🎮</div>
        <?php endif; ?>
      </div>

      <div class="detail-review">
        <h3 class="detail-subtitle">Review</h3>
        <p class="detail-review-text"><?= nl2br(htmlspecialchars($data['review_text'])) ?></p>
      </div>
    </div>

  </div>
</section>

<footer>
  <div class="container">
    <span>GAMEREV</span><br>
    &copy; <?= date('Y') ?> Web Review Game — Tugas Pemrograman Web SI UPNVYK
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>