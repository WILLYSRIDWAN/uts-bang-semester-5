<?php
include '../config/db.php';
include '../layout/header.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM jurusan WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $update = $pdo->prepare("UPDATE jurusan SET nama=?, updated_at=NOW() WHERE id=?");
    $update->execute([$nama, $id]);
    header("Location: index.php");
}
?>

<h2>Edit Jurusan</h2>
<form method="POST">
    <div class="mb-3">
        <label>Nama Jurusan:</label>
        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
    </div>
    <button class="btn btn-primary">Update</button>
</form>

<?php include '../layout/footer.php'; ?>
