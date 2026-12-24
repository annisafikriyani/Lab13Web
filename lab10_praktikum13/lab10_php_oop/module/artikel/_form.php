<?php
// Helper bersama untuk halaman tambah & ubah (bukan route, tidak ada di whitelist)
if (!function_exists('buatFormArtikel')) {

    function daftarKategori() { return ["Teknologi", "Pendidikan", "Olahraga", "Lainnya"]; }
    function daftarTag()      { return ["PHP", "OOP", "MySQL", "Web"]; }

    function buatFormArtikel($submit)
    {
        $kategori = array_combine(daftarKategori(), daftarKategori());
        $tag = array_combine(daftarTag(), daftarTag());
        $form = new Form("", $submit);
        $form->addField("judul", "Judul", "text", [], ["required" => true]);
        $form->addField("kategori", "Kategori", "select", $kategori);
        $form->addField("status", "Status", "radio", ["draft" => "Draft", "publish" => "Publish"]);
        $form->addField("tag", "Tag", "checkbox", $tag);
        $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
        return $form;
    }

    function ambilInputArtikel()
    {
        $tag = $_POST["tag"] ?? [];
        if (!is_array($tag)) $tag = [];
        return [
            "judul"    => trim($_POST["judul"] ?? ""),
            "kategori" => trim($_POST["kategori"] ?? ""),
            "status"   => trim($_POST["status"] ?? ""),
            "tag"      => array_values(array_intersect($tag, daftarTag())),
            "isi"      => trim($_POST["isi"] ?? "")
        ];
    }

    function validasiArtikel($d)
    {
        $e = [];
        if ($d["judul"] === "") $e["judul"] = "Judul wajib diisi.";
        elseif (strlen($d["judul"]) > 200) $e["judul"] = "Judul maksimal 200 karakter.";
        if (!in_array($d["kategori"], daftarKategori(), true)) $e["kategori"] = "Kategori tidak valid.";
        if (!in_array($d["status"], ["draft", "publish"], true)) $e["status"] = "Pilih status artikel.";
        if ($d["isi"] === "") $e["isi"] = "Isi artikel wajib diisi.";
        return $e;
    }
}
