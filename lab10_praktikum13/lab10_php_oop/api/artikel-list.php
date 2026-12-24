<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function kirim($kode, $isi)
{
    http_response_code($kode);
    echo json_encode($isi, JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../class/Auth.php';
require_once __DIR__ . '/../class/Database.php';

// Hanya pengguna yang sudah login
if (!Auth::check()) kirim(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
session_write_close();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    kirim(405, ['success' => false, 'message' => 'Metode tidak diizinkan.']);
}

$q = $_GET['q'] ?? '';
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!is_string($q) || $page === false) {
    kirim(400, ['success' => false, 'message' => 'Parameter tidak valid.']);
}

try {
    $db = new Database();
    kirim(200, ['success' => true] + $db->searchArtikel(trim($q), $page));
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
