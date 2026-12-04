<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portofolio Proyek Cafe | Karya Bangun Nusantara</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Nunito+Sans:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="nav">
  <a href="#atas" class="logo">Karya Bangun Nusantara</a>
  <button class="burger" id="burger" aria-label="Buka menu">☰</button>
  <nav id="menu">
    <a href="#proyek">Data proyek</a>
    <a href="#tahap">Tahapan</a>
    <a href="#bahan">Bahan</a>
    <a href="#budget">Biaya</a>
    <a href="#kontak" class="btn-sm">Konsultasi</a>
  </nav>
</header>

<main id="atas">

<div class="hero-wrap">
  <section class="hero">
    <div>
      <h1>Cafe Kopi Teduh: jadi dalam 90 hari, semua biayanya kami buka.</h1>
      <p class="lead">Ini portofolio kami sebagai kontraktor cafe dan restoran. Anda bisa lihat denahnya, bahan yang dipakai, dan ke mana setiap rupiah pergi.</p>
      <a href="#budget" class="btn">Lihat rincian biaya</a>
    </div>
    <svg class="plan" viewBox="0 0 450 350" role="img" aria-label="Denah Cafe Kopi Teduh, ukuran 12 kali 10 meter">
      <line class="d" x1="40" y1="16" x2="400" y2="16"/>
      <text class="dt" x="220" y="11" text-anchor="middle">12 m</text>
      <line class="d" x1="426" y1="30" x2="426" y2="330"/>
      <text class="dt" x="438" y="180" text-anchor="middle" transform="rotate(90 438 180)">10 m</text>
      <rect class="w" pathLength="1" x="40" y="30" width="360" height="300"/>
      <path class="i" pathLength="1" d="M280 30V330M40 240H280M280 170H400M280 250H400"/>
      <circle class="i" pathLength="1" cx="90" cy="110" r="12"/>
      <circle class="i" pathLength="1" cx="150" cy="110" r="12"/>
      <circle class="i" pathLength="1" cx="210" cy="110" r="12"/>
      <circle class="i" pathLength="1" cx="90" cy="180" r="12"/>
      <circle class="i" pathLength="1" cx="150" cy="180" r="12"/>
      <circle class="i" pathLength="1" cx="210" cy="180" r="12"/>
      <text x="58" y="62">Area duduk</text>
      <text x="58" y="292">Bar kopi dan kasir</text>
      <text x="296" y="62">Dapur</text>
      <text x="296" y="215">Toilet</text>
      <text x="296" y="295">Gudang</text>
    </svg>
  </section>
</div>

<section id="proyek">
  <h2>Data proyek</h2>
  <p class="sub">Ringkasan proyek, seperti kotak keterangan di gambar kerja.</p>
  <dl class="spec">
    <div><dt>Nama proyek</dt><dd>Cafe Kopi Teduh</dd></div>
    <div><dt>Jenis bangunan</dt><dd>Cafe 1 lantai</dd></div>
    <div><dt>Luas bangunan</dt><dd>120 m²</dd></div>
    <div><dt>Lama pengerjaan</dt><dd>90 hari</dd></div>
    <div><dt>Kapasitas tamu</dt><dd>60 kursi</dd></div>
    <div><dt>Total biaya</dt><dd id="specTotal"></dd></div>
  </dl>
</section>

<section id="tahap">
  <h2>Cara kami bekerja</h2>
  <p class="sub">Lima tahap, dari lahan kosong sampai cafe siap buka.</p>
  <ol class="steps">
    <li><h3>Survei dan desain</h3><small>Minggu 1–2</small><p>Kami datang ke lokasi, mengukur lahan, lalu menggambar rancangan cafe bersama Anda.</p></li>
    <li><h3>Pondasi dan struktur</h3><small>Minggu 3–5</small><p>Membangun “tulang” bangunan: pondasi, kolom, dan balok. Bagian ini yang bikin cafe kuat bertahun-tahun.</p></li>
    <li><h3>Dinding dan atap</h3><small>Minggu 6–8</small><p>Memasang dinding dan atap supaya bangunan sudah tertutup dan aman dari hujan.</p></li>
    <li><h3>Listrik, air, dan lantai</h3><small>Minggu 9–11</small><p>Memasang kabel, lampu, pipa, keramik, lalu mengecat dinding.</p></li>
    <li><h3>Interior dan serah terima</h3><small>Minggu 12–13</small><p>Memasang meja, kursi, dan bar kopi. Kami cek bersama Anda, lalu kunci diserahkan.</p></li>
  </ol>
</section>

<section id="bahan">
  <h2>Bahan material yang dipakai</h2>
  <p class="sub">Bahan yang bagus bikin bangunan awet. Pilih kelompok bahan di bawah. Harga adalah contoh dan bisa berubah mengikuti pasar.</p>
  <div id="filter" class="chips"></div>
  <div class="tablewrap">
    <table>
      <thead><tr><th>Bahan dan fungsinya</th><th>Jumlah</th><th>Harga per satuan</th><th>Subtotal</th></tr></thead>
      <tbody id="bahanBody"></tbody>
      <tfoot><tr><td colspan="3">Total bahan yang tampil</td><td id="bahanTotal"></td></tr></tfoot>
    </table>
  </div>
</section>

<section id="budget">
  <h2>Ke mana uang Anda pergi?</h2>
  <p class="sub">Biaya per tahap pekerjaan. Bahan hanya sebagian, sisanya upah tukang, interior, dan dana cadangan.</p>
  <div id="biayaList"></div>
  <div class="totalbox"><span>Total biaya proyek</span><b id="total"></b></div>
  <div class="calc">
    <h3>Hitung perkiraan cafe Anda</h3>
    <label for="luas">Luas cafe impian (m²)</label><br>
    <input type="number" id="luas" value="120" min="20" max="1000" inputmode="numeric">
    <p>Perkiraan biaya: <b id="hasil"></b></p>
    <small>Ini hitungan kasar dari proyek di atas. Biaya asli tergantung desain dan lokasi.</small>
  </div>
</section>

<div class="cta-wrap">
  <section id="kontak">
    <h2>Mau bangun cafe Anda?</h2>
    <p>Konsultasi gratis. Ceritakan rencana Anda, kami hitung kebutuhannya.</p>
    <a class="btn" href="https://wa.me/6281234567890?text=Halo%2C%20saya%20mau%20konsultasi%20bangun%20cafe" target="_blank" rel="noopener">Chat lewat WhatsApp</a>
  </section>
</div>

</main>

<footer>© 2026 Karya Bangun Nusantara. Semua angka di halaman ini hanya contoh.</footer>

<script src="script.js"></script>
</body>
</html>