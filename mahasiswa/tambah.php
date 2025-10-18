<?php
include '../config/db.php';
include '../layout/header.php';

$jurusan = $pdo->query("SELECT * FROM jurusan WHERE deleted_at IS NULL");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jurusan_id = $_POST['jurusan_id'];
    $umur = $_POST['umur'];

    $stmt = $pdo->prepare("INSERT INTO mahasiswa (nama, jurusan_id, umur) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $jurusan_id, $umur]);

    header("Location: index.php");
}
?>

<h2>Tambah Mahasiswa</h2>
<form method="POST">
    <div class="mb-3">
        <label>Nama:</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jurusan:</label>
        <select name="jurusan_id" class="form-control" required>
            <option value="">-- Pilih Jurusan --</option>
            <?php while($row = $jurusan->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Umur:</label>
        <input type="number" name="umur" class="form-control" required>
    </div>
    <button class="btn btn-primary">Simpan</button>
</form>

<?php include '../layout/footer.php'; ?>
