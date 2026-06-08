<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center">Buku Tamu Sekolah</h2>
    <div class="card p-4 shadow-sm mb-4">
        <form action="simpan.php" method="POST">
            <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-3"><label>Instansi</label><input type="text" name="instansi" class="form-control" required></div>
            <div class="mb-3"><label>Tujuan</label><textarea name="tujuan" class="form-control" required></textarea></div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
    <table class="table table-striped table-hover bg-white">
        <thead class="table-dark"><tr><th>Nama</th><th>Instansi</th><th>Tujuan</th><th>Waktu</th></tr></thead>
        <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM buku_tamu ORDER BY id DESC");
            while($data = mysqli_fetch_array($query)) {
                echo "<tr><td>{$data['nama']}</td><td>{$data['instansi']}</td><td>{$data['tujuan']}</td><td>{$data['tanggal']}</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
