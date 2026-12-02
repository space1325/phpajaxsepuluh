<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';

    if ($nama === '') {
        http_response_code(400);
        echo "Input nama tidak boleh kosong!";
    } else {
        echo "Halo, " . htmlspecialchars($nama) . "! Selamat datang di AJAX!";
    }
} else {
    http_response_code(405);
    echo "Metode tidak diizinkan.";
}