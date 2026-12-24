<?php
$menu = Auth::check()
    ? [
        ["dashboard/index", "/dashboard/index", "Dashboard"],
        ["artikel/index",   "/artikel/index",   "Daftar Artikel"],
        ["artikel/tambah",  "/artikel/tambah",  "Tambah Artikel"],
        ["auth/logout",     "/auth/logout",     "Logout"],
      ]
    : [
        ["auth/login",    "/auth/login",    "Login"],
        ["auth/register", "/auth/register", "Registrasi"],
      ];
?>
<nav class="sidebar">
<?php foreach ($menu as [$key, $url, $label]): ?>
    <a href="<?= htmlspecialchars($base . $url) ?>"<?= ($routeKey ?? "") === $key ? ' class="active"' : '' ?>><?= $label ?></a>
<?php endforeach; ?>
</nav>