<?php include 'inc/config.php'; ?>
<?php include 'inc/header.php'; ?>

<h2>Berita Sekolah</h2>

<?php
$query = "SELECT * FROM berita ORDER BY tanggal DESC";
$result = $conn->query($query);

if ($result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
?>
    <div class="berita-item" onclick="window.location.href='berita_detail.php?id=<?= $row['id'] ?>'">
        <h3><?= htmlspecialchars($row['judul']) ?></h3>
        <small><?= date('d M Y', strtotime($row['tanggal'])) ?></small>
        <p><?= nl2br(htmlspecialchars(substr($row['isi'], 0, 150))) ?>...</p>
    </div>
<?php
    endwhile;
else:
    echo "<p>Belum ada berita.</p>";
endif;
?>

<?php include 'inc/footer.php'; ?>
