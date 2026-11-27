<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>

    <?php if (! empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="/mahasiswa/simpan" method="post">
        <label for="nim">NIM:</label>
        <input id="nim" type="text" name="nim" maxlength="20" required>
        <br><br>

        <label for="nama">Nama:</label>
        <input id="nama" type="text" name="nama" maxlength="100" required>
        <br><br>

        <label for="email">Email:</label>
        <input id="email" type="email" name="email" maxlength="150" required>
        <br><br>

        <label for="prodi">Prodi:</label>
        <input id="prodi" type="text" name="prodi" maxlength="100" required>
        <br><br>

        <label for="angkatan">Angkatan:</label>
        <input id="angkatan" type="number" name="angkatan" min="2000" max="2100" required>
        <br><br>

        <label for="ipk">IPK:</label>
        <input id="ipk" type="number" name="ipk" step="0.01" min="0" max="4" required>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <p><a href="/mahasiswa">Kembali ke Data Mahasiswa</a></p>
</body>
</html>