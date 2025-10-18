<?php
include '../config/db.php';
include '../layout/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $stmt = $pdo->prepare("INSERT INTO jurusan (nama) VALUES (?)");
    $stmt->execute([$nama]);
    header("Location: index.php");
}
?>

<h2>Tambah Jurusan</h2>
<form method="POST">
    <div class="mb-3">
        <label>Nama Jurusan:</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <button class="btn btn-primary">Simpan</button>
</form>

<?php include '../layout/footer.php'; ?>
