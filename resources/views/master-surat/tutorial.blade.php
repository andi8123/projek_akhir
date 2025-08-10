<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dokumentasi Fitur Template Surat Otomatis</title>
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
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

    <h1>📄 Dokumentasi Fitur Template Surat Otomatis</h1>

    <div class="toc">
        <h3>🔗 Navigasi Cepat</h3>
        <ul>
            <li><a href="#tujuan">🎯 Tujuan Fitur</a></li>
            <li><a href="#akses">👨‍💼 Akses Admin</a></li>
            <li><a href="#tambah">🧩 Menambahkan Template</a></li>
            <li><a href="#placeholder">🔄 Placeholder</a></li>
            <li><a href="#keunggulan">✅ Keunggulan</a></li>
        </ul>
    </div>

    <h2 id="tujuan">🎯 Tujuan Fitur</h2>
    <p>
        Fitur ini dirancang untuk mempermudah proses pembuatan surat seperti Surat Keterangan atau Surat Pengantar
        secara otomatis. Admin cukup membuat satu template surat menggunakan placeholder, dan sistem akan mengganti
        placeholder dengan data mahasiswa.
    </p>

    <h2 id="akses">👨‍💼 Akses Fitur oleh Admin</h2>
    <ol>
        <li><strong>Login SSO Kampus:</strong> Admin menggunakan akun resmi kampus.</li>
        <li><strong>Menu Master Surat:</strong> Setelah login, buka menu <em>Master Surat</em> untuk membuat atau
            melihat template.</li>
    </ol>
    <img src="{{ asset('images/MasterSurat.png') }}" alt="Tampilan Menu Master Surat">

    <h2 id="tambah">🧩 Menambahkan Template Surat Baru</h2>
    <p>Admin membuat template melalui tombol <strong>Tambah Master Surat</strong>:</p>
    <img src="{{ asset('images/TambahMasterSurat.png') }}" alt="TambahMasterSurat">

    <ul>
        <li><strong>Nama Surat:</strong> Contoh: “Surat Pengantar KP”.</li>
        <li><strong>Isi Surat (CKEditor):</strong> Editor teks dengan placeholder.</li>
    </ul>
    <img src="{{ asset('images/CreateSurat.png') }}" alt="CreateSurat">

    <h2 id="placeholder">🔄 Penggunaan Placeholder</h2>
    <p>
        <strong>Placeholder</strong> adalah tag seperti <code>{Nama}</code> atau <code>{NIM}</code> yang akan digantikan
        otomatis dengan data mahasiswa.
    </p>

    <details open>
        <summary>📚 Daftar Placeholder</summary>
        <table>
            <thead>
                <tr>
                    <th>Placeholder</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>{NIM}</code></td>
                    <td>Nomor Induk Mahasiswa</td>
                </tr>
                <tr>
                    <td><code>{Nama}</code></td>
                    <td>Nama lengkap</td>
                </tr>
                <tr>
                    <td><code>{Email}</code></td>
                    <td>Email mahasiswa</td>
                </tr>
                <tr>
                    <td><code>{Jurusan}</code></td>
                    <td>Jurusan</td>
                </tr>
                <tr>
                    <td><code>{Tanggal Lahir}</code></td>
                    <td>Tanggal lahir</td>
                </tr>
                <tr>
                    <td><code>{Tanggal Cetak}</code></td>
                    <td>Tanggal cetak surat</td>
                </tr>
                <tr>
                    <td><code>{Prodi}</code></td>
                    <td>Program studi (tanpa "S1 -")</td>
                </tr>
                <tr>
                    <td><code>{TTL}</code></td>
                    <td>Tempat, Tanggal Lahir</td>
                </tr>
            </tbody>
        </table>
    </details>

    <div class="highlight">
        <strong>📄 Contoh Template:</strong><br><br>
        Yang bertanda tangan di bawah ini menerangkan bahwa:<br>
        Nama: <code>{Nama}</code><br>
        NIM: <code>{NIM}</code><br>
        Prodi: <code>{Prodi}</code><br>
        TTL: <code>{TTL}</code><br><br>
        Adalah benar mahasiswa aktif pada semester ini.
    </div>

    <div class="highlight">
        <strong>🖨️ Hasil Cetak:</strong><br><br>
        Nama: Andi<br>
        NIM: 2101001<br>
        Prodi: Teknik Informatika<br>
        TTL: Bandung, 15 Februari 2002
    </div>

    <h2 id="keunggulan">✅ Keunggulan Fitur Template Otomatis</h2>
    <ul>
        <li><strong>Efisien:</strong> Hanya buat template sekali.</li>
        <li><strong>Minim Kesalahan:</strong> Data otomatis dari database.</li>
        <li><strong>Fleksibel:</strong> Placeholder bisa disesuaikan.</li>
        <li><strong>Hemat Waktu:</strong> Tidak perlu mengetik ulang surat.</li>
    </ul>

</body>

</html>
