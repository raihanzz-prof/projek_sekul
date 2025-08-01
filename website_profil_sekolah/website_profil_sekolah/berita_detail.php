<?php
include 'inc/config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Berita Detail</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/button.css"> <!-- Tambahan CSS tombol -->
</head>
<body>
<?php include 'inc/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Berita tidak ditemukan.</p>";
    include 'inc/footer.php';
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM berita WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1):
    $berita = $result->fetch_assoc();
?>
    <div class="berita-item">
        <h2><?= htmlspecialchars($berita['judul']) ?></h2>
        <small><?= date('d M Y', strtotime($berita['tanggal'])) ?></small>
        <p><?= nl2br(htmlspecialchars($berita['isi'])) ?></p>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="berita.php" class="btn btn-back">← Kembali ke Daftar Berita</a>
    </div>
<?php
else:
    echo "<p>Berita tidak ditemukan.</p>";
endif;

include 'inc/footer.php';
?>
