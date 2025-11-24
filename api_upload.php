<?php
global $pdo;
require 'db_connect.php';
header("Content-Type: application/json");

try {
    // Check if files are uploaded
    if (!empty($_FILES['files']) && isset($_POST['meeting_id'])) {
        $meeting_id = intval($_POST['meeting_id']);
        $uploadedFiles = [];

        foreach ($_FILES['files']['tmp_name'] as $key => $tmpFilePath) {
            if ($tmpFilePath != "") {
                $fileName = $_FILES['files']['name'][$key];
                $fileSize = $_FILES['files']['size'][$key];
                $fileType = $_FILES['files']['type'][$key];
                $fileContent = file_get_contents($tmpFilePath); // Read the file content

                // Insert file into BLOB column
                $sql = "INSERT INTO reserve_meeting_files (meeting_id, file_name, file_size, file_type, file_content) 
                        VALUES (:meeting_id, :file_name, :file_size, :file_type, :file_content)";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':meeting_id', $meeting_id, PDO::PARAM_INT);
                $stmt->bindParam(':file_name', $fileName);
                $stmt->bindParam(':file_size', $fileSize, PDO::PARAM_INT);
                $stmt->bindParam(':file_type', $fileType);
                $stmt->bindParam(':file_content', $fileContent, PDO::PARAM_LOB); // BLOB parameter

                if ($stmt->execute()) {
                    $uploadedFiles[] = $fileName;
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to upload file: ' . $fileName]);
                    exit;
                }
            }
        }

        echo json_encode(['status' => 'success', 'message' => 'Files uploaded successfully!', 'uploaded_files' => $uploadedFiles]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No files were uploaded or meeting ID is missing.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
