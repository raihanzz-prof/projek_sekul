<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: ../login.php");

include '../inc/config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM berita WHERE id = $id");
$data = $result->fetch_assoc();

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $tanggal = $_POST['tanggal'];

    if ($judul && $isi && $tanggal) {
        $stmt = $conn->prepare("UPDATE berita SET judul=?, isi=?, tanggal=? WHERE id=?");
        $stmt->bind_param("sssi", $judul, $isi, $tanggal, $id);
        $stmt->execute();
        header("Location: dashboard.php");
        exit;
    } else {
        $pesan = "Semua field wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Berita</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<h2>Edit Berita</h2>

<?php if ($pesan): ?>
    <p class="error"><?= $pesan ?></p>
<?php endif; ?>

<form method="post">
    <label>Judul Berita:</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>

    <label>Isi Berita:</label>
    <textarea name="isi" rows="5" required><?= htmlspecialchars($data['isi']) ?></textarea>

    <label>Tanggal:</label>
    <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required>

    <button type="submit">Simpan Perubahan</button>
</form>

<div style="text-align:center;">
    <a href="dashboard.php" class="btn">← Kembali ke Dashboard</a>
</div>

</body>
</html>
