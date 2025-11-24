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
    $stmt = $pdo->query('SELECT * FROM meeting_room');

    // Fetch all rows
    $meeting_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idDelete = $_POST['id-delete'];
    if ($idDelete > 0) {
        try {
            // Prepare SQL statement
            $stmt = $pdo->prepare("DELETE FROM meeting_room WHERE id = :id");
            $stmt->bindParam(':id', $_POST['id-delete']);
            $stmt->execute();

            header("Location: meeting_room.php");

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
                                        <h3>ห้องประชุม</h3>
                                        <table class="table table-xs mb-0 table-striped table-bordered zero-configuration">
                                            <thead>
                                                <tr>
                                                    <th>ชื่อห้องประชุม</th>
                                                    <th>ความจุ (ที่นั่ง)</th>
                                                    <th>สถานที่</th>
                                                    <th>รูปภาพ</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody>
                                            <?php foreach ($meeting_rooms as $room): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($room['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($room['capacity']); ?></td>
                                                    <td><?php echo htmlspecialchars($room['location']); ?></td>
                                                    <!-- Display image thumbnail with click event to show the full image in a modal -->
                                                    <td>
                                                        <?php if (!empty($room['image'])): ?>
                                                            <?php
                                                            // Encode the image data to base64 to embed it directly in the HTML
                                                            $imageData = base64_encode($room['image']);
                                                            $imageSrc = 'data:image/jpeg;base64,' . $imageData;
                                                            ?>
                                                            <img src="<?php echo $imageSrc; ?>" alt="Room Image" style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;" onclick="showImageModal('<?php echo $imageSrc; ?>')">
                                                        <?php else: ?>
                                                            <span>-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <a href="meeting_room_detail.php?id=<?php echo $room['id']; ?>" class="btn btn-sm btn-outline-info">รายละเอียด</a>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#basicModal" onclick="setIdDelete('<?php echo $room['id']; ?>')">ลบข้อมูล</button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <a href="meeting_room_detail.php" class="btn btn-primary">เพิ่มห้องประชุม</a>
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
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">รูปภาพห้องประชุม</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <!-- Full-size image will be displayed here -->
                    <img id="fullImage" src="" alt="Room Image" style="max-width: 100%; height: auto;">
                </div>
            </div>
        </div>
    </div>
    <script>
        function showImageModal(imageSrc) {
            // Set the source of the full-size image in the modal
            document.getElementById('fullImage').src = imageSrc;
            // Show the modal
            $('#imageModal').modal('show');
        }

        function setIdDelete(id) {
            document.getElementById('id-delete').value = id;
        }
    </script>
</body>

</html>