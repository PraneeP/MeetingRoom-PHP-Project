<?php
global $pdo;
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to the login page
    header("Location: login.php");
    exit;
}
$meeting_data = [];
require 'db_connect.php';
$room = null;

$stmt = $pdo->query("SELECT * FROM meeting_room M");
$meeting_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$meeting_room = $_POST['meeting_room'] ?? '-1';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $query = "
            SELECT M.id,
                R.name AS meeting_room,
                M.meeting_date,
                CONCAT(M.start_time, ' - ', M.end_time) AS meeting_time,
                T.name AS topic_name,
                M.meeting_topic AS meeting_name,
                ((SELECT COUNT(*) FROM reserve_meeting_attendees DAT WHERE M.id = DAT.meeting_id) + (SELECT COUNT(*) FROM reserve_meeting_external DAT WHERE M.id = DAT.meeting_id) ) AS attenders_amount,
                CONCAT(U.name, ' ', U.last_name) AS booker
            FROM reserve_meeting M INNER JOIN system_users U ON M.user_reserve = U.username
            LEFT OUTER JOIN meeting_topic T ON M.topic = T.id
            INNER JOIN meeting_room R ON M.room_id = R.id
            WHERE STR_TO_DATE(M.meeting_date, '%d/%m/%Y') BETWEEN STR_TO_DATE(:start_date, '%d/%m/%Y') AND STR_TO_DATE(:end_date, '%d/%m/%Y')
                AND M.status = 'APPROVED'
                AND (:meeting_room_1 = '-1' OR M.room_id = :meeting_room_2)
            ORDER BY STR_TO_DATE(M.meeting_date, '%d/%m/%Y')
        ";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->bindParam(':meeting_room_1', $meeting_room);
    $stmt->bindParam(':meeting_room_2', $meeting_room);
    $stmt->execute();
    $meeting_data = $stmt->fetchAll(PDO::FETCH_ASSOC);



}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include '_template_header.php'; ?>
    <!-- Custom Stylesheet -->
    <link href="./plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
    <!-- Page plugins css -->
    <link href="./plugins/clockpicker/dist/jquery-clockpicker.min.css" rel="stylesheet">
    <!-- Date picker plugins css -->
    <link href="./plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet">
    <!-- Daterange picker plugins css -->
    <link href="./plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
    <link href="./plugins/tables/css/datatable/dataTables.bootstrap4.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
</head>

<body>

        <?php include '_template_menu.php'; ?>


        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->

            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-body">
                                    <h4 class="card-title">รายละเอียดการประชุม</h4>
                                    <form method="POST">
                                        <div class="row form-material">
                                            <div class="col-md-6">
                                                <label class="m-t-20">ห้องประชุม</label>
                                                <select id="meeting_room" name="meeting_room" class="form-control">
                                                    <option value="-1" <?php echo ($meeting_room == '-1') ? 'selected' : ''; ?>>ทั้งหมด</option>
                                                    <?php foreach ($meeting_rooms as $room): ?>
                                                        <option value="<?php echo htmlspecialchars($room['id']); ?>" <?php echo ($meeting_room == $room['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($room['name']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="m-t-20">จากวันที่</label>
                                                <input type="text" class="form-control" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="m-t-20">ถึงวันที่</label>
                                                <input type="text" class="form-control" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <br>
                                                <input type="submit" class="btn btn-primary" id="btn_process" value="ค้นหาข้อมูล">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="active-member">
                                    <div class="table-responsive">
                                        <table class="table table-xs mb-0 table-striped table-bordered">
                                            <thead>
                                            <tr>
                                                <th>วันที่ประชุม</th>
                                                <th>เวลา</th>
                                                <th>ห้องประชุม</th>
                                                <th>หัวข้อ</th>
                                                <th>เรื่อง</th>
                                                <th>จำนวนผู้เข้าประชุม</th>
                                                <th>ผู้จอง</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($meeting_data as $dat): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($dat['meeting_date'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['meeting_time'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['meeting_room'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['topic_name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['meeting_name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['attenders_amount'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['booker'] ?? ''); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <button id="exportBtn" class="btn btn-success">Export</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

<!--                <div class="row">-->
<!--                    <div class="col-lg-12">-->
<!--                        <div class="card">-->
<!--                            <div class="card-body">-->
<!--                                <div class="active-member">-->
<!--                                    <div class="table-responsive">-->
<!--                                        <h3>สถิติการจองห้องประชุม</h3>-->
<!--                                        <table class="table table-xs mb-0 table-striped table-bordered zero-configuration">-->
<!--                                            <thead>-->
<!--                                            <tr>-->
<!--                                                <th>ชื่อห้องประชุม</th>-->
<!--                                                <th>ความจุ (ที่นั่ง)</th>-->
<!--                                                <th>สถานที่</th>-->
<!--                                                <th>ขอจองทั้งหมด</th>-->
<!--                                                <th>รออนุมัติ</th>-->
<!--                                                <th>อนุมัติ</th>-->
<!--                                                <th>ไม่อนุมัติ</th>-->
<!--                                            </tr>-->
<!--                                            </thead>-->
<!---->
<!--                                            <tbody>-->
<!--                                            --><?php //foreach ($meeting_rooms as $room): ?>
<!--                                                <tr>-->
<!--                                                    <td>--><?php //echo htmlspecialchars($room['name']); ?><!--</td>-->
<!--                                                    <td>--><?php //echo htmlspecialchars($room['capacity']); ?><!--</td>-->
<!--                                                    <td>--><?php //echo htmlspecialchars($room['location']); ?><!--</td>-->
<!---->
<!--                                                    <td>--><?php //echo htmlspecialchars($room['total'] ?? ''); ?><!--</td>-->
<!--                                                    <td>--><?php //echo htmlspecialchars($room['pending'] ?? ''); ?><!--</td>-->
<!--                                                    <td>--><?php //echo htmlspecialchars($room['approve'] ?? ''); ?><!--</td>-->
<!--                                                    <td>--><?php //echo htmlspecialchars($room['reject'] ?? ''); ?><!--</td>-->
<!--                                                </tr>-->
<!--                                            --><?php //endforeach; ?>
<!--                                            </tbody>-->
<!--                                        </table>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
            </div>
            <!-- #/ container -->
        </div>
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <?php include '_template_footer_script.php'; ?>
    <script src="./plugins/moment/moment.js"></script>
    <script src="./plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="./plugins/clockpicker/dist/jquery-clockpicker.min.js"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="./plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="./plugins/timepicker/bootstrap-timepicker.min.js"></script>

<script>

    (function($) {
        "use strict"
        $('#start_date').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false,
            format: 'DD/MM/YYYY'
        });
        $('#end_date').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false,
            format: 'DD/MM/YYYY'
        });
        // Date Picker
        jQuery('.mydatepicker, #datepicker').datepicker();
        jQuery('#datepicker-autoclose').datepicker({
            autoclose: true,
            todayHighlight: true
        });

    })(jQuery);


    document.getElementById('exportBtn').addEventListener('click', function() {
        var meetingRoomSelect = document.getElementById('meeting_room');
        var meetingRoomText = meetingRoomSelect.options[meetingRoomSelect.selectedIndex].text;

        var startDate = document.getElementById('start_date').value;
        var endDate = document.getElementById('end_date').value;


        // Prepare table data for export
        var table = document.querySelector('table');
        var wb = XLSX.utils.book_new();
        var ws_data = [];

        // Add header with filter information
        ws_data.push([
            'ห้องประชุม : ' + meetingRoomText,
            'จากวันที่ : ' + startDate,
            'ถึงวันที่ : ' + endDate
        ]);

        // Add table headers
        var headers = [];
        var ths = table.querySelectorAll('thead th');
        ths.forEach(th => headers.push(th.innerText));
        ws_data.push(headers);

        // Add table data
        var rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            var rowData = [];
            var tds = row.querySelectorAll('td');
            tds.forEach(td => rowData.push(td.innerText));
            ws_data.push(rowData);
        });

        // Create worksheet and add it to the workbook
        var ws = XLSX.utils.aoa_to_sheet(ws_data);
        XLSX.utils.book_append_sheet(wb, ws, "Booking Data");

        // Generate XLSX file and trigger download
        XLSX.writeFile(wb, 'report_meeting_room_booking_data.xlsx');
    });
</script>

</body>

</html>