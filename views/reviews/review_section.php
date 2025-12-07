<?php
if (!isset($conn) || !$conn) {
    $kpath = __DIR__ . '/../koneksi.php';
    if (file_exists($kpath)) {
        include_once $kpath;
    } else {
        trigger_error("koneksi.php tidak ditemukan. Pastikan file koneksi.php ada.", E_USER_ERROR);
    }
}

// safety: pastikan $film_title ada
if (!isset($film_title) || trim($film_title) === '') {
    $film_title = 'Unknown Film';
}

// ----- HANDLE NEW REVIEW SUBMIT (POST) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $r_nama     = mysqli_real_escape_string($conn, trim($_POST['review_nama'] ?? ''));
    $r_rating   = intval($_POST['review_rating'] ?? 0);
    $r_comment  = mysqli_real_escape_string($conn, trim($_POST['review_komentar'] ?? ''));
    $r_tampilan = isset($_POST['review_tampilan']) ? mysqli_real_escape_string($conn, trim($_POST['review_tampilan'])) : null;
    $r_warna    = isset($_POST['review_warna']) ? mysqli_real_escape_string($conn, trim($_POST['review_warna'])) : null;

    if ($r_nama === '') {
        $review_error = "Nama wajib diisi.";
    } elseif ($r_rating < 1 || $r_rating > 5) {
        $review_error = "Rating tidak valid.";
    } else {
        $film_safe = mysqli_real_escape_string($conn, $film_title);
        $q = "INSERT INTO reviews (film, nama, rating, komentar, tampilan, warna, tanggal)
              VALUES ('$film_safe', '$r_nama', $r_rating, '$r_comment', " .
              ($r_tampilan !== null ? "'$r_tampilan'" : "NULL") . ", " .
              ($r_warna !== null ? "'$r_warna'" : "NULL") . ", NOW())";
        mysqli_query($conn, $q);
        // redirect supaya menghindari double submit dan fokus ke #reviews
        $base = strtok($_SERVER["REQUEST_URI"], '#');
        header("Location: $base#reviews");
        exit();
    }
}

// ===== READ FILTER & SORT (GET) =====
// filter_rating = '', or '1'..'5'
// sort = 'newest' (default) or 'oldest'
$filter_rating = isset($_GET['filter_rating']) ? intval($_GET['filter_rating']) : 0;
$sort = isset($_GET['sort']) && $_GET['sort'] === 'oldest' ? 'oldest' : 'newest';

// build where clause
$film_safe = mysqli_real_escape_string($conn, $film_title);
$where = "film = '$film_safe'";
if ($filter_rating >= 1 && $filter_rating <= 5) {
    $where .= " AND rating = " . $filter_rating;
}

// build order clause
$order = $sort === 'oldest' ? "ORDER BY tanggal ASC" : "ORDER BY tanggal DESC";

// count & average (overall stats)
$avg_q = mysqli_query($conn, "SELECT COUNT(*) as cnt, AVG(rating) as avg_rating FROM reviews WHERE film = '$film_safe'");
$avg_row = mysqli_fetch_assoc($avg_q);
$total_reviews = intval($avg_row['cnt']);
$avg_rating = $avg_row['avg_rating'] ? round($avg_row['avg_rating'], 1) : 0;

// fetch reviews with filters (include tampilan & warna)
$res_reviews = mysqli_query($conn, "SELECT id, nama, rating, komentar, tampilan, warna, tanggal FROM reviews WHERE $where $order LIMIT 200");
?>

<!-- ===== ULASAN SECTION ===== -->
<section id="reviews" class="review-section">
  <div class="review-container">
    <div class="review-content" style="width:100%;">

      <h2>Ulasan Penonton</h2>

      <div class="rating-summary" style="margin-bottom:12px; display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
        <div>
          <strong>Rating rata-rata:</strong>
          <span class="avg-badge"><?= $avg_rating ?> / 5</span>
          <span class="muted"> (<?= $total_reviews ?> ulasan)</span>
        </div>

        <!-- FILTER & SORT -->
        <form method="get" id="reviewFilterForm" class="filter-sort-form" style="margin-left:auto; display:flex; gap:8px; align-items:center;">
          <label class="fs-label">Filter</label>
          <select name="filter_rating" class="fs-select" onchange="document.getElementById('reviewFilterForm').submit();">
            <option value="0" <?= $filter_rating===0 ? 'selected' : '' ?>>Semua Bintang</option>
            <option value="5" <?= $filter_rating===5 ? 'selected' : '' ?>>5 bintang</option>
            <option value="4" <?= $filter_rating===4 ? 'selected' : '' ?>>4 bintang</option>
            <option value="3" <?= $filter_rating===3 ? 'selected' : '' ?>>3 bintang</option>
            <option value="2" <?= $filter_rating===2 ? 'selected' : '' ?>>2 bintang</option>
            <option value="1" <?= $filter_rating===1 ? 'selected' : '' ?>>1 bintang</option>
          </select>

          <label class="fs-label">Sort</label>
          <select name="sort" class="fs-select" onchange="document.getElementById('reviewFilterForm').submit();">
            <option value="newest" <?= $sort==='newest' ? 'selected' : '' ?>>Terbaru</option>
            <option value="oldest" <?= $sort==='oldest' ? 'selected' : '' ?>>Terlama</option>
          </select>
        </form>
      </div>

     <!-- DAFTAR ULASAN -->
<div class="reviews-list">
  <?php if (mysqli_num_rows($res_reviews) === 0): ?>
    <p class="muted">Belum ada ulasan untuk film ini.</p>
  <?php else: ?>
    <?php while ($rv = mysqli_fetch_assoc($res_reviews)): ?>
      <div class="single-review">
        <div class="sr-row">
          <!-- Left: avatar + name + rating -->
          <div class="sr-left">
            <div class="sr-avatar"><?= htmlspecialchars(strtoupper(substr($rv['nama'],0,1))) ?></div>
            <div class="sr-main">
              <div class="sr-name"><?= htmlspecialchars($rv['nama']) ?></div>
              <div class="sr-rating"><?= str_repeat('★', intval($rv['rating'])) . str_repeat('☆', 5-intval($rv['rating'])) ?></div>
            </div>
          </div>

          <!-- Right: date/time -->
          <div class="sr-right">
            <div class="sr-date"><?= date('d M Y H:i', strtotime($rv['tanggal'])) ?></div>
          </div>
        </div>

        <!-- Comment body under the rating -->
        <div class="sr-body large-comment">
          <?php if (!empty($rv['komentar'])): ?>
            <?= nl2br(htmlspecialchars($rv['komentar'])) ?>
          <?php else: ?>
            <em class="muted">— Tidak ada komentar —</em>
          <?php endif; ?>
        </div>

        <!-- Kategori rating (jika ada) -->
        <?php if (!empty($rv['tampilan']) || !empty($rv['warna'])): ?>
          <div class="sr-categories" style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
            <?php if (!empty($rv['tampilan'])): ?>
              <div class="cat"><strong>Tampilan:</strong> <?= htmlspecialchars($rv['tampilan']) ?></div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php endif; ?>
</div>

        <!-- FORM KIRIM ULASAN (REPLACED) -->
        <div class="review-submit">
          <h3>Tinggalkan Ulasan Anda</h3>

          <form method="post" class="review-form" novalidate>
            <?php if (!empty($review_error)): ?>
              <div class="hasil"><?= htmlspecialchars($review_error) ?></div>
            <?php endif; ?>

            <!-- grid 2 kolom: Nama | Rating -->
            <div class="review-form-grid">
              <div class="form-group">
                <label>Nama</label>
                <input type="text" name="review_nama" maxlength="100" placeholder="Nama Anda" required>
              </div>

              <div class="form-group">
                <label>Rating</label>
                <select name="review_rating" required>
                  <option value="">-- Pilih --</option>
                  <option value="5">5 — Sangat Bagus</option>
                  <option value="4">4 — Bagus</option>
                  <option value="3">3 — Cukup</option>
                  <option value="2">2 — Kurang</option>
                  <option value="1">1 — Buruk</option>
                </select>
              </div>
            </div>

            <!-- grid 2 kolom: Tampilan | Warna -->
            <div class="review-form-grid">
              <div class="form-group">
                <label>Tampilan</label>
                <input type="text" name="review_tampilan" placeholder="contoh: bagus, buram, rapi">
              </div>

            </div>

            <!-- komentar full width -->
            <div class="form-group">
              <label>Komentar</label>
              <textarea name="review_komentar" rows="5" placeholder="Tulis pengalamanmu menonton..." maxlength="1000"></textarea>
            </div>

            <div class="form-actions">
              <button type="submit" name="submit_review" class="btn submit-review-btn">Kirim Ulasan</button>
            </div>
          </form>
        </div>


        </form>
      </div>
    </div>
  </div>
</section>

<!-- small JS to ensure filters keep fragment #reviews on submit -->
<script>
  (function(){
    const form = document.getElementById('reviewFilterForm');
    if (!form) return;
    form.addEventListener('submit', function(e){
      // append fragment so redirect lands on reviews section
      const params = new URLSearchParams(new FormData(form)).toString();
      const base = window.location.pathname;
      window.location.href = base + '?' + params + '#reviews';
      e.preventDefault();
    });
  })();
</script>
