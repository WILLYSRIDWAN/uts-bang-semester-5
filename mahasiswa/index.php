<?php
include '../config/db.php';
include '../layout/header.php';

$query = $pdo->query("SELECT m.*, j.nama AS jurusan FROM mahasiswa m 
                      LEFT JOIN jurusan j ON m.jurusan_id = j.id 
                      WHERE m.deleted_at IS NULL");
?>
<h2>Data Mahasiswa</h2>
<a href="tambah.php" class="btn btn-success mb-3">+ Tambah Mahasiswa</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th><th>Nama</th><th>Jurusan</th><th>Umur</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $query->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['jurusan']; ?></td>
            <td><?= $row['umur']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php include '../layout/footer.php'; ?>
