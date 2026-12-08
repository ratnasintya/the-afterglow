<section class="wrap narrow">
  <h1><?= $w ? 'Ubah wisata' : 'Tambah wisata' ?></h1>
  <form method="post" action="index.php?page=admin&action=save" class="form">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <input type="hidden" name="id" value="<?= (int)($w['id'] ?? 0) ?>">
    <label>Nama tempat <input name="nama" required value="<?= e($w['nama'] ?? '') ?>"></label>
    <label>Kategori
      <select name="kategori"><?php foreach (KATEGORI as $k): ?><option <?= ($w['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?></select>
    </label>
    <label>Kecamatan <input name="kecamatan" required value="<?= e($w['kecamatan'] ?? '') ?>"></label>
    <label>Deskripsi <textarea name="deskripsi" rows="5" required><?= e($w['deskripsi'] ?? '') ?></textarea></label>
    <label>Harga tiket <input name="tiket" value="<?= e($w['tiket'] ?? '') ?>"></label>
    <label>Jam buka <input name="jam_buka" value="<?= e($w['jam_buka'] ?? '') ?>"></label>
    <label>Link Google Maps <input type="url" name="maps_url" value="<?= e($w['maps_url'] ?? '') ?>"></label>
    <label>Link gambar <input type="url" name="gambar" value="<?= e($w['gambar'] ?? '') ?>"></label>
    <button class="btn">Simpan wisata</button>
  </form>
</section>
