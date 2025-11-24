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
$userDetail = null;
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $userId = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($userId > 0) {
        try {
            // Prepare and execute the query to fetch room details
            $stmt = $pdo->prepare('SELECT * FROM system_users WHERE id = :id');
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $userDetail = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check if the room exists
            if (!$userDetail) {
                echo "Data not found.";
                exit;
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }

    }

    $stmt = $pdo->query("SELECT id, name FROM position");
    $positions = $stmt->fetchAll(PDO::FETCH_ASSOC);

}else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userId = $_POST['userId'];
    // Check if username and password are provided
    if (empty($userId) && $userId == 0) {
        try {
            // Prepare SQL statement
            $stmt = $pdo->prepare("INSERT INTO system_users (
                                        username
                                        , password
                                        , employee_code
                                        , position
                                        , department
                                        , email
                                        , name
                                        , last_name
                                        , role 
                                    ) VALUES (
                                        :username
                                        , :password
                                        , :employee_code
                                        , :position
                                        , :department
                                        , :email
                                        , :name
                                        , :last_name
                                        , :role)");
            $stmt->bindParam(':username', $_POST['username']);
            $stmt->bindParam(':position', $_POST['position']);
            $stmt->bindParam(':department', $_POST['department']);
            $stmt->bindParam(':email', $_POST['email']);
            $stmt->bindParam(':name', $_POST['name']);
            $stmt->bindParam(':last_name', $_POST['lastName']);
            $stmt->bindParam(':role', $_POST['role']);
            $stmt->bindParam(':password', $_POST['username']);
            $stmt->bindParam(':employee_code', $_POST['username']);
            $stmt->execute();

            header("Location: user.php");
           
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    } else {
        try {
            // Prepare SQL statement
            $stmt = $pdo->prepare("UPDATE system_users SET 
                                        username = :username
                                        , name = :name
                                        , last_name = :last_name
                                        , department = :department
                                        , password = :password
                                        , employee_code = :employee_code
                                        , position = :position
                                        , email = :email
                                        , role = :role
                                    WHERE id = :userId");
                                    
            $stmt->bindParam(':userId', $_POST['userId']);
            $stmt->bindParam(':username', $_POST['username']);
            $stmt->bindParam(':password', $_POST['username']);
            $stmt->bindParam(':position', $_POST['position']);
            $stmt->bindParam(':department', $_POST['department']);
            $stmt->bindParam(':email', $_POST['email']);
            $stmt->bindParam(':name', $_POST['name']);
            $stmt->bindParam(':last_name', $_POST['lastName']);
            $stmt->bindParam(':employee_code', $_POST['username']);
            $stmt->bindParam(':role', $_POST['role']);
            
            $stmt->execute();

            header("Location: user.php");
           
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    }
}

$username = $userDetail ? htmlspecialchars($userDetail['username']) : '';
$position = $userDetail ? htmlspecialchars($userDetail['position']) : '';
$department = $userDetail ? htmlspecialchars($userDetail['department']) : '';
$name = $userDetail ? htmlspecialchars($userDetail['name']) : '';
$lastName = $userDetail ? htmlspecialchars($userDetail['last_name']) : '';
$email = $userDetail ? htmlspecialchars($userDetail['email']) : '';
$role = $userDetail ? htmlspecialchars($userDetail['role']) : '';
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
                            <h4 class="card-title">รายละเอียดผู้ใช้งาน</h4>
                            <div class="basic-form">
                                <form action="user_detail.php" method="post">
                                    <input type="hidden" name="userId" value="<?php echo $userId; ?>" />
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>รหัสบุคลากร</label>
                                            <input type="text" class="form-control" placeholder="รหัสบุคลากร" name="username" required value="<?php echo $username; ?>">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>ROLE</label>
                                            <!-- <input type="text" class="form-control" placeholder="ROLE" name="role" require value="<?php echo $role; ?>"> -->
                                            <select id="role" name="role" class="form-control">
                                                <option value="USER" <?php if ($role == 'USER') echo 'selected'; ?>>USER</option>
                                                <option value="ADMIN" <?php if ($role == 'ADMIN') echo 'selected'; ?>>ADMIN</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>ชื่อ</label>
                                            <input type="text" class="form-control" placeholder="ชื่อ" name="name" required value="<?php echo $name; ?>">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>นามสกุล</label>
                                            <input type="text" class="form-control" placeholder="นามสกุล" name="lastName" required value="<?php echo $lastName; ?>">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <!-- <div class="form-group col-md-6">
                                            <label>ตำแหน่ง</label>
                                            <input type="text" class="form-control" placeholder="ตำแหน่ง" name="position" require value="<?php echo $position; ?>">
                                        </div> -->
                                        <div class="form-group col-md-6">
                                            <label>ตำแหน่ง</label>
                                            <select class="form-control" name="position" required>
                                                <option value="">ตำแหน่ง</option>
                                                <?php foreach ($positions as $positionLov): ?>
                                                    <option value="<?php echo $positionLov['id']; ?>" <?php if ($positionLov['id'] == $position) echo 'selected'; ?>>
                                                        <?php echo $positionLov['name']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>สาขาวิชา/ฝ่าย/หน่วย</label>
                                            <select id="department" name="department" class="form-control">
                                                <option value="">สาขาวิชา/ฝ่าย/หน่วย</option>
                                                <option value="ฝ่ายการคลัง และทรัพย์สิน" <?php echo ($department == 'ฝ่ายการคลัง และทรัพย์สิน') ? 'selected' : ''; ?>>ฝ่ายการคลัง และทรัพย์สิน</option>
                                                <option value="ฝ่ายวิจัย และบริการวิชาการ" <?php echo ($department == 'ฝ่ายวิจัย และบริการวิชาการ') ? 'selected' : ''; ?>>ฝ่ายวิจัย และบริการวิชาการ</option>
                                                <option value="ฝ่ายบริการการศึกษา" <?php echo ($department == 'ฝ่ายบริการการศึกษา') ? 'selected' : ''; ?>>ฝ่ายบริการการศึกษา</option>
                                                <option value="ฝ่ายบริหารงานทั่วไป" <?php echo ($department == 'ฝ่ายบริหารงานทั่วไป') ? 'selected' : ''; ?>>ฝ่ายบริหารงานทั่วไป</option>
                                                <option value="ฝ่ายบริหารวิชาการ" <?php echo ($department == 'ฝ่ายบริหารวิชาการ') ? 'selected' : ''; ?>>ฝ่ายบริหารวิชาการ</option>
                                                <option value="ฝ่ายพัฒนานักศึกษา" <?php echo ($department == 'ฝ่ายพัฒนานักศึกษา') ? 'selected' : ''; ?>>ฝ่ายพัฒนานักศึกษา</option>
                                                <option value="ฝ่ายยุทธศาสตร์ และประกันคุณภาพการศึกษา" <?php echo ($department == 'ฝ่ายยุทธศาสตร์ และประกันคุณภาพการศึกษา') ? 'selected' : ''; ?>>ฝ่ายยุทธศาสตร์ และประกันคุณภาพการศึกษา</option>
                                                <option value="ฝ่ายบริหาร" <?php echo ($department == 'ฝ่ายบริหาร') ? 'selected' : ''; ?>>ฝ่ายบริหาร</option>
                                                <option value="หน่วยการเงิน และบัญชี" <?php echo ($department == 'หน่วยการเงิน และบัญชี') ? 'selected' : ''; ?>>หน่วยการเงิน และบัญชี</option>
                                                <option value="หน่วยบริหารทรัพย์สิน และพัสดุ" <?php echo ($department == 'หน่วยบริหารทรัพย์สิน และพัสดุ') ? 'selected' : ''; ?>>หน่วยบริหารทรัพย์สิน และพัสดุ</option>
                                                <option value="หน่วยวิจัย และงานวิชาการ" <?php echo ($department == 'หน่วยวิจัย และงานวิชาการ') ? 'selected' : ''; ?>>หน่วยวิจัย และงานวิชาการ</option>
                                                <option value="หน่วยการศึกษาต่อเนื่อง" <?php echo ($department == 'หน่วยการศึกษาต่อเนื่อง') ? 'selected' : ''; ?>>หน่วยการศึกษาต่อเนื่อง</option>
                                                <option value="หน่วยบรรณสารสนเทศ" <?php echo ($department == 'หน่วยบรรณสารสนเทศ') ? 'selected' : ''; ?>>หน่วยบรรณสารสนเทศ</option>
                                                <option value="หน่วยเทคโนโลยีสารสนเทศ" <?php echo ($department == 'หน่วยเทคโนโลยีสารสนเทศ') ? 'selected' : ''; ?>>หน่วยเทคโนโลยีสารสนเทศ</option>
                                                <option value="หน่วยเทคโนโลยีการศึกษา" <?php echo ($department == 'หน่วยเทคโนโลยีการศึกษา') ? 'selected' : ''; ?>>หน่วยเทคโนโลยีการศึกษา</option>
                                                <option value="หน่วยบริหารกายภาพ และหอพัก" <?php echo ($department == 'หน่วยบริหารกายภาพ และหอพัก') ? 'selected' : ''; ?>>หน่วยบริหารกายภาพ และหอพัก</option>
                                                <option value="หน่วยทรัพยากรบุคคล" <?php echo ($department == 'หน่วยทรัพยากรบุคคล') ? 'selected' : ''; ?>>หน่วยทรัพยากรบุคคล</option>
                                                <option value="หน่วยธุรการทั่วไป" <?php echo ($department == 'หน่วยธุรการทั่วไป') ? 'selected' : ''; ?>>หน่วยธุรการทั่วไป</option>
                                                <option value="หน่วยทะเบียน และประมวลผลการศึกษา" <?php echo ($department == 'หน่วยทะเบียน และประมวลผลการศึกษา') ? 'selected' : ''; ?>>หน่วยทะเบียน และประมวลผลการศึกษา</option>
                                                <option value="หน่วยจัดการศึกษา" <?php echo ($department == 'หน่วยจัดการศึกษา') ? 'selected' : ''; ?>>หน่วยจัดการศึกษา</option>
                                                <option value="หน่วยกิจการกิจกรรมนักศึกษา" <?php echo ($department == 'หน่วยกิจการกิจกรรมนักศึกษา') ? 'selected' : ''; ?>>หน่วยกิจการกิจกรรมนักศึกษา</option>
                                                <option value="สาขาวิชาการพยาบาลพื้นฐาน และบริหารการพยาบาล" <?php echo ($department == 'สาขาวิชาการพยาบาลพื้นฐาน และบริหารการพยาบาล') ? 'selected' : ''; ?>>สาขาวิชาการพยาบาลพื้นฐาน และบริหารการพยาบาล</option>
                                                <option value="สาขาวิชาการพยาบาลมารดา ทารก และการผดุงครรภ์" <?php echo ($department == 'สาขาวิชาการพยาบาลมารดา ทารก และการผดุงครรภ์') ? 'selected' : ''; ?>>สาขาวิชาการพยาบาลมารดา ทารก และการผดุงครรภ์</option>
                                                <option value="สาขาวิชาการพยาบาลเด็ก" <?php echo ($department == 'สาขาวิชาการพยาบาลเด็ก') ? 'selected' : ''; ?>>สาขาวิชาการพยาบาลเด็ก</option>
                                                <option value="สาขาวิชาการพยาบาลผู้ใหญ่ และผู้สูงอายุ" <?php echo ($department == 'สาขาวิชาการพยาบาลผู้ใหญ่ และผู้สูงอายุ') ? 'selected' : ''; ?>>สาขาวิชาการพยาบาลผู้ใหญ่ และผู้สูงอายุ</option>
                                                <option value="สาขาวิชาการพยาบาลอนามัยชุมชน" <?php echo ($department == 'สาขาวิชาการพยาบาลอนามัยชุมชน') ? 'selected' : ''; ?>>สาขาวิชาการพยาบาลอนามัยชุมชน</option>
                                                <option value="สาขาวิชาการพยาบาลจิตเวช และสุขภาพจิต" <?php echo ($department == 'สาขาวิชาการพยาบาลจิตเวช และสุขภาพจิต') ? 'selected' : ''; ?>>สาขาวิชาการพยาบาลจิตเวช และสุขภาพจิต</option>
                                            </select>


                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>E-mail address</label>
                                            <input type="email" class="form-control" placeholder="E-mail address" name="email" required value="<?php echo $email; ?>">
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