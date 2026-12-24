<?php
$pesan = "";
$ok = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";
    
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
        $db = new Database();
        if ($db->findUserByEmail($email)) {
            $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ok = $db->registerUser($nama, $email, $hash);
                $pesan = $ok ? "Registrasi berhasil. Silakan login." : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

?>
<div class="auth-card">
    <h2>Registrasi Pengguna</h2>
    <?php if ($pesan !== ""): ?>
        <p class="<?= $ok ? 'sukses' : 'gagal' ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <form class="form" method="post">
        <div class="form-group"><label>Nama</label><input type="text" name="nama" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" minlength="8" required></div>
        <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="konfirmasi" minlength="8" required></div>
        <button type="submit">Daftar</button>
    </form>
    <p class="auth-link"><a href="<?= htmlspecialchars($base) ?>/auth/login">Sudah punya akun? Login</a></p>
</div>
