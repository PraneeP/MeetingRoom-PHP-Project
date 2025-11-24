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
    $stmt = $pdo->query('SELECT U.id, U.username, U.employee_code, U.name, U.last_name, U.department, U.email, U.role, P.name AS position FROM system_users U LEFT OUTER JOIN position P ON U.position = P.id');

    // Fetch all rows
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idDelete = $_POST['id-delete'];
    if ($idDelete > 0) {
        try {
            // Prepare SQL statement
            $stmt = $pdo->prepare("DELETE FROM system_users WHERE id = :id");
            $stmt->bindParam(':id', $_POST['id-delete']);
            $stmt->execute();

            header("Location: user.php");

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
                                    <div class="table-responsive">
                                        <h3>ผู้ใช้งาน</h3>
                                        <table class="table table-xs mb-0 table-striped table-bordered zero-configuration">
                                            <thead>
                                                <tr>
                                                    <th>username</th>
                                                    <th>รหัสบุคลากร</th>
                                                    <th>ชื่อ</th>
                                                    <th>นามสกุล</th>
                                                    <th>ตำแหน่ง</th>
                                                    <th>สาขาวิชา/ฝ่าย/หน่วย</th>
                                                    <th>E-mail address</th>
                                                    <th>Role</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody>
                                            <?php foreach ($users as $user): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($user['username'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($user['employee_code'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($user['name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($user['last_name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($user['position'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($user['department'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($user['email'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($user['role'] ?? ''); ?></td>
                                                    <td>
                                                        <a href="user_detail.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-info">รายละเอียด</a>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#basicModal" onclick="setIdDelete('<?php echo $user['id']; ?>')">ลบข้อมูล</button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <a href="user_detail.php" class="btn btn-primary">เพิ่ม</a>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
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