<div text align = "center">
  <h1>LAPORAN PRAKTIKUM <br>
  PRAK. PEMROGRAMAN BERBASIS WEB</h1>

<p><b>Dosen Pengampu: </b><br>
Ari Wibowo, S.Kom., M.Kom., C. Pro</p>

<br>
<br>

<img src="../Gambar/logo.png" width="300">

<br>
<br>
<br>

<p><b>Disusun Oleh:</b><br>
Mujizat Hasyir Azhar <br> 4524210122</p>

<br>
<br>

<h1>PROGRAM STUDI TEKNIK INFORMATIKA<br>
FAKULTAS TEKNIK <br>
UNIVERSITAS PANCASILA<br>
2026</h1>
</div>

<br>
<DIV text align = "center">
  <h2>Tugas 3</h2>
</DIV>

<table>
  <tr>
    <th>File</th>
    <th>Sebelum</th>
    <th>Sesudah</th>
  </tr>

  <tr>
    <th>contoh 2</th>
    <th><img src="../Gambar/contoh2.png" width="300">
        <br>
        <p></p></th>
    <th><img src="../Gambar/tgs3.png" width="300"></th>
  </tr>
</table>

<p align="justify";><b>Penjelasan:</b><br>
Pada kode sebelum, program membuat database akademik beserta tabel mahasiswa, dosen, mata_kuliah, krs, dan mk_krs. Tabel-tabel tersebut dilengkapi primary key, unique, dan foreign key untuk mengatur hubungan antar data.

Pada kode sesudah, pembuatan database dan sebagian besar tabel tetap dipertahankan. Namun, tabel krs dan mk_krs diganti dengan tabel kelas yang memiliki kolom id, nama_kelas, dan semester. Kode tersebut juga memeriksa keberadaan kolom no_tlp pada tabel mahasiswa melalui SHOW COLUMNS. Jika kolom belum tersedia, program menambahkannya dengan ALTER TABLE; jika sudah ada, program menampilkan pemberitahuan.

Selain itu, kode sesudah menggunakan foreach untuk menjalankan query pembuatan tabel dan menampilkan status keberhasilan atau kegagalan masing-masing. Setelah seluruh proses selesai, koneksi database ditutup dengan mysqli_close($koneksi).</p>
