<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
include '../inc/config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<h2>Daftar Berita</h2>

<div style="text-align:center; margin-bottom: 20px;">
    <a href="tambah.php" class="btn">+ Tambah Berita</a>
    <a href="logout.php" class="btn" style="background-color: #dc3545;">Logout</a>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    $result = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn" style="background-color:#dc3545;" onclick="return confirm('Hapus berita ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
