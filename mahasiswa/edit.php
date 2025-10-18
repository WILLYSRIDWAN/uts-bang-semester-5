<?php
include '../config/db.php';
include '../layout/header.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

$jurusan = $pdo->query("SELECT * FROM jurusan WHERE deleted_at IS NULL");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jurusan_id = $_POST['jurusan_id'];
    $umur = $_POST['umur'];

    $update = $pdo->prepare("UPDATE mahasiswa SET nama=?, jurusan_id=?, umur=?, updated_at=NOW() WHERE id=?");
    $update->execute([$nama, $jurusan_id, $umur, $id]);

    header("Location: index.php");
}
?>

<h2>Edit Mahasiswa</h2>
<form method="POST">
    <div class="mb-3">
        <label>Nama:</label>
        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Jurusan:</label>
        <select name="jurusan_id" class="form-control" required>
            <?php while($row = $jurusan->fetch(PDO::FETCH_ASSOC)): ?>
                <option value="<?= $row['id']; ?>" <?= $data['jurusan_id']==$row['id']?'selected':''; ?>>
                    <?= $row['nama']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Umur:</label>
        <input type="number" name="umur" class="form-control" value="<?= $data['umur']; ?>" required>
    </div>
    <button class="btn btn-primary">Update</button>
</form>

<?php include '../layout/footer.php'; ?>
