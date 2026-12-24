<?php
require_once __DIR__ . "/_form.php";

echo '<div class="page-head"><h2>Tambah Artikel</h2></div>';
$errors = [];
$data = ["judul" => "", "kategori" => "Teknologi", "status" => "draft", "tag" => [], "isi" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = ambilInputArtikel();
    $errors = validasiArtikel($data);
    if (!$errors) {
        try {
            $db = new Database();
            if ($db->insertArtikel($data["judul"], $data["kategori"], $data["status"],
                                   implode(",", $data["tag"]), $data["isi"])) {
                $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
                header("Location: " . $base . "/artikel/index");
                exit;
            }
            $errors["umum"] = "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors["umum"] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
if (isset($errors["umum"])) {
    echo '<p class="gagal">' . htmlspecialchars($errors["umum"], ENT_QUOTES, "UTF-8") . '</p>';

}   
$form = buatFormArtikel("Simpan");
$form->setValues($data);
$form->setErrors($errors);
$form->displayForm();
