<section class="hero">
  <!-- Video Latar Belakang Otomatis -->
  <video class="hero-bg-video" autoplay muted loop playsinline>
    <source src="assets/video/cinematic.mp4" type="video/mp4">
    Browser Anda tidak mendukung pemutar video.
  </video>

  <!-- Lapisan Gelap agar Teks Terbaca Jelas -->
  <div class="hero-blur-layer"></div>

  <!-- Teks & Tombol di Tengah Layar -->
  <div class="hero-text">
    <span class="hero-badge">🌿 Pesona Alam Tatar Galuh</span>
    <h1>Pesona Wisata Alam Ciamis</h1>
    <p>Dari danau hingga hutan pegunungan, temukan destinasi terbaik lengkap dengan lokasi, jam buka, dan pembelian tiket online.</p>
    <div class="hero-actions">
      <a href="#jelajah" class="btn btn-light">Jelajahi Wisata</a>
      <button type="button" id="btn-acak" class="btn btn-outline">🎲 Destinasi Acak</button>
    </div>
  </div>
</section>

<section class="wrap" id="jelajah">
  <form class="filter" method="get" action="index.php">
    <input type="search" id="cari" name="q" value="<?= e($q) ?>" placeholder="Cari nama tempat atau kecamatan..." aria-label="Cari wisata">
    <select name="kategori" id="kategori" aria-label="Kategori">
      <option value="">Semua kategori</option>
      <?php foreach (KATEGORI as $k): ?>
        <option <?= $kat === $k ? 'selected' : '' ?>><?= e($k) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn">Cari</button>
  </form>

  <div class="toolbar">
    <div class="pills" id="quick-pills">
      <button type="button" class="pill active" data-kat="">Semua</button>
      <?php foreach (KATEGORI as $k): ?>
        <button type="button" class="pill" data-kat="<?= e(strtolower($k)) ?>"><?= e($k) ?></button>
      <?php endforeach; ?>
      <button type="button" class="pill pill-fav" data-kat="favorit">❤️ Favorit (<span id="fav-count">0</span>)</button>
    </div>
    <p class="counter">Menampilkan <strong id="tampil-count"><?= count($daftar) ?></strong> destinasi wisata</p>
  </div>

  <?php if (!$daftar): ?>
    <p class="empty">Belum ada wisata yang cocok. Coba kata kunci atau kategori lain.</p>
  <?php endif; ?>

  <p class="empty" id="empty-js" hidden>Tidak ada destinasi pada filter ini. Coba pilih kategori lain.</p>

  <div class="grid" id="grid">
    <?php foreach ($daftar as $w): ?>
      <article class="card" 
               data-id="<?= (int)$w['id'] ?>" 
               data-kat="<?= e(strtolower($w['kategori'])) ?>"
               data-nama="<?= e(strtolower($w['nama'].' '.$w['kecamatan'].' '.$w['kategori'])) ?>">
        <div class="thumb" style="<?= $w['gambar'] ? "background-image:url('".e($w['gambar'])."')" : '' ?>">
          <span class="chip"><?= e($w['kategori']) ?></span>
          <button type="button" class="fav-btn" data-id="<?= (int)$w['id'] ?>" aria-label="Simpan ke favorit" title="Simpan ke Favorit">🤍</button>
        </div>
        <a class="card-link" href="index.php?page=wisata&id=<?= (int)$w['id'] ?>">
          <div class="card-body">
            <h3><?= e($w['nama']) ?></h3>
            <p class="muted">📍 Kec. <?= e($w['kecamatan']) ?> &bull; 🎟️ <?= e($w['tiket'] ?: 'Cek lokasi') ?></p>
            <p><?= e(mb_strimwidth($w['deskripsi'], 0, 110, '...')) ?></p>
            <span class="card-more">Lihat detail &rarr;</span>
          </div>
        </a>
      </article>
    <?php endforeach; ?>
  </div>
</section>