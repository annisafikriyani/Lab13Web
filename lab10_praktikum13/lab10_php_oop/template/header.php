<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular PHP</title>
<?php $cssFile = __DIR__ . "/../assets/style.css"; ?>
<link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/assets/style.css?v=<?= is_file($cssFile) ? filemtime($cssFile) : 1 ?>">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <h1 class="brand">🌸 Aplikasi Modular PHP</h1>
        <?php if (Auth::check()): ?>
            <span class="user-chip"><?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?></span>
        <?php endif; ?>
    </div>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main class="content">