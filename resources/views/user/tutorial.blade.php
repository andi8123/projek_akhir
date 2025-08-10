<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dokumentasi Fitur Mahasiswa</title>
  <style>
    * {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      line-height: 1.7;
      background-color: #f9fffc;
      margin: 0;
      padding: 40px 20px;
      color: #333;
    }

    h1, h2, h3 {
      color: #007a5c;
      transition: color 0.3s ease;
    }

    h1:hover, h2:hover {
      color: #009f7f;
    }

    h1 {
      text-align: center;
      margin-bottom: 40px;
    }

    a {
      color: #007a5c;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    ul {
      padding-left: 20px;
    }

    code {
      background: #eef;
      padding: 2px 6px;
      border-radius: 4px;
      font-family: monospace;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      background: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 10px;
      border: 1px solid #ccc;
      text-align: left;
    }

    th {
      background-color: #e0f7ec;
    }

    .highlight {
      background-color: #e8fff0;
      border-left: 5px solid #2ecc71;
      padding: 15px 20px;
      margin: 30px 0;
      transition: background 0.3s;
    }

    .highlight:hover {
      background-color: #d2ffea;
    }

    img {
      max-width: 100%;
      height: auto;
      border: 1px solid #ccc;
      padding: 5px;
      transition: transform 0.3s;
    }

    img:hover {
      transform: scale(1.01);
    }

    .toc {
      background-color: #f0f8f5;
      padding: 20px;
      border-left: 4px solid #007a5c;
      margin-bottom: 40px;
    }

    .toc h3 {
      margin-top: 0;
    }

    summary {
      font-weight: bold;
      cursor: pointer;
      padding: 10px;
      background-color: #e6fff5;
      border: 1px solid #b2f0d6;
      border-radius: 5px;
      margin-bottom: 10px;
    }

    details[open] summary {
      background-color: #d3fce9;
    }
  </style>
</head>
<body>

  <h1>🎓 Dokumentasi Fitur Pengajuan Surat oleh Mahasiswa</h1>

  <div class="toc">
    <h3>📌 Navigasi Cepat</h3>
    <ul>
      <li><a href="#login">🔐 Login Mahasiswa</a></li>
      <li><a href="#buat">📝 Buat Pengajuan Baru</a></li>
      <li><a href="#formulir">📋 Isi Formulir</a></li>
      <li><a href="#riwayat">📂 Riwayat Pengajuan</a></li>
      <li><a href="#tracking">🔍 Detail & Tracking Persetujuan</a></li>
    </ul>
  </div>

  <h2 id="login">🔐 Login Mahasiswa</h2>
  <p>
    Mahasiswa login ke sistem menggunakan akun SSO kampus yang aktif. Proses ini memastikan hanya mahasiswa terdaftar yang bisa membuat pengajuan.
  </p>
  <img src="file-Ae91RRVCcJb1k64pj9kxDZ" alt="Halaman Login Mahasiswa">

  <h2 id="buat">📝 Buat Pengajuan Baru</h2>
  <p>
    Setelah berhasil login, mahasiswa akan diarahkan ke halaman daftar pengajuan. Klik tombol <strong>Buat Pengajuan</strong> untuk memulai proses.
  </p>
  <img src="file-TgHQXrt9j19raULuWCZ1w3" alt="Halaman Daftar Pengajuan Mahasiswa">

  <h2 id="formulir">📋 Isi Formulir Pengajuan</h2>
  <p>
    Mahasiswa wajib mengisi semua data yang diminta sesuai jenis surat yang dipilih, termasuk upload file jika diperlukan. Setelah selesai, klik tombol <strong>Simpan</strong>.
  </p>
  <img src="file-1dgMEPiUkdyqRJanW9cyJ8" alt="Form Pengajuan Surat">

  <h2 id="riwayat">📂 Halaman Riwayat Pengajuan</h2>
  <p>
    Setelah menyimpan pengajuan, sistem akan otomatis menampilkan daftar riwayat pengajuan. Di sini mahasiswa bisa melihat status dari setiap pengajuan:
  </p>
  <ul>
    <li><strong>Menunggu Persetujuan</strong></li>
    <li><strong>Disetujui</strong></li>
    <li><strong>Ditolak</strong></li>
  </ul>

  <div class="highlight">
    Sistem akan menampilkan status secara real-time sesuai proses persetujuan yang sedang berjalan.
  </div>

  <h2 id="tracking">🔍 Lihat Detail dan Tracking Persetujuan</h2>
  <p>
    Untuk melihat rincian pengajuan, mahasiswa klik tombol <strong>titik tiga (⋮)</strong> di samping pengajuan, lalu pilih <strong>Lihat Detail</strong>.
  </p>
  <p>
    Pada halaman detail akan terlihat siapa saja yang perlu menyetujui, lengkap dengan tahapan dan tanggal proses.
  </p>

  <div class="highlight">
    Mahasiswa bisa mengetahui siapa yang sedang memproses dan di tahap mana surat berada.
  </div>

</body>
</html>
