<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function intdEmail(): PHPMailer
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';             // Specify main and backup SMTP servers
    $mail->SMTPAuth = true;                     // Enable SMTP authentication
//        $mail->Username = 'pichsinee.c@stin.ac.th'; // SMTP username
    $mail->Username = 'roomreserve@stin.ac.th';
    $mail->Password = 'qahy wbnx mqjs ieyg';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587; // TCP port to connect to
    $mail->CharSet = 'UTF-8'; // Ensure UTF-8 encoding
    $mail->Encoding = 'base64'; // Use base64 encoding
    $mail->setFrom('pichsinee.c@stin.ac.th', 'ระบบจองห้องประชุม');

    return $mail;
}
function sendNotification($recipients, $meetingDetails): void
{
    try {
        $mail = intdEmail();
        foreach ($recipients as $to) {
            $mail->addAddress($to);
        }

        $mail->isHTML(true);
        $mail->Subject = 'มีการขอจองห้องประชุม ของการประชุม ' . $meetingDetails['topic'];
        $mail->Body    = '<b>มีการขอจองห้องประชุม ของการประชุม ' . $meetingDetails['topic'] . '</b><br>'.
            '<b> วัน </b>'. $meetingDetails['meeting_date'] . ' เวลา ' . $meetingDetails['start_time'] . ' ถึง ' . $meetingDetails['end_time'] . '<br>' .
            '<b> สถานที่ </b>' . $meetingDetails['location'] . '<br>';
        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

function sendReject($recipients, $meetingDetails, $reason): void
{
    try {
        $mail = intdEmail();
        foreach ($recipients as $to) {
            $mail->addAddress($to);
        }

        $mail->isHTML(true);
        $mail->Subject = 'ไม่อนุมัติการจองห้อง ของการประชุม ' . $meetingDetails['topic'];
        $mail->Body    = '<b>ไม่อนุมัติการจองห้อง ของการประชุม ' . $meetingDetails['topic'] . '</b><br>'.
            '<b> วัน </b>'. $meetingDetails['meeting_date'] . ' เวลา ' . $meetingDetails['start_time'] . ' ถึง ' . $meetingDetails['end_time'] . '<br>' .
            '<b> สถานที่ </b>' . $meetingDetails['location'] . '<br>' .
            '<b> เนืองจาก </b>' . $reason;
        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

function sendCalendarInvite($recipients, $meetingDetails, $meetingFiles = []): void
{
    global $pdo;
    try {
        $mail = intdEmail();
        foreach ($recipients as $to) {
            $mail->addAddress($to);
        }

        $mail->addStringAttachment(generateICS($meetingDetails), 'meeting.ics', 'base64', 'text/calendar');

        // Attach files if available
        foreach ($meetingFiles as $file) {
            $mail->addStringAttachment($file['file_content'], $file['file_name'], 'base64', $file['file_type']);
        }

        $mail->isHTML(true);
        $mail->Subject = 'ขอเชิญเข้าประชุม ' . $meetingDetails['topic'];
        $mail->Body = '<b>ขอเชิญเข้าประชุม ' . $meetingDetails['topic'] . '</b><br>' .
            '<b> วัน </b>' . $meetingDetails['meeting_date'] . ' เวลา ' . $meetingDetails['start_time'] . ' ถึง ' . $meetingDetails['end_time'] . '<br>' .
            '<b> ห้อง </b>' . $meetingDetails['room_name'] . '<br>' .
            '<b> สถานที่ </b>' . $meetingDetails['location'];
        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}


function generateICS($meetingDetails): string
{
    // Extract meeting details from the provided associative array
    $summary = htmlspecialchars($meetingDetails['topic']);
    $description = "This is a meeting description for " . $meetingDetails['topic'];
    $location = htmlspecialchars($meetingDetails['room_name'] . $meetingDetails['location']);

    // Create a DateTime object with the local time
    $localTimezone = new DateTimeZone('Asia/Bangkok'); // Adjust according to your local timezone
    $startTimeLocal = new DateTime($meetingDetails['meeting_date'] . ' ' . $meetingDetails['start_time'], $localTimezone);
    $endTimeLocal = new DateTime($meetingDetails['meeting_date'] . ' ' . $meetingDetails['end_time'], $localTimezone);

    // Convert local time to UTC
    $startTimeLocal->setTimezone(new DateTimeZone('UTC'));
    $endTimeLocal->setTimezone(new DateTimeZone('UTC'));

    // Format the start and end times in the required ICS format
    $dtstart = $startTimeLocal->format('Ymd\THis\Z');
    $dtend = $endTimeLocal->format('Ymd\THis\Z');
    $dtstamp = (new DateTime())->format('Ymd\THis\Z');
    $uid = uniqid(); // Unique identifier for the event

    // Generate ICS content
    $icsContent = <<<ICS
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Your Company//NONSGML v1.0//EN
BEGIN:VEVENT
UID:{$uid}
DTSTAMP:{$dtstamp}
DTSTART:{$dtstart}
DTEND:{$dtend}
SUMMARY:{$summary}
DESCRIPTION:{$description}
LOCATION:{$location}
END:VEVENT
END:VCALENDAR
ICS;

    return $icsContent; // Return the ICS content as a string
}