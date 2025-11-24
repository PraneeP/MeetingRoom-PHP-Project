<?php
global $pdo;
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to the login page
    header("Location: login.php");
    exit;
}
require 'db_connect.php';
$room = null;
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $room_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($room_id > 0) {
        try {
            // Prepare and execute the query to fetch room details
            $stmt = $pdo->prepare('SELECT * FROM meeting_room WHERE id = :id');
            $stmt->bindParam(':id', $room_id, PDO::PARAM_INT);
            $stmt->execute();
            $room = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check if the room exists
            if (!$room) {
                echo "Room not found.";
                exit;
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    }

}else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roomId = $_POST['roomId'];
    $roomName = $_POST['name'];
    $capacity = $_POST['capacity'];
    $location = $_POST['location'];
    $imageData = null;

    // Handle file upload
    if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] == UPLOAD_ERR_OK) {
        $imageData = file_get_contents($_FILES['room_image']['tmp_name']); // Read the file content
    }

    // Determine whether to insert or update
    if (empty($roomId)) {
        // Insert new room
        $sql = "INSERT INTO meeting_room (name, capacity, location, image) VALUES (:roomName, :capacity, :location, :image)";
        $stmt = $pdo->prepare($sql);
    } else {
        // Update existing room
        $sql = "UPDATE meeting_room SET name = :roomName, capacity = :capacity, location = :location, image = :image WHERE id = :roomId";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':roomId', $roomId);
    }

    // Bind parameters
    $stmt->bindParam(':roomName', $roomName);
    $stmt->bindParam(':capacity', $capacity);
    $stmt->bindParam(':location', $location);
    $stmt->bindParam(':image', $imageData, PDO::PARAM_LOB);

    try {
        $stmt->execute();
        header("Location: meeting_room.php");
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }
}

$roomId = $room ? htmlspecialchars($room['id']) : '';
$roomName = $room ? htmlspecialchars($room['name']) : '';
$capacity = $room ? htmlspecialchars($room['capacity']) : '';
$location = $room ? htmlspecialchars($room['location']) : '';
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
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">รายละเอียดห้องประชุม</h4>
                            <div class="basic-form">
                                <form action="meeting_room_detail.php" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="roomId" value="<?php echo $roomId; ?>" />
                                    <div class="form-row">
                                        <div class="form-group col-md-10">
                                            <label>ชื่อห้องประชุม</label>
                                            <input type="text" class="form-control" name="name" placeholder="ชื่อห้องประชุม" required value="<?php echo $roomName; ?>">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label>ความจุ</label>
                                            <input type="text" class="form-control" name="capacity" placeholder="ความจุ" required value="<?php echo $capacity; ?>">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-12">
                                            <label>สถานที่</label>
                                            <input type="text" class="form-control" name="location" placeholder="สถานที่" required value="<?php echo $location; ?>">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-12">
                                            <label>อัพโหลดรูปภาพ</label>
                                            <input type="file" class="form-control" name="room_image" accept="image/*">
                                        </div>
                                    </div>
                                    <input type="submit" class="btn btn-info" value="บันทึกข้อมูล">
                                </form>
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

</body>

</html>