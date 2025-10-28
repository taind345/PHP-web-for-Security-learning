<?php
session_start();
$upload_dir = "uploads/";
$max_file_size = 5 * 1024 * 1024; // 5MB

// Fake user database for demo
$users = [
    'admin' => 'password123',
    'hr' => 'hr123',
    'user' => 'user123'
];
?>
