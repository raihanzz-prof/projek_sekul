<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
include '../inc/config.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul   = trim($_POST['judul']);
    $isi     = trim($_POST['isi']);
    $tanggal = $_POST['tanggal'];

    if ($judul && $isi && $tanggal) {
        $stmt = $conn->prepare("INSERT INTO berita (judul, isi, tanggal) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $judul, $isi, $tanggal);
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
    <title>Tambah Berita</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<h2>Tambah Berita</h2>

<?php if ($pesan): ?>
    <p class="error"><?= $pesan ?></p>
<?php endif; ?>

<form method="post">
    <label>Judul Berita:</label>
    <input type="text" name="judul" required>

    <label>Isi Berita:</label>
    <textarea name="isi" rows="5" required></textarea>

    <label>Tanggal:</label>
    <input type="date" name="tanggal" required>

    <button type="submit">Simpan</button>
</form>

<div style="text-align:center;">
    <a href="dashboard.php" class="btn">← Kembali ke Dashboard</a>
</div>

</body>
</html>
