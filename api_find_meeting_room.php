<?php
require 'db_connect.php';
// Set content type to JSON
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve input data from POST request
    $data = json_decode(file_get_contents('php://input'), true);

    // Check if input data is received
    if (isset($data['topic']) && isset($data['attendees'])) {
        $selectedTopicId = $data['topic'];
        $selectedAttendees = $data['attendees'];
        $meetingDate = $data['meetingDate'];
        $startTime = $data['startTime'];
        $endTime = $data['endTime'];

        // Example function to find meeting rooms based on topic and attendees
        $meetingRooms = findMeetingRooms($selectedTopicId, $selectedAttendees, $meetingDate, $startTime, $endTime);

        // Send response with meeting rooms data
        echo json_encode([
            'status' => 'success',
            'meeting_rooms' => json_decode($meetingRooms)
        ]);
    } else {
        // Send response with error if required data is missing
        echo json_encode([
            'status' => 'error',
            'message' => 'Missing required parameters'
        ]);
    }
} else {
    // Send response with error if request method is not POST
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}
// Function to find meeting rooms based on topic and attendees
function findMeetingRooms($topicId, $attendees, $meetingDate, $startTime, $endTime): false|string
{
    $attendees_str = implode(', ', $attendees);
    global $pdo;
    try {
        $attendees_amount = count($attendees);
        $sql = "
        SELECT 
            R.id,
            R.name,
            R.capacity,
            R.location,
            IF(R.id IN (SELECT
                        M.id
                    FROM meeting_room M
                    WHERE M.capacity >= :attendees_amount
                      AND M.id IN (
                          SELECT room_id
                          FROM position_map_room
                          WHERE position_id = (SELECT id FROM position WHERE id IN (SELECT position FROM system_users WHERE id IN ($attendees_str)) ORDER BY priority, id LIMIT 1)
                            AND room_id IN (
                                SELECT room_id
                                FROM meeting_topic_map_room
                                WHERE topic_id = :topic_id
                            )
                      )), 'Y', 'N') recommend
        FROM meeting_room R 
        WHERE R.id NOT IN (SELECT room_id FROM (SELECT room_id,
                                                         IFNULL((STR_TO_DATE(start_time, '%H:%i') = STR_TO_DATE(:end_time_c, '%H:%i') || STR_TO_DATE(end_time, '%H:%i') = STR_TO_DATE(:start_time_c, '%H:%i')), 0) as a1,
                                                         STR_TO_DATE(CONCAT(meeting_date, start_time), '%d/%m/%Y%H:%i'),
                                                         STR_TO_DATE(CONCAT(meeting_date, end_time), '%d/%m/%Y%H:%i')
                                                  FROM reserve_meeting
                                                  WHERE meeting_date = :meeting_date
                                                    AND status != 'REJECTED'
                                                    AND (
                                                        STR_TO_DATE(start_time, '%H:%i') BETWEEN STR_TO_DATE(:start_time_2, '%H:%i') AND STR_TO_DATE(:end_time_2, '%H:%i')
                                                            OR
                                                        STR_TO_DATE(end_time, '%H:%i') BETWEEN STR_TO_DATE(:start_time_3, '%H:%i') AND STR_TO_DATE(:end_time_3, '%H:%i')
                                                            OR
                                                        STR_TO_DATE(:start_time, '%H:%i') BETWEEN STR_TO_DATE(start_time, '%H:%i') AND STR_TO_DATE(end_time, '%H:%i')
                                                            OR
                                                        STR_TO_DATE(:end_time, '%H:%i') BETWEEN STR_TO_DATE(start_time, '%H:%i') AND STR_TO_DATE(end_time, '%H:%i'))) AS dat_01
                                            WHERE dat_01.a1 = 0) 
        
        ORDER BY recommend DESC, R.id
        ";

        // Prepare and execute the query
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':attendees_amount', $attendees_amount, PDO::PARAM_INT);
        $stmt->bindParam(':topic_id', $topicId, PDO::PARAM_INT);
        $stmt->bindParam(':meeting_date', $meetingDate, PDO::PARAM_STR);
        $stmt->bindParam(':start_time', $startTime, PDO::PARAM_STR);
        $stmt->bindParam(':start_time_c', $startTime, PDO::PARAM_STR);
        $stmt->bindParam(':end_time', $endTime, PDO::PARAM_STR);
        $stmt->bindParam(':end_time_c', $endTime, PDO::PARAM_STR);
        $stmt->bindParam(':start_time_2', $startTime, PDO::PARAM_STR);
        $stmt->bindParam(':end_time_2', $endTime, PDO::PARAM_STR);
        $stmt->bindParam(':start_time_3', $startTime, PDO::PARAM_STR);
        $stmt->bindParam(':end_time_3', $endTime, PDO::PARAM_STR);

        $stmt->execute();

        // Fetch all results as an associative array
        $available_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);


        $debug_sql = $sql;
        $debug_sql = str_replace(':attendees_amount', $pdo->quote($attendees_amount), $debug_sql);
        $debug_sql = str_replace(':topic_id', $pdo->quote($topicId), $debug_sql);
        $debug_sql = str_replace(':meeting_date', $pdo->quote($meetingDate), $debug_sql);
        $debug_sql = str_replace(':start_time', $pdo->quote($startTime), $debug_sql);
        $debug_sql = str_replace(':end_time_c', $pdo->quote($endTime), $debug_sql);
        $debug_sql = str_replace(':end_time', $pdo->quote($endTime), $debug_sql);
// Print the debug SQL query
//        echo "available_rooms: " . json_encode($available_rooms);
//        echo json_encode($attendees);
//        echo $attendees_str;
//        echo "Debug SQL: " . $debug_sql . PHP_EOL;

        // Return JSON string
        return json_encode(['available_rooms' => $available_rooms]);

    } catch (PDOException $e) {
        // Handle query execution errors
        return json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
}