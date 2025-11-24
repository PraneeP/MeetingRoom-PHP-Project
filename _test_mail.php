<?php
require '_sent_mail.php';
$recipients = ['yokel.99@gmail.com', 'yokel.99@gmail.com'];
$meetingDetails = [
    'topic' => 'Project Kickoff Meeting Jaaaaaa',
    'meeting_date' => '2024-09-10',
    'start_time' => '10:00:00',
    'end_time' => '11:00:00',
    'room_name' => 'Conference Room A',
    'location' => '123 Main Street, City'
];
sendCalendarInvite($recipients, $meetingDetails);