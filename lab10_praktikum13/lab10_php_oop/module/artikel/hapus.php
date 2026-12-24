<?php
// Hanya menerima POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    try {
        $db = new Database();
        $_SESSION["flash"] = ($id > 0 && $db->deleteArtikel($id))
            ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $_SESSION["flash"] = "Terjadi kesalahan saat menghapus data.";
    }
}
header("Location: " . $base . "/artikel/index");
exit;
