<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");

if (!empty($_SESSION["flash"])) {
    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);
}
?>
<div class="page-head">
    <h2>Daftar Artikel</h2>
    <a class="btn" href="<?= $h($base) ?>/artikel/tambah">+ Tambah Artikel</a>
</div>

<?php if (!empty($flash)): ?>
    <p class="sukses"><?= $h($flash) ?></p>
<?php endif; ?>
<div class="search-bar">
    <label class="field-label" for="keyword">Cari artikel</label>
    <input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off">
</div>
<p id="status" aria-live="polite"></p>

<div class="table-wrap">
<table class="data">
    <thead>
        <tr>
            <th class="col-no">No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="article-list" data-base="<?= $h($base) ?>"></tbody>
</table>
</div>
<nav id="pagination" class="pagination" aria-label="Navigasi halaman"></nav>
<?php $jsFile = __DIR__ . "/../../assets/js/artikel-list.js"; ?>
<script src="<?= $h($base) ?>/assets/js/artikel-list.js?v=<?= filemtime($jsFile) ?>"></script>
