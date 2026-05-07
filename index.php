<?php
include 'koneksi.php';

$q = trim($_GET['q'] ?? '');
$genre = trim($_GET['genre'] ?? '');
$sort = $_GET['sort'] ?? 'rating_desc';

$where = [];
if ($q !== '') {
  $qEsc = mysqli_real_escape_string($konek, $q);
  $where[] = "(judul LIKE '%$qEsc%' OR developer LIKE '%$qEsc%' OR review_text LIKE '%$qEsc%')";
}
if ($genre !== '') {
  $gEsc = mysqli_real_escape_string($konek, $genre);
  $where[] = "genre = '$gEsc'";
}

$whereSql = '';
if (count($where) > 0) {
  $whereSql = 'WHERE ' . implode(' AND ', $where);
}

$orderBy = "ORDER BY rating DESC";
if ($sort === 'rating_asc') $orderBy = "ORDER BY rating ASC";
if ($sort === 'newest')     $orderBy = "ORDER BY id DESC";
if ($sort === 'oldest')     $orderBy = "ORDER BY id ASC";

$query = mysqli_query($konek, "SELECT * FROM games $whereSql $orderBy");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Web Review Game</title>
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

<section class="hero">
  <div class="container">
    <h1>GAME REVIEW</h1>
    <p>Temukan review game terbaik pilihan komunitas kami</p>
  </div>
</section>

<section class="section-main">
  <div class="container">
    <h2 class="section-title">Semua <span>Review</span></h2>

    <!-- FILTER BAR -->
<form class="filter-bar" method="GET" action="index.php">
  <input class="filter-input" type="text" name="q"
         placeholder="Cari judul / developer / review..."
         value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">

  <select class="filter-select" name="genre">
    <option value="">Semua Genre</option>
    <?php
      // ambil genre unik dari DB
      $gq = mysqli_query($konek, "SELECT DISTINCT genre FROM games ORDER BY genre ASC");
      $selectedGenre = $_GET['genre'] ?? '';
      while($g = mysqli_fetch_assoc($gq)){
        $val = $g['genre'];
        $sel = ($selectedGenre === $val) ? 'selected' : '';
        echo "<option value=\"".htmlspecialchars($val)."\" $sel>".htmlspecialchars($val)."</option>";
      }
    ?>
  </select>

  <select class="filter-select" name="sort">
    <?php $sort = $_GET['sort'] ?? 'rating_desc'; ?>
    <option value="rating_desc" <?= $sort==='rating_desc'?'selected':'' ?>>Rating tertinggi</option>
    <option value="rating_asc"  <?= $sort==='rating_asc'?'selected':''  ?>>Rating terendah</option>
    <option value="newest"      <?= $sort==='newest'?'selected':''      ?>>Terbaru</option>
    <option value="oldest"      <?= $sort==='oldest'?'selected':''      ?>>Terlama</option>
  </select>

  <button class="filter-btn" type="submit">Terapkan</button>
  <a class="filter-reset" href="index.php">Reset</a>
</form>

    <div class="row g-4">
      <?php while($data = mysqli_fetch_assoc($query)): ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="game-card">

            <a class="card-link" href="detail.php?id=<?= (int)$data['id'] ?>">
  <div class="game-card">

    <div class="card-img-ph card-img-click"
     data-bs-toggle="modal"
     data-bs-target="#imgModal"
     data-img-src="uploads/<?= htmlspecialchars($data['gambar']) ?>"
     data-title="<?= htmlspecialchars($data['judul']) ?>">

  <?php if(!empty($data['gambar'])): ?>
    <img src="uploads/<?= htmlspecialchars($data['gambar']) ?>" alt="<?= htmlspecialchars($data['judul']) ?>">
  <?php else: ?>
    🎮
  <?php endif; ?>
</div>

    <div class="card-body">
      <?php if((int)$data['rating'] > 80): ?>
        <span class="badge-bagus">⭐ Rating Bagus</span>
      <?php else: ?>
        <span class="badge-biasa">Rating Biasa</span>
      <?php endif; ?>

      <h5 class="card-title mt-1"><?= htmlspecialchars($data['judul']) ?></h5>
      <span class="genre-tag"><?= htmlspecialchars($data['genre']) ?></span>

      <div class="mt-2">
        <span class="rating-score"><?= (int)$data['rating'] ?></span>
        <span class="score-max">/100</span>
      </div>

      <p class="review-text"><?= htmlspecialchars($data['review_text']) ?></p>
      <p class="developer"><?= htmlspecialchars($data['developer']) ?></p>
    </div>

  </div>
</a>

          </div>
        </div>
      <?php endwhile; ?>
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

<!-- MODAL PREVIEW GAMBAR -->
<div class="modal fade" id="imgModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content modal-preview">
      <div class="modal-header modal-preview-header">
        <h5 class="modal-title" id="imgModalTitle">Preview</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body modal-preview-body">
        <img id="imgModalImage" src="" alt="Preview">
      </div>
    </div>
  </div>
</div>

<script>
  // Isi modal saat user klik gambar
  const imgModal = document.getElementById('imgModal');
  imgModal.addEventListener('show.bs.modal', function (event) {
    const trigger = event.relatedTarget; // elemen yang diklik
    const src = trigger.getAttribute('data-img-src');
    const title = trigger.getAttribute('data-title') || 'Preview';

    // jika tidak ada gambar, batalkan modal
    if (!src || src.endsWith('/')) return;

    document.getElementById('imgModalTitle').textContent = title;
    const img = document.getElementById('imgModalImage');
    img.src = src;
    img.alt = title;
  });

  // Bersihkan src agar tidak tetap load saat modal ditutup
  imgModal.addEventListener('hidden.bs.modal', function () {
    const img = document.getElementById('imgModalImage');
    img.src = '';
  });
</script>
<script>
  // Jika card dibungkus link, cegah klik gambar ikut navigate
  document.querySelectorAll('.card-img-click').forEach(el => {
    el.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
    });
  });
</script>
</body>
</html>