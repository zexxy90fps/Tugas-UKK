<?php

/**
 * check.php
 * 
 * Endpoint GET — cek status login saat ini.
 * Digunakan oleh frontend untuk validasi session.
 * 
 * Response:
 *   { "status": true, "message": "Sudah login", "data": { user... } }
 *   { "status": false, "message": "Belum login", "data": null }
 */

session_start();

require_once __DIR__ . '/../helpers/response.php';

header('Content-Type: application/json');

// Hanya izinkan method GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonError(405, 'Method tidak diizinkan');
}

// Cek status session
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    jsonError(401, 'Belum login atau sesi telah berakhir');
}

// Return data user saat ini
$userData = [
    'user_id'   => $_SESSION['user_id'],
    'username'  => $_SESSION['username'],
    'nama'      => $_SESSION['nama'],
    'role'      => $_SESSION['role'],
    'user_type' => $_SESSION['user_type'],
];

jsonResponse(true, 'Sudah login', $userData, 200);