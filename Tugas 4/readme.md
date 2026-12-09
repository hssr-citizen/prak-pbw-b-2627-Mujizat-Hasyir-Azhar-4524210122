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
  <h2>Tugas 4</h2>
</DIV>

<table>
  <tr>
    <th>File</th>
    <th>Sebelum</th>
    <th>Sesudah</th>
  </tr>

  <tr>
    <th>contoh 1</th>
    <th><img src="../Gambar/contoh1-4.png" width="300">
        <br>
        <p></p></th>
    <th><img src="../Gambar/tgs4-1.png" width="300"></th>
  </tr>
</table>

<p align="justify";><b>Penjelasan:</b><br>
Kode sebelum hanya memasukkan data mahasiswa dengan INSERT dan menampilkan mahasiswa yang memiliki IPK minimal 3,50 melalui SELECT. Pada kode sesudah, program menghapus data lama berdasarkan NIM sebelum memasukkan data baru untuk mencegah duplikasi saat dijalankan kembali. Hasil SELECT juga difilter berdasarkan prodi Teknik Informatika, sehingga data yang ditampilkan lebih terarah. Garis pemisah ditambahkan agar hasilnya lebih mudah dibaca. Secara umum, alur kode tetap sama, dengan tambahan query dan kondisi baru.</p>

<br>
<table>
  <tr>
    <th>File</th>
    <th>Sebelum</th>
    <th>Sesudah</th>
  </tr>
  
  <tr>
    <th>contoh 2</th>
    <th><img src="../Gambar/contoh2-4.png" width="300"></th>
    <th><img src="../Gambar/tgs4-2.png" width="300"></th>
  </tr>
</table>

<p align="justify";><b>Penjelasan:</b><br>
Pada kode sebelum, prosesnya mencakup pembaruan IPK, rekap jumlah mahasiswa dan rata-rata IPK per prodi, verifikasi data berdasarkan NIM, serta penghapusan data mahasiswa. Kode sesudah menambahkan beberapa informasi dan fungsi: proses UPDATE juga mengubah email, rekap menampilkan nama prodi dan jumlah mahasiswa, verifikasi mencantumkan prodi, angkatan, dan email, serta proses DELETE menampilkan jumlah data yang terhapus menggunakan mysqli_affected_rows(). Penambahan tersebut memperluas fungsi setiap bagian tanpa mengubah alur utama program.</p>
