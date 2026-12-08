<?php
// Ambil harga angka dari teks tiket (contoh: "Rp 10.000" -> 10000)
$angkaTiket = (int) preg_replace('/[^0-9]/', '', $w['tiket'] ?? '');
$hargaSatuan = $angkaTiket > 0 ? $angkaTiket : 10000;

$tiketBerhasil = null;
$errorPesan = '';

// Proses saat form pembelian tiket dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['beli_tiket'])) {
    $namaPemesan = trim($_POST['nama_pemesan'] ?? '');
    $noHp = trim($_POST['no_hp'] ?? '');
    $tanggal = $_POST['tanggal_kunjungan'] ?? '';
    $jumlah = max(1, (int) ($_POST['jumlah_tiket'] ?? 1));
    $metode = trim($_POST['metode_bayar'] ?? 'QRIS');

    if ($namaPemesan === '' || $noHp === '' || $tanggal === '') {
        $errorPesan = 'Mohon lengkapi nama pemesan, nomor WhatsApp, dan tanggal kunjungan.';
    } else {
        $totalBayar = $jumlah * $hargaSatuan;
        $kodeBooking = 'TKT-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 6));

        $stmt = Database::conn()->prepare(
            "INSERT INTO pesanan_tiket (kode_booking, wisata_id, nama_pemesan, no_hp, tanggal_kunjungan, jumlah_tiket, total_bayar, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $kodeBooking,
            (int)$w['id'],
            $namaPemesan,
            $noHp,
            $tanggal,
            $jumlah,
            $totalBayar,
            'Lunas (' . $metode . ')'
        ]);

        $tiketBerhasil = [
            'kode' => $kodeBooking,
            'wisata' => $w['nama'],
            'nama' => $namaPemesan,
            'hp' => $noHp,
            'tanggal' => $tanggal,
            'jumlah' => $jumlah,
            'total' => $totalBayar,
            'metode' => $metode
        ];
    }
}
?>

<article class="wrap detail">
  <a href="index.php" class="back">&larr; Kembali ke Daftar Wisata</a>
  <div class="banner" style="<?= $w['gambar'] ? "background-image:url('".e($w['gambar'])."')" : '' ?>"></div>

  <div class="detail-layout">
    <!-- Kolom Kiri: Informasi Wisata -->
    <div class="detail-main">
      <span class="chip" style="position:static; display:inline-block; margin-bottom:10px;"><?= e($w['kategori']) ?></span>
      <h1><?= e($w['nama']) ?></h1>
      <p class="muted">📍 Kec. <?= e($w['kecamatan']) ?>, Kab. Ciamis</p>
      <p class="desc"><?= nl2br(e($w['deskripsi'])) ?></p>

      <dl class="info">
        <div><dt>Harga Tiket</dt><dd>Rp <?= number_format($hargaSatuan, 0, ',', '.') ?> / orang</dd></div>
        <div><dt>Jam Buka</dt><dd><?= e($w['jam_buka']) ?></dd></div>
      </dl>

      <?php if ($w['maps_url']): ?>
        <a class="btn btn-outline" style="color:var(--forest); border-color:var(--forest);" href="<?= e($w['maps_url']) ?>" target="_blank" rel="noopener">🗺️ Buka di Google Maps</a>
      <?php endif; ?>
    </div>

    <!-- Kolom Kanan: Box Pembelian Tiket Online -->
    <aside class="ticket-box" id="beli-tiket">
      <?php if ($tiketBerhasil): ?>
        <div class="eticket">
          <div class="eticket-head">
            <span>🎟️ E-TIKET RESMI</span>
            <strong><?= e($tiketBerhasil['kode']) ?></strong>
          </div>
          <h3><?= e($tiketBerhasil['wisata']) ?></h3>
          <ul class="eticket-list">
            <li><span>Nama Pengunjung</span><strong><?= e($tiketBerhasil['nama']) ?></strong></li>
            <li><span>No. WhatsApp</span><strong><?= e($tiketBerhasil['hp']) ?></strong></li>
            <li><span>Tanggal Kunjungan</span><strong><?= e(date('d M Y', strtotime($tiketBerhasil['tanggal']))) ?></strong></li>
            <li><span>Jumlah Tiket</span><strong><?= (int)$tiketBerhasil['jumlah'] ?> Orang</strong></li>
            <li><span>Metode Bayar</span><strong><?= e($tiketBerhasil['metode']) ?></strong></li>
            <li class="eticket-total"><span>Total Dibayar</span><strong>Rp <?= number_format($tiketBerhasil['total'], 0, ',', '.') ?></strong></li>
          </ul>
          <p class="muted" style="font-size:0.82rem; margin-top:10px;">Tunjukkan kode booking ini kepada petugas loket saat masuk lokasi wisata.</p>
          <div style="display:flex; gap:8px; margin-top:14px;">
            <button type="button" onclick="window.print()" class="btn" style="flex:1;">🖨️ Cetak Tiket</button>
            <a href="index.php?page=wisata&id=<?= (int)$w['id'] ?>" class="btn btn-light">Pesan Lagi</a>
          </div>
        </div>
      <?php else: ?>
        <h3>🎟️ Beli Tiket Masuk</h3>
        <p class="muted">Pesan tiket lebih praktis tanpa antre di loket.</p>

        <?php if ($errorPesan): ?>
          <div class="alert" style="margin-bottom:14px;"><?= e($errorPesan) ?></div>
        <?php endif; ?>

        <form method="post" action="#beli-tiket" class="ticket-form">
          <input type="hidden" name="beli_tiket" value="1">

          <label>
            Nama Lengkap
            <input type="text" name="nama_pemesan" placeholder="Masukkan nama Anda" required>
          </label>

          <label>
            Nomor WhatsApp
            <input type="tel" name="no_hp" placeholder="Contoh: 08123456789" required>
          </label>

          <div class="ticket-row">
            <label>
              Tanggal Kunjungan
              <input type="date" name="tanggal_kunjungan" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
            </label>

            <label>
              Jumlah Tiket
              <input type="number" id="jml-tiket" name="jumlah_tiket" min="1" max="50" value="1" required>
            </label>
          </div>

          <label>
            Metode Pembayaran
            <select name="metode_bayar">
              <option value="QRIS">QRIS (Dana / GoPay / OVO / Mobile Banking)</option>
              <option value="Transfer Bank">Transfer Bank (BCA / BRI / Mandiri)</option>
              <option value="Bayar di Loket">Bayar Tunai di Loket Masuk</option>
            </select>
          </label>

          <div class="total-bar">
            <span>Total Pembayaran</span>
            <strong id="total-harga" data-harga="<?= $hargaSatuan ?>">Rp <?= number_format($hargaSatuan, 0, ',', '.') ?></strong>
          </div>

          <button type="submit" class="btn" style="width:100%;">Konfirmasi & Beli Tiket</button>
        </form>
      <?php endif; ?>
    </aside>
  </div>
</article>

<script>
  const inputJml = document.getElementById('jml-tiket');
  const labelTotal = document.getElementById('total-harga');
  if (inputJml && labelTotal) {
    const harga = parseInt(labelTotal.dataset.harga || '10000', 10);
    inputJml.addEventListener('input', () => {
      const qty = Math.max(1, parseInt(inputJml.value || '1', 10));
      labelTotal.textContent = 'Rp ' + (qty * harga).toLocaleString('id-ID');
    });
  }
</script>