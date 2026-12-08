document.addEventListener('DOMContentLoaded', () => {
  const cari = document.getElementById('cari');
  const selectKat = document.getElementById('kategori');
  const grid = document.getElementById('grid');
  const pills = document.querySelectorAll('#quick-pills .pill');
  const tampilCount = document.getElementById('tampil-count');
  const favCountEl = document.getElementById('fav-count');
  const emptyJs = document.getElementById('empty-js');
  const btnAcak = document.getElementById('btn-acak');

  if (!grid) return;

  const cards = Array.from(grid.querySelectorAll('.card'));
  let aktifKategori = '';

  // Ambil daftar favorit dari penyimpanan browser
  let favorit = JSON.parse(localStorage.getItem('wisata_ciamis_fav') || '[]');

  function perbaruiTampilanFavorit() {
    if (favCountEl) favCountEl.textContent = favorit.length;
    document.querySelectorAll('.fav-btn').forEach(btn => {
      const id = btn.dataset.id;
      const isFav = favorit.includes(id);
      btn.textContent = isFav ? '❤️' : '🤍';
      btn.classList.toggle('is-fav', isFav);
    });
  }

  function saringKartu() {
    const kata = cari ? cari.value.toLowerCase().trim() : '';
    let jumlahTampil = 0;

    cards.forEach(card => {
      const teks = card.dataset.nama || '';
      const katKartu = card.dataset.kat || '';
      const idKartu = card.dataset.id;

      const cocokKata = teks.includes(kata);
      let cocokKat = true;

      if (aktifKategori === 'favorit') {
        cocokKat = favorit.includes(idKartu);
      } else if (aktifKategori !== '') {
        cocokKat = katKartu === aktifKategori;
      }

      const tampil = cocokKata && cocokKat;
      card.hidden = !tampil;
      if (tampil) jumlahTampil++;
    });

    if (tampilCount) tampilCount.textContent = jumlahTampil;
    if (emptyJs) emptyJs.hidden = jumlahTampil > 0;
  }

  // Pencarian ketik langsung
  if (cari) {
    cari.addEventListener('input', saringKartu);
  }

  // Sinkronisasi dropdown kategori dengan pills
  if (selectKat) {
    selectKat.addEventListener('change', () => {
      aktifKategori = selectKat.value.toLowerCase();
      pills.forEach(p => p.classList.toggle('active', p.dataset.kat === aktifKategori));
      saringKartu();
    });
  }

  // Klik tombol kategori cepat (pills)
  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      aktifKategori = pill.dataset.kat;
      if (selectKat && aktifKategori !== 'favorit') {
        selectKat.value = pill.dataset.kat === '' ? '' : pill.textContent.trim();
      }
      saringKartu();
    });
  });

  // Klik tombol simpan favorit (hati) pada setiap kartu
  document.querySelectorAll('.fav-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const id = btn.dataset.id;
      if (favorit.includes(id)) {
        favorit = favorit.filter(item => item !== id);
      } else {
        favorit.push(id);
      }
      localStorage.setItem('wisata_ciamis_fav', JSON.stringify(favorit));
      perbaruiTampilanFavorit();
      if (aktifKategori === 'favorit') saringKartu();
    });
  });

  // Fitur tombol Destinasi Acak di Hero Banner
  if (btnAcak && cards.length > 0) {
    btnAcak.addEventListener('click', () => {
      const acak = cards[Math.floor(Math.random() * cards.length)];
      const link = acak.querySelector('.card-link');
      if (link) window.location.href = link.href;
    });
  }

  perbaruiTampilanFavorit();
});