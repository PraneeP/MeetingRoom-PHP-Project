<?php
global $pdo;
require 'db_connect.php';
require '_sent_mail.php';
header("Content-Type: application/json");


$method = $_SERVER['REQUEST_METHOD'];
$data = getJsonInput();
$id = $data['id'] ?? null;
$reason = $data['reason'] ?? null;

if ($id === null) {
    echo json_encode(['status' => 'error', 'message' => 'ID is missing.']);
    return;
}


switch ($method) {

    case 'POST':
        if (isset($_GET['action'])) {
            $action = $_GET['action'];
            // Approve action
            if ($action === 'approve') {
                handleApprove($id);
            }
            // Reject action
            else if ($action === 'reject') {
                handleReject($id, $reason);
            }
            else if ($action === 'reserve_notification') {
                handleNotification($id);
            }
            else {
                echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No action specified.']);
        }
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
        break;
}
function getJsonInput() {
    $input = file_get_contents('php://input');
    return json_decode($input, true);
}
function handleApprove(int $id): void
{
    global $pdo;
    $stmt = $pdo->prepare("UPDATE reserve_meeting SET status = 'APPROVED', last_update_dt = NOW() WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    if ($stmt->execute()) {
        emailInvitation($id);
        echo json_encode(['status' => 'success', 'message' => 'Approved successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Approval failed.']);
    }
}

function handleReject(int $id, string $reason): void
{
    global $pdo;
    $stmt = $pdo->prepare("UPDATE reserve_meeting SET status = 'REJECTED', reason = :reason, last_update_dt = NOW() WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':reason', $reason, PDO::PARAM_STR);
    if ($stmt->execute()) {
        emailReject($id, $reason);
        echo json_encode(['status' => 'success', 'message' => 'Rejected successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Rejection failed.']);
    }
}


function emailInvitation(int $meetingId): void
{
    global $pdo;

    try {
        $sql = "
            SELECT DISTINCT email
            FROM (
                SELECT U.email
                FROM reserve_meeting_attendees A
                INNER JOIN reserve_meeting T ON A.meeting_id = T.id
                INNER JOIN system_users U ON A.attendee_id = U.id
                WHERE T.id = :meeting_id1
    
                UNION
    
                SELECT E.email
                FROM reserve_meeting_external E
                WHERE LENGTH(TRIM(E.email)) > 3
                AND E.meeting_id = :meeting_id2
            ) AS DAT_01
        ";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':meeting_id1', $meetingId, PDO::PARAM_INT);
        $stmt->bindParam(':meeting_id2', $meetingId, PDO::PARAM_INT);
        $stmt->execute();
        $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);


        $debug_sql = $sql;
        $debug_sql = str_replace(':meeting_id1', $pdo->quote($meetingId), $debug_sql);
        $debug_sql = str_replace(':meeting_id2', $pdo->quote($meetingId), $debug_sql);

//        echo "Debug SQL: " . $debug_sql . PHP_EOL;


        // Check if emails are found and prepare recipients
        $recipients = $emails ?: [];

        // Fetch the meeting details
        $stmt = $pdo->prepare("
            SELECT
                CONCAT(M.meeting_topic) topic,
                DATE_FORMAT(STR_TO_DATE(M.meeting_date, '%d/%m/%Y'), '%Y-%m-%d') meeting_date,
                CONCAT(M.start_time, ':00') start_time,
                CONCAT(M.end_time, ':00') end_time,
                R.name room_name,
                R.location location
            FROM reserve_meeting M
            INNER JOIN meeting_room R ON M.room_id = R.id
            INNER JOIN meeting_topic T ON M.topic = T.id
            WHERE M.id = :meeting_id
        ");
        $stmt->bindParam(':meeting_id', $meetingId, PDO::PARAM_INT);
        $stmt->execute();
        $meetingDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("
            SELECT file_name, file_content, file_type
            FROM reserve_meeting_files
            WHERE meeting_id = :meeting_id
        ");
        $stmt->bindParam(':meeting_id', $meetingId, PDO::PARAM_INT);
        $stmt->execute();
        $meetingFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Send calendar invitation
        if ($meetingDetails) {
            sendCalendarInvite($recipients, $meetingDetails, $meetingFiles);
        } else {
            echo "Error: No meeting details found.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}


function emailReject(int $meetingId, string $reason): void
{
    global $pdo;

    try {
        // Prepare and execute the query to fetch distinct email addresses
        $stmt = $pdo->prepare("SELECT U.email FROM reserve_meeting M INNER JOIN system_users U ON M.user_reserve = U.username 
            WHERE M.id = :meeting_id
        ");

        $stmt->bindParam(':meeting_id', $meetingId, PDO::PARAM_INT);
        $stmt->execute();
        $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Check if emails are found and prepare recipients
        $recipients = $emails ?: [];

        // Fetch the meeting details
        $stmt = $pdo->prepare("
            SELECT
                CONCAT(M.meeting_topic) topic,
                DATE_FORMAT(STR_TO_DATE(M.meeting_date, '%d/%m/%Y'), '%Y-%m-%d') meeting_date,
                CONCAT(M.start_time, ':00') start_time,
                CONCAT(M.end_time, ':00') end_time,
                R.name room_name,
                R.location location
            FROM reserve_meeting M
            INNER JOIN meeting_room R ON M.room_id = R.id
            INNER JOIN meeting_topic T ON M.topic = T.id
            WHERE M.id = :meeting_id
        ");
        $stmt->bindParam(':meeting_id', $meetingId, PDO::PARAM_INT);
        $stmt->execute();
        $meetingDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($meetingDetails) {
            sendReject($recipients, $meetingDetails, $reason);
        } else {
            echo "Error: No meeting details found.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function handleNotification(int $meetingId): void
{
    global $pdo;

    try {
        // Prepare and execute the query to fetch distinct email addresses
        $stmt = $pdo->prepare(" SELECT DISTINCT U.email FROM system_users U WHERE U.role = 'ADMIN' ");
        $stmt->execute();
        $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Check if emails are found and prepare recipients
        $recipients = $emails ?: [];

        // Fetch the meeting details
        $stmt = $pdo->prepare("
            SELECT
                CONCAT(M.meeting_topic) topic,
                DATE_FORMAT(STR_TO_DATE(M.meeting_date, '%d/%m/%Y'), '%Y-%m-%d') meeting_date,
                CONCAT(M.start_time, ':00') start_time,
                CONCAT(M.end_time, ':00') end_time,
                R.name room_name,
                R.location location
            FROM reserve_meeting M
            INNER JOIN meeting_room R ON M.room_id = R.id
            INNER JOIN meeting_topic T ON M.topic = T.id
            WHERE M.id = :meeting_id
        ");
        $stmt->bindParam(':meeting_id', $meetingId, PDO::PARAM_INT);
        $stmt->execute();
        $meetingDetails = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($meetingDetails) {
            sendNotification($recipients, $meetingDetails);
        } else {
            echo "Error: No meeting details found.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}