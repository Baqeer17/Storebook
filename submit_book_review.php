<?php
require 'koneksi.php';
header('Content-Type: application/json');

// Log untuk debugging
error_log("POST data: " . print_r($_POST, true));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$id_buku = isset($_POST['id_buku']) ? (int)$_POST['id_buku'] : 0;
$reviewer_name = isset($_POST['reviewer_name']) ? trim($_POST['reviewer_name']) : '';
$review_text = isset($_POST['review_text']) ? trim($_POST['review_text']) : '';
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;

// Validasi detail
$errors = [];
if ($id_buku <= 0) $errors[] = "ID buku tidak valid";
if (empty($reviewer_name)) $errors[] = "Nama tidak boleh kosong";
if (empty($review_text)) $errors[] = "Ulasan tidak boleh kosong";
if ($rating < 1 || $rating > 5) $errors[] = "Rating harus antara 1-5";

if (!empty($errors)) {
    echo json_encode(['status' => 'error', 'message' => implode(', ', $errors), 'data' => $_POST]);
    exit;
}

// Cek koneksi database
if (!$koneksi) {
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal: ' . mysqli_connect_error()]);
    exit;
}

// Insert review
$sql = "INSERT INTO book_reviews (id_buku, reviewer_name, review_text, rating) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Prepare statement gagal: ' . mysqli_error($koneksi)]);
    exit;
}

mysqli_stmt_bind_param($stmt, "issi", $id_buku, $reviewer_name, $review_text, $rating);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'success', 'message' => 'Review berhasil ditambahkan']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal execute: ' . mysqli_stmt_error($stmt)]);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
