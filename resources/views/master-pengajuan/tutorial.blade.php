<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>📑 Dokumentasi Master Pengajuan</title>
    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f8f5;
            color: #333;
            line-height: 1.7;
            padding: 40px 20px;
        }

        h1,
        h2,
        h3 {
            color: #007a5c;
            transition: color 0.3s ease;
        }

        h1:hover,
        h2:hover {
            color: #009f7f;
        }

        a {
            color: #007a5c;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        ul,
        ol {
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
            background: white;
            margin: 20px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ccc;
        }

        th {
            background: #e0f7ec;
        }

        img {
            max-width: 100%;
            height: auto;
            border: 1px solid #ccc;
            padding: 5px;
            margin: 20px 0;
            transition: transform 0.3s;
        }

        img:hover {
            transform: scale(1.01);
        }

        .highlight {
            background-color: #e8fff0;
            border-left: 5px solid #2ecc71;
            padding: 15px 20px;
            margin: 30px 0;
        }

        .toc {
            background-color: #dffdf4;
            padding: 20px;
            border-left: 4px solid #00b88c;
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

    <h1>📑 Dokumentasi Fitur Master Pengajuan</h1>

    <div class="toc">
        <h3>🔗 Navigasi Cepat</h3>
        <ul>
            <li><a href="#tujuan">🎯 Tujuan Fitur</a></li>
            <li><a href="#akses">👨‍💼 Akses Menu</a></li>
            <li><a href="#form">📝 Form Tambah Pengajuan</a></li>
            <li><a href="#keunggulan">✅ Keunggulan</a></li>
        </ul>
    </div>

    <h2 id="tujuan">🎯 Tujuan Fitur</h2>
    <p>
        <strong>Master Pengajuan</strong> memungkinkan admin membuat dan mengatur jenis surat yang bisa diajukan oleh
        mahasiswa, termasuk pertanyaan form, validasi semester, dan alur approval.
    </p>

    <h2 id="akses">👨‍💼 Akses Menu Master Pengajuan</h2>
    <ol>
        <li>Login menggunakan akun SSO kampus.</li>
        <li>Pilih <strong>Master Pengajuan</strong> pada menu samping.</li>
        <img src="{{ asset('images/MenuMasterPengajuan.png') }}" alt="Menu Master Pengajuan">
        <li>Klik tombol <strong>Tambah</strong> untuk membuat pengajuan baru.</li>
        <img src="{{ asset('images/TambahMasterPengajuan.png') }}" alt="Tambah Master Pengajuan">
    </ol>

    <h2 id="form">📝 Form Tambah Pengajuan</h2>

    <img src="{{ asset('images/InputMasterPengajuan.png') }}" alt="Form Master Pengajuan">

    <details open>
        <summary>📌 1. Nama Pengajuan</summary>
        <p>
            Diisi dengan jenis pengajuan, seperti <em>Kerja Praktek</em>, <em>Surat Aktif Kuliah</em>, dll.
        </p>
    </details>

    <details>
        <summary>📌 2. Input Pertanyaan</summary>
        <p>Admin menambahkan pertanyaan yang wajib diisi oleh mahasiswa. Jenis input yang tersedia:</p>
        <ul>
            <li><strong>Text:</strong> Bisa digunakan sebagai <code>{placeholder}</code> di surat.</li>
            <li><strong>File:</strong> Untuk upload dokumen pendukung seperti KRS, proposal, dll.</li>
        </ul>
        <div class="highlight">
            <strong>Contoh:</strong><br>
            Pertanyaan: <code>pekerjaan</code> (text)<br>
            Surat menggunakan: <code>{pekerjaan}</code><br>
            Output: <em>Pekerjaan: Staf IT</em>
        </div>
    </details>

    <details>
        <summary>📌 3. Yang Meng-ACC</summary>
        <p>Admin menentukan siapa saja yang menyetujui pengajuan:</p>
        <ul>
            <li>Admin</li>
            <li>Prodi</li>
            <li>Dosen Wali</li>
            <li>Dosen</li>
            <li>Staf</li>
            <li>Wakil Ketua</li>
            <li>Dosen Pembimbing</li>
        </ul>
        <p>Jika memilih "Admin", tentukan juga user admin terkait ACC.</p>
        <img src="{{ asset('images/YangMengAcc.png') }}" alt="Yang Meng-ACC">
    </details>

    <details>
        <summary>📌 4. Jenis Surat Akhir</summary>
        <p>
            Pilih template surat dari <strong>Master Surat</strong> yang akan dijadikan output saat pengajuan disetujui.
        </p>
        <img src="{{ asset('images/JenisSuratAkhir.png') }}" alt="Jenis Surat Akhir">
    </details>

    <details>
        <summary>📌 5. Minimum Semester</summary>
        <p>
            Tentukan semester minimum untuk bisa mengajukan. Contoh: Semester 4 ke atas.
        </p>
        <img src="{{ asset('images/MinimumSemester.png') }}" alt="Minimum Semester">
    </details>

    <h2 id="keunggulan">✅ Keunggulan Fitur Ini</h2>
    <ul>
        <li><strong>Fleksibel:</strong> Tambah jenis pengajuan kapan saja.</li>
        <li><strong>Dinamis:</strong> Pertanyaan bisa disesuaikan dan terhubung ke surat.</li>
        <li><strong>Terintegrasi:</strong> Langsung ke sistem approval dan cetak.</li>
        <li><strong>Efisien:</strong> Proses pengajuan jadi lebih cepat dan mudah.</li>
    </ul>

</body>

</html>
