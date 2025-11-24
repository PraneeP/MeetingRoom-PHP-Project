<?php
global $pdo;
require 'db_connect.php';
header("Content-Type: application/json");

try {

// Get JSON data from POST request
    $data = json_decode(file_get_contents("php://input"), true);

// Extract data
    $meeting_date = $data['meeting_date'];
    $start_time = $data['start_time'];
    $end_time = $data['end_time'];
    $topic = $data['topic'];
    $meeting_topic = $data['meeting_topic'];
    $user_reserve = $data['user'];
    $selectedAttendees = $data['selectedAttendees'];
    $externalList = $data['externalList'];
    $selectedEquipment = $data['selectedEquipment'];
    $selectedFood = $data['selectedFood'];
    $selectedRoom = $data['selectedRoom'];
    $sql = "INSERT INTO reserve_meeting (meeting_date, start_time, end_time, topic, meeting_topic, room_id, user_reserve) 
                VALUES (:meeting_date, :start_time, :end_time, :topic, :meeting_topic, :room_id, :user_reserve)";
    $stmt = $pdo->prepare($sql);

    // Bind parameters
    $stmt->bindParam(':meeting_date', $meeting_date);
    $stmt->bindParam(':start_time', $start_time);
    $stmt->bindParam(':end_time', $end_time);
    $stmt->bindParam(':topic', $topic);
    $stmt->bindParam(':meeting_topic', $meeting_topic);
    $stmt->bindParam(':room_id', $selectedRoom['id'], PDO::PARAM_INT);
    $stmt->bindParam(':user_reserve', $user_reserve);

    // Execute the statement
    $result = $stmt->execute();

    if ($result) {

        $uploadDir = '_file_uploads/'; // Define your upload directory
        $uploadedFiles = [];

        if (!empty($_FILES['file_upload'])) {
            foreach ($_FILES['file_upload']['name'] as $key => $filename) {
                $tmpFilePath = $_FILES['file_upload']['tmp_name'][$key];

                if ($tmpFilePath != "") {
                    $newFilePath = $uploadDir . basename($filename);
                    if (move_uploaded_file($tmpFilePath, $newFilePath)) {
                        $uploadedFiles[] = $newFilePath;
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Failed to upload file: ' . $filename]);
                        exit;
                    }
                }
            }
        }

        $meeting_id = $pdo->lastInsertId(); // Get the last inserted ID

        // Insert attendees
        foreach ($selectedAttendees as $attendee_id) {
            $sql = "INSERT INTO reserve_meeting_attendees (meeting_id, attendee_id) VALUES (:meeting_id, :attendee_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':meeting_id', $meeting_id);
            $stmt->bindParam(':attendee_id', $attendee_id, PDO::PARAM_INT);
            $stmt->execute();
        }

        // Insert external contacts
        foreach ($externalList as $external) {
            $fullname = $external['fullname'];
            $position = $external['position'];
            $department = $external['department'];
            $email = $external['email'];

            $sql = "INSERT INTO reserve_meeting_external (meeting_id, fullname, position, department, email) 
                        VALUES (:meeting_id, :fullname, :position, :department, :email)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':meeting_id', $meeting_id);
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':position', $position);
            $stmt->bindParam(':department', $department);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
        }

        // Insert equipment
        foreach ($selectedEquipment as $equipment_id) {
            $sql = "INSERT INTO reserve_meeting_equipment (meeting_id, equipment_id) VALUES (:meeting_id, :equipment_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':meeting_id', $meeting_id);
            $stmt->bindParam(':equipment_id', $equipment_id, PDO::PARAM_INT);
            $stmt->execute();
        }

        // Insert food
        foreach ($selectedFood as $food_id) {
            $sql = "INSERT INTO reserve_meeting_food (meeting_id, food_id) VALUES (:meeting_id, :food_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':meeting_id', $meeting_id);
            $stmt->bindParam(':food_id', $food_id, PDO::PARAM_INT);
            $stmt->execute();
        }

        echo json_encode(["status" => "success", "message" => "Meeting saved successfully!", "meeting_id" => $meeting_id]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error executing statement."]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}