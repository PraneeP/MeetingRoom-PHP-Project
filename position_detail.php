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
$dataDetail = null;
$mappedRooms = array('');
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id > 0) {
        try {
            // Prepare and execute the query to fetch room details
            $stmt = $pdo->prepare('SELECT * FROM position WHERE id = :id');
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $dataDetail = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check if the room exists
            if (!$dataDetail) {
                echo "Data not found. >>>>" . $id;
                exit;
            }

            // Fetch room_ids associated with the given position_id
            $stmt = $pdo->prepare("SELECT room_id FROM position_map_room WHERE position_id = :position_id");
            $stmt->bindParam(':position_id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $mappedRooms = $stmt->fetchAll(PDO::FETCH_COLUMN); // Fetches all room_ids as an array

        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    }
    $stmt = $pdo->query('SELECT * FROM meeting_room');
    // Fetch all rows
    $meeting_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

}else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    // Check if username and password are provided
    if (empty($id) && $id == 0) {
        try {
            // Prepare the SQL statement for inserting a new record
            $stmt = $pdo->prepare("INSERT INTO position (name, priority) VALUES (:name, :priority)");

            $stmt->bindParam(':name', $_POST['name']);
            $stmt->bindParam(':priority', $_POST['priority']);

            // Execute the statement
            $stmt->execute();

            // Get the ID of the newly inserted record
            $id = $pdo->lastInsertId();
           
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    } else {
        try {
            // Prepare SQL statement
            $stmt = $pdo->prepare("UPDATE position SET 
                                        name = :name , priority = :priority
                                    WHERE id = :id");
                                    
            $stmt->bindParam(':id', $_POST['id']);
            $stmt->bindParam(':name', $_POST['name']);
            $stmt->bindParam(':priority', $_POST['priority']);

            $stmt->execute();
           
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    }

    try {
        // Prepare SQL statement
        $stmt = $pdo->prepare("DELETE FROM position_map_room WHERE position_id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Assume $pdo is your PDO database connection
        $selectedRooms = $_POST['meeting_rooms']; // This is an array of selected room IDs

        // Prepare the SQL statement
        $stmt = $pdo->prepare("INSERT INTO position_map_room (position_id, room_id) VALUES (:position_id, :meeting_room_id)");

        // Loop through the selected checkboxes
        foreach ($selectedRooms as $roomId) {
            // Bind the parameters
            $stmt->bindParam(':position_id', $id); // Assuming $userId is the ID of the current user
            $stmt->bindParam(':meeting_room_id', $roomId);

            // Execute the statement for each selected room
            $stmt->execute();
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }

    header("Location: position.php");
}

$name = $dataDetail ? htmlspecialchars($dataDetail['name']) : '';
$priority = $dataDetail ? htmlspecialchars($dataDetail['priority']) : '';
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
                            <h4 class="card-title">รายละเอียดตําแหน่ง</h4>
                            <div class="basic-form">
                                <form action="position_detail.php" method="post">
                                    <input type="hidden" name="id" value="<?php echo $id; ?>" />
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>ตำแหน่ง</label>
                                            <input type="text" class="form-control" placeholder="ตำแหน่ง" name="name" required value="<?php echo $name; ?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>ลำดับความสำคัญ</label>
                                            <input type="text" class="form-control" placeholder="ลำดับความสำคัญ" name="priority" required value="<?php echo $priority; ?>">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>ห้องประชุมที่สามารถใช้ได้</label>
                                            <?php foreach ($meeting_rooms as $room): ?>
                                                <div>
                                                    <input type="checkbox" id="room_<?php echo htmlspecialchars($room['id']); ?>"
                                                           name="meeting_rooms[]"
                                                           value="<?php echo htmlspecialchars($room['id']); ?>"
                                                        <?php echo in_array($room['id'], $mappedRooms) ? 'checked' : ''; ?>>
                                                    <label for="room_<?php echo htmlspecialchars($room['id']); ?>">
                                                        <?php echo htmlspecialchars($room['name']); ?>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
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