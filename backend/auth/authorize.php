<?php

/**
 * authorize.php
 * 
 * Middleware auth — di-include oleh controller lain.
 * Cara pakai:
 *   require_once __DIR__ . '/../auth/authorize.php';
 *   $currentUser = authorize();              // semua role yang login
 *   $currentUser = authorize(['admin']);     // hanya admin
 *   $currentUser = authorize(['admin','bk']); // admin atau bk
 */

require_once __DIR__ . '/../helpers/response.php';

function authorize(array $allowedRoles = []): array
{
    // Pastikan session sudah dimulai
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Cek apakah sudah login
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        jsonError(401, 'Belum login atau sesi telah berakhir');
    }

    // Cek role jika ada restriction
    if (!empty($allowedRoles) && !in_array($_SESSION['role'], $allowedRoles, true)) {
        jsonError(403, 'Anda tidak memiliki akses ke halaman ini');
    }

    // Return data session user saat ini
    return [
        'user_id'   => $_SESSION['user_id'],
        'username'  => $_SESSION['username'],
        'nama'      => $_SESSION['nama'],
        'role'      => $_SESSION['role'],
        'user_type' => $_SESSION['user_type'],
    ];
}
