<section class="wrap">
  <div class="row"><h1>Kelola wisata</h1><a class="btn" href="index.php?page=admin&action=form">Tambah wisata</a></div>
  <div class="scroll"><table>
    <tr><th>Nama</th><th>Kategori</th><th>Kecamatan</th><th></th></tr>
    <?php foreach ($daftar as $w): ?>
    <tr>
      <td><?= e($w['nama']) ?></td><td><?= e($w['kategori']) ?></td><td><?= e($w['kecamatan']) ?></td>
      <td class="act">
        <a href="index.php?page=admin&action=form&id=<?= (int)$w['id'] ?>">Ubah</a>
        <form method="post" action="index.php?page=admin&action=delete" onsubmit="return confirm('Hapus <?= e($w['nama']) ?>?')">
          <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= (int)$w['id'] ?>">
          <button class="link danger">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table></div>
</section>
