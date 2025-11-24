<?php
require 'db_connect.php';
global $pdo;

$file_name = $_GET['file_name'];

// Fetch the file content from the database
$stmt = $pdo->prepare("SELECT file_content, file_type FROM reserve_meeting_files WHERE file_name = :file_name AND file_type = 'application/pdf'");
$stmt->bindParam(':file_name', $file_name, PDO::PARAM_STR);
$stmt->execute();
$file = $stmt->fetch(PDO::FETCH_ASSOC);

if ($file) {
    header('Content-Type: ' . $file['file_type']);
    header('Content-Disposition: inline; filename="' . $file_name . '"');
    echo $file['file_content'];
} else {
    echo "File not found or not a PDF.";
}