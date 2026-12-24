<?php
require_once __DIR__ . "/_form.php";

echo '<div class="page-head"><h2>Ubah Artikel</h2></div>';
$id = (int)($_GET["id"] ?? 0);
$errors = [];

try {
    $db = new Database();
    $row = $id > 0 ? $db->getArtikel($id) : null;
} catch (Throwable $e) {
    error_log($e->getMessage());
    $row = null;
}

if (!$row) {
    http_response_code(404);
    echo "<p class='gagal'>Artikel tidak ditemukan.</p>";
    return;
}

$data = [
    "judul" => $row["judul"], "kategori" => $row["kategori"], "status" => $row["status"],
    "tag" => $row["tag"] === "" ? [] : explode(",", $row["tag"]), "isi" => $row["isi"]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = ambilInputArtikel();
    $errors = validasiArtikel($data);
    if (!$errors) {
        if ($db->updateArtikel($id, $data["judul"], $data["kategori"], $data["status"],
                               implode(",", $data["tag"]), $data["isi"])) {
            $_SESSION["flash"] = "Artikel berhasil diubah.";
            header("Location: " . $base . "/artikel/index");
            exit;
        }
        $errors["umum"] = "Data gagal diubah.";
    }
}
if (isset($errors["umum"])) {
    echo '<p class="gagal">' . htmlspecialchars($errors["umum"], ENT_QUOTES, "UTF-8") . '</p>';
}
$form = buatFormArtikel("Simpan Perubahan");
$form->setValues($data);
$form->setErrors($errors);
$form->displayForm();
