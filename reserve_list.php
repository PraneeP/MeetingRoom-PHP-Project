<?php
global $pdo;
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to the login page
    header("Location: login.php");
    exit;
}

require 'db_connect.php'; // Include your PDO database connection

try {
    // Prepare and execute the query
    $stmt = $pdo->prepare("SELECT
        M.id ,
        R.name AS meeting_room ,
        M.meeting_date ,
        CONCAT(M.start_time , '-', M.end_time) meeting_time ,
        CONCAT(T.name, ' : ', M.meeting_topic) topic_name,
        (SELECT COUNT(*) FROM reserve_meeting_attendees DAT WHERE M.id = DAT.meeting_id) attendess ,
        (SELECT COUNT(*) FROM reserve_meeting_external DAT WHERE M.id = DAT.meeting_id) external_attendess ,
        (SELECT GROUP_CONCAT(E.name) FROM reserve_meeting_equipment DAT INNER JOIN equipment E ON DAT.equipment_id = E.id WHERE M.id = DAT.meeting_id) equipment ,
        (SELECT GROUP_CONCAT(F.name) FROM reserve_meeting_food DAT INNER JOIN food F ON DAT.food_id = F.id WHERE M.id = DAT.meeting_id) food,
        DATE_FORMAT(M.request_dt, '%d/%m/%Y %H:%i') request,
        DATE_FORMAT(M.last_update_dt, '%d/%m/%Y %H:%i') last_update,
        M.status
    FROM reserve_meeting M LEFT OUTER JOIN meeting_topic T ON M.topic = T.id
        INNER JOIN meeting_room R ON M.room_id = R.id
    WHERE M.user_reserve = :user_reserve
    AND DATE_FORMAT(STR_TO_DATE(M.meeting_date, '%d/%m/%Y'), '%Y%m%d') >= DATE_FORMAT(NOW(), '%Y%m%d')
    ORDER BY STR_TO_DATE(M.meeting_date, '%d/%m/%Y')
    ");
    $stmt->bindParam(':user_reserve', $_SESSION['username']);
    $stmt->execute();


    // Fetch all rows
    $dats = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idDelete = $_POST['id-delete'];
    if ($idDelete > 0) {
        try {
            // Prepare SQL statement
            $stmt = $pdo->prepare("DELETE FROM position WHERE id = :id");
            $stmt->bindParam(':id', $_POST['id-delete']);
            $stmt->execute();

            header("Location: position.php");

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
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="active-member">
                                    <div class="table-responsive" >
                                        <h3>สถานะการจอง</h3>
                                        <table
                                               class="table table-striped table-bordered">
<!--                                    <table style="width: 100%" class="table table-xs mb-0 table-striped table-bordered zero-configuration">-->
                                            <thead>
                                                <tr>
                                                    <th>วันเวลาประชุม</th>
                                                    <th>หัวข้อ</th>
                                                    <th>ห้องประชุม</th>
                                                    <th>จำนวนผู้เข้าประชุม<br/>(ภายใน)</th>
                                                    <th>จำนวนผู้เข้าประชุม<br/>(ภายนอก)</th>
                                                    <th>สื่อโสตฯ</th>
                                                    <th>จัดเลี้ยง</th>
                                                    <th>วันเวลาที่ขอจอง</th>
                                                    <th>สถานะ</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody>
                                            <?php foreach ($dats as $dat): ?>
                                                <tr>
                                                    <td>
                                                        <?php echo htmlspecialchars($dat['meeting_date'] ?? ''); ?> <br />
                                                        <?php echo htmlspecialchars($dat['meeting_time'] ?? ''); ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($dat['topic_name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['meeting_room'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['attendess'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['external_attendess'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['equipment'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['food'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($dat['request'] ?? ''); ?></td>
                                                    <td>
                                                        <?php
                                                        // Determine the badge class based on the status value
                                                        $badgeClass = 'badge-info'; // Default class for 'PENDING'
                                                        $status = htmlspecialchars($dat['status'] ?? '');

                                                        if ($status === 'REJECTED') {
                                                            $badgeClass = 'badge-danger'; // Class for 'REJECTED'
                                                        } else if ($status === 'APPROVED') {
                                                            $badgeClass = 'badge-success'; // Optionally add a class for 'APPROVED'
                                                        }else{
                                                            $badgeClass = 'badge-warning';
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                                                    </td>

                                                    <td>
                                                        <a href="reserve_detail.php?id=<?php echo $dat['id']; ?>" class="btn btn-sm btn-outline-info">รายละเอียด</a>
                                                    </td>

                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <a href="reserve.php" class="btn btn-primary">จองห้องประชุม</a>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
            <!-- #/ container -->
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
    <script>
        function setIdDelete(id){
            document.getElementById('id-delete').value = id;
        }
    </script>
    <!-- Modal -->
    <form action="#" method="post">
        <div class="modal fade" id="basicModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">ลบข้อมูล</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">ต้องการลบข้อมูลหรือไม่
                        <input type="hidden" id="id-delete" name="id-delete" />
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">ลบข้อมูล</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</body>

</html>