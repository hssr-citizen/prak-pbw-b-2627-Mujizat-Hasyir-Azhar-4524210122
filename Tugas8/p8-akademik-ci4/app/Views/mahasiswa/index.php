<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>

    <a href="/mahasiswa/tambah">Tambah Mahasiswa</a>
    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>IPK</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <td><?= esc($mhs['nim']); ?></td>
                    <td><?= esc($mhs['nama']); ?></td>
                    <td><?= esc($mhs['prodi']); ?></td>
                    <td><?= esc(number_format((float) $mhs['ipk'], 2)); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>