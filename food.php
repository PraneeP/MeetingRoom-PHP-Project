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
    $stmt = $pdo->query('SELECT * FROM food');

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
            $stmt = $pdo->prepare("DELETE FROM food WHERE id = :id");
            $stmt->bindParam(':id', $_POST['id-delete']);
            $stmt->execute();

            header("Location: food.php");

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
                                        <h3>การจัดเลี้ยง</h3>
                                        <table class="table table-xs mb-0 table-striped table-bordered zero-configuration">
                                            <thead>
                                                <tr>
                                                    <th>การจัดเลี้ยง</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody>
                                            <?php foreach ($dats as $dat): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($dat['name']); ?></td>
                                                    <td>
                                                        <a href="food_detail.php?id=<?php echo $dat['id']; ?>" class="btn btn-sm btn-outline-info">รายละเอียด</a>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#basicModal" onclick="setIdDelete('<?php echo $dat['id']; ?>')">ลบข้อมูล</button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <a href="food_detail.php" class="btn btn-primary">เพิ่มการจัดเลี้ยง</a>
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