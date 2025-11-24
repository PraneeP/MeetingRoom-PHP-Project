<?php
require 'db_connect.php';
global $pdo;
session_start(); // Start the session

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($_SERVER["REQUEST_METHOD"] == "GET") {

    if ($id > 0) {
        try {
            $stmt = $pdo->prepare("SELECT
                    U.username AS username,
                    U.name AS name,
                    U.last_name AS last_name,
                    P.name AS position_name,
                    U.department,
                    U.email
                FROM reserve_meeting_attendees A INNER JOIN system_users U ON A.attendee_id = U.id INNER JOIN position P ON U.position = P.id
                WHERE A.meeting_id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $internalAttendees = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare("SELECT
                M.id ,
                M.meeting_date ,
                CONCAT(M.start_time , ' - ', M.end_time) meeting_time ,
                CONCAT(T.name, ' : ', M.meeting_topic) topic_name,
                (SELECT COUNT(*) FROM reserve_meeting_attendees DAT WHERE M.id = DAT.meeting_id) attendess ,
                (SELECT COUNT(*) FROM reserve_meeting_external DAT WHERE M.id = DAT.meeting_id) external_attendess ,
                (SELECT GROUP_CONCAT(E.name) FROM reserve_meeting_equipment DAT INNER JOIN equipment E ON DAT.equipment_id = E.id WHERE M.id = DAT.meeting_id) equipment ,
                (SELECT GROUP_CONCAT(F.name) FROM reserve_meeting_food DAT INNER JOIN food F ON DAT.food_id = F.id WHERE M.id = DAT.meeting_id) food,
                DATE_FORMAT(M.request_dt, '%d/%m/%Y %H:%i') request,
                DATE_FORMAT(M.last_update_dt, '%d/%m/%Y %H:%i') last_update,
                M.status
            FROM reserve_meeting M LEFT OUTER JOIN meeting_topic T ON M.topic = T.id WHERE M.id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $meetingDetail = $stmt->fetch(PDO::FETCH_ASSOC);





            $stmt = $pdo->prepare("SELECT
                        fullname,
                        position,
                        department,
                        email
                    FROM reserve_meeting_external 
                    WHERE meeting_id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $externalAttendees = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare("SELECT F.name FROM reserve_meeting_food R INNER JOIN food F ON R.food_id = F.id WHERE R.meeting_id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare("SELECT E.name FROM reserve_meeting_equipment R INNER JOIN equipment E ON R.equipment_id = E.id WHERE R.meeting_id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $equipments = $stmt->fetchAll(PDO::FETCH_ASSOC);


            // Fetch PDF files related to the meeting
            $stmtFiles = $pdo->prepare("SELECT file_name FROM reserve_meeting_files WHERE meeting_id = :meeting_id AND file_type = 'application/pdf'");
            $stmtFiles->bindParam(':meeting_id', $id, PDO::PARAM_INT);
            $stmtFiles->execute();
            $pdfFiles = $stmtFiles->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    }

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

    <style>
        .dataTables_empty {
            display: none;
        }
    </style>
</head>

<body>

        <?php include '_template_menu.php'; ?>


        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">รายละเอียดการประชุม</h4>
                                <p><strong>วันที่ประชุม:</strong> <?php echo htmlspecialchars($meetingDetail['meeting_date']); ?></p>
                                <p><strong>เวลาประชุม:</strong> <?php echo htmlspecialchars($meetingDetail['meeting_time']); ?></p>
                                <p><strong>หัวข้อการประชุม:</strong> <?php echo htmlspecialchars($meetingDetail['topic_name']); ?></p>
                                <p><strong>วันที่ขอประชุม:</strong> <?php echo htmlspecialchars($meetingDetail['request']); ?></p>
                                <p><strong>วันที่อัพเดทล่าสุด:</strong> <?php echo htmlspecialchars($meetingDetail['last_update']); ?></p>
                                <p><strong>สถานะ:</strong> <?php echo htmlspecialchars($meetingDetail['status']); ?></p>

                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">สื่อโสตทัศนูปกรณ์</h4>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="equipments">
                                                <thead>
                                                <tr>
                                                    <th>สื่อฯ</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach ($equipments as $dat): ?>
                                                    <?php $checkboxId = 'checkbox_' . htmlspecialchars($dat['id'] ?? ''); ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($dat['name'] ?? ''); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <!-- Card -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">การจัดเลี้ยง</h4>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="equipments">
                                                <thead>
                                                <tr>
                                                    <th>จัดเลี้ยง</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach ($foods as $dat): ?>
                                                    <?php $checkboxId = 'checkbox_' . htmlspecialchars($dat['id'] ?? ''); ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($dat['name'] ?? ''); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <!-- Card -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">ผู้เข้าร่วมประชุมภายใน</h4>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                            <tr>
                                                <th>ชื่อ</th>
                                                <th>นามสกุล</th>
                                                <th>ตำแหน่ง</th>
                                                <th>สาขาวิชา/ฝ่าย/หน่วย</th>
                                                <th>E-mail address</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($internalAttendees as $attendee) : ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($attendee['name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($attendee['last_name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($attendee['position_name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($attendee['department'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($attendee['email'] ?? ''); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <!-- Card -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">ผู้เข้าร่วมประชุมภายนอก</h4>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                            <tr>
                                                <th>ชื่อ-นามสกุล</th>
                                                <th>ตำแหน่ง</th>
                                                <th>หน่วยงาน</th>
                                                <th>E-mail address</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($externalAttendees as $dat): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($dat['fullname'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['position'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['department'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['email'] ?? ''); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Card -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Preview</h4>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <?php if (!empty($pdfFiles)) : ?>
                                            <?php foreach ($pdfFiles as $file) : ?>
                                                <div>
                                                    <iframe src="file_preview.php?file_name=<?= urlencode($file['file_name']); ?>" width="100%" height="600px"></iframe>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else : ?>
                                            <p>No PDF documents available for preview.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN' && isset($meetingDetail['status']) && $meetingDetail['status'] === 'PENDING') { ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="col-md-12 text-right">
                                <button class="btn btn-info" id="btn_confirm">อนุมัติ</button>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-8"></div>
                        <div class="form-group col-md-4">
                            <div class="col-md-12 text-right">
                                <br />
                                <br />
                                <label>เหตุผลที่ไม่อนุมัติ</label>
                                <input type="text" class="form-control" placeholder="เหตุผลที่ไม่อนุมัติ" id="reason_text" value="">
                                <button class="btn btn-danger" id="btn_reject">ไม่อนุมัติ</button>
                            </div>
                        </div>
                    </div>
                <?php }?>
            </div>

        </div>
        <!--**********************************
            Content body end
        ***********************************-->
        
        
        <!--**********************************
            Footer start
        ***********************************-->
        <!-- <div class="footer">
            <div class="copyright">
                <p>Copyright &copy; Designed & Developed by <a href="https://themeforest.net/user/quixlab">Quixlab</a> 2018</p>
            </div>
        </div> -->
        <!--**********************************
            Footer end
        ***********************************-->
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <?php include '_template_footer_script.php'; ?>
    <script src="./plugins/moment/moment.js"></script>
    <script>
        const meetingId = <?php echo json_encode($id); ?>;
        document.getElementById('btn_confirm').addEventListener('click', function() {
            // debugger;
            const button = this;
            button.disabled = true;
            button.textContent = 'ประมวลผล...';
            fetch('api_reserve_process.php?action=approve', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: meetingId
                })
            })
                .then(response => response.json()) // Parse the response as JSON
                .then(data => {
                    button.disabled = false; // Re-enable the button
                    button.textContent = 'ยืนยัน'; // "Confirm" in Thai
                    if (data.status === 'success') {
                        window.location.href = 'reserve_list_admin.php'; // Redirect on success
                    } else {
                        alert(data.message); // Show an alert on error
                    }
                })
        });

        document.getElementById('btn_reject').addEventListener('click', function() {
            const button = this;
            button.disabled = true;
            button.textContent = 'ประมวลผล...';
            const reasonText = document.getElementById('reason_text').value;
            fetch('api_reserve_process.php?action=reject', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: meetingId ,
                    reason: reasonText
                })
            })
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    if (data.status === 'success') {
                        window.location.href = 'reserve_list_admin.php';
                    }else{
                        alert(data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
</body>

</html>