<?php
require 'koneksi.php';
header('Content-Type: application/json');

$id_buku = isset($_GET['id_buku']) ? (int)$_GET['id_buku'] : 0;

if ($id_buku <= 0) {
    echo json_encode([]);
    exit;
}

$reviews = [];
$sql = "SELECT reviewer_name, review_text, rating, created_at 
        FROM book_reviews 
        WHERE id_buku = ? 
        ORDER BY created_at DESC";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_buku);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $row['rating'] = intval($row['rating']);
    $reviews[] = $row;
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

echo json_encode($reviews);
