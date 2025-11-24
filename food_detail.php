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
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id > 0) {
        try {
            // Prepare and execute the query to fetch room details
            $stmt = $pdo->prepare('SELECT * FROM food WHERE id = :id');
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $dataDetail = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check if the room exists
            if (!$dataDetail) {
                echo "Data not found. >>>>" . $id;
                exit;
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    }

}else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    // Check if username and password are provided
    if (empty($id) && $id == 0) {
        try {
            // Prepare SQL statement
            $stmt = $pdo->prepare("INSERT INTO food (
                                        name
                                    ) VALUES (
                                        :name)");
            $stmt->bindParam(':name', $_POST['name']);
            $stmt->execute();

            header("Location: food.php");
           
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    } else {
        try {
            // Prepare SQL statement
            $stmt = $pdo->prepare("UPDATE food SET 
                                        name = :name
                                    WHERE id = :id");
                                    
            $stmt->bindParam(':id', $_POST['id']);
            $stmt->bindParam(':name', $_POST['name']);
            
            $stmt->execute();

            header("Location: food.php");
           
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    }
}

$name = $dataDetail ? htmlspecialchars($dataDetail['name']) : '';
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
                            <h4 class="card-title">รายละเอียดการจัดเลี้ยง</h4>
                            <div class="basic-form">
                                <form action="#" method="post">
                                    <input type="hidden" name="id" value="<?php echo $id; ?>" />
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>การจัดเลี้ยง</label>
                                            <input type="text" class="form-control" placeholder="การจัดเลี้ยง" name="name" require value="<?php echo $name; ?>">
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