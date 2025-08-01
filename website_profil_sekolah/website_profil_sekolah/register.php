<?php
include 'inc/config.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $konfirmasi = $_POST["konfirmasi"];

    // validasi
    if ($username == "" || $password == "") {
        $pesan = "Semua field wajib diisi!";
    } elseif ($password != $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
    } else {
        // cek username sudah ada atau belum
        $cek = $conn->prepare("SELECT * FROM admin WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $result = $cek->get_result();

        if ($result->num_rows > 0) {
            $pesan = "Username sudah digunakan!";
        } else {
            // simpan akun baru
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $simpan = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
            $simpan->bind_param("ss", $username, $hash);
            $simpan->execute();

            $pesan = "Akun berhasil dibuat! Silakan login.";
        }
    }
}
?>

<?php include 'inc/header.php'; ?>

<h2>Register Admin</h2>

<form method="post">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    Konfirmasi Password:<br>
    <input type="password" name="konfirmasi" required><br><br>

    <button type="submit">Daftar</button>
</form>

<?php if ($pesan): ?>
    <p style="color:red;"><?= $pesan ?></p>
<?php endif; ?>

<?php include 'inc/footer.php'; ?>
