<?php
require 'db_connect.php';
global $pdo;
session_start(); // Start the session
$stmt = $pdo->query("SELECT id, name FROM meeting_topic");
$meeting_topics = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query('SELECT U.id, U.employee_code, U.name, U.last_name, U.department, U.email, P.name AS position FROM system_users U LEFT OUTER JOIN position P ON U.position = P.id');
$attendees = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query('SELECT * FROM equipment');
$equipments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query('SELECT * FROM food');
$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

</head>

<body>

        <?php include '_template_menu.php'; ?>


        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <!-- Card -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">รายละเอียดการประชุม</h4>
                                <div class="row form-material">
                                    <div class="col-md-4">
                                        <label class="m-t-20">กรุณาเลือกวันที่ต้องการ</label>
                                        <input type="text" class="form-control" id="meeting_date" name="meeting_date">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="m-t-40">เวลาเริ่ม</label>
                                        <div class="input-group clockpicker" data-placement="bottom" data-align="top" data-autoclose="true">
                                            <input type="text" class="form-control" id="start_time" > <span class="input-group-append"><span class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="m-t-40">เวลาสิ้นสุด</label>
                                        <div class="input-group clockpicker" data-placement="bottom" data-align="top" data-autoclose="true">
                                            <input type="text" class="form-control" id="end_time"> <span class="input-group-append"><span class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <label class="m-t-20">หัวข้อการประชุม</label>
                                        <select class="form-control" name="topic" id="topic" required>
                                            <option value="">หัวข้อการประชุม</option>
                                            <?php foreach ($meeting_topics as $dat): ?>
                                                <option value="<?php echo $dat['id']; ?>">
                                                    <?php echo $dat['name']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <label class="m-t-20">ชื่อเรื่องการประชุม</label>
                                        <input type="text" class="form-control" required id="meeting_topic">
                                    </div>
                                </div>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <label class="m-t-20">ไฟล์แนบ</label>
                                        <input type="file" id="file_upload" name="file_upload" class="form-control" accept="application/pdf" multiple>
                                    </div>
                                </div>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <label class="m-t-20">จำนวนผู้เข้าร่วมประชุมทั้งหมด : </label>
                                        <label class="m-t-20" id="attendees_amount">0</label>
                                        <label class="m-t-20"> คน</label>
                                        <div ></div>
                                    </div>
                                </div>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <div class="default-tab">
                                            <ul class="nav nav-tabs mb-3" role="tablist">
                                                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab_internal">ผู้เข้าร่วมประชุมภายใน</a>
                                                </li>
                                                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab_external">ผู้เข้าร่วมประชุมภายนอก</a>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="tab_internal" role="tabpanel">
                                                    <div class="row form-material">
                                                        <div class="col-md-12">
                                                            <label class="m-t-20">รายชื่อในระบบ</label>
                                                            <div class="table-responsive" style="margin-top: -25px">
                                                                <table class="table table-striped table-bordered zero-configuration">
                                                                    <thead>
                                                                    <tr>
                                                                        <th>เลือก</th>
                                                                        <th>ชื่อ</th>
                                                                        <th>นามสกุล</th>
                                                                        <th>ตำแหน่ง</th>
                                                                        <th>สาขาวิชา/ฝ่าย/หน่วย</th>
                                                                        <th>E-mail address</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <?php foreach ($attendees as $dat): ?>
                                                                        <?php $checkboxId = 'checkbox_' . htmlspecialchars($dat['employee_code'] ?? ''); ?>
                                                                        <tr>
                                                                            <td><input type="checkbox" id="<?php echo $checkboxId; ?>" name="attendees[]" value="<?php echo htmlspecialchars($dat['id'] ?? ''); ?>"
                                                                                       data-name="<?php echo htmlspecialchars($dat['name'] ?? ''); ?>"
                                                                                       data-lastname="<?php echo htmlspecialchars($dat['last_name'] ?? ''); ?>"
                                                                                       data-position="<?php echo htmlspecialchars($dat['position'] ?? ''); ?>"
                                                                                       data-department="<?php echo htmlspecialchars($dat['department'] ?? ''); ?>"
                                                                                       data-email="<?php echo htmlspecialchars($dat['email'] ?? ''); ?>"></td>
                                                                            <td><?php echo htmlspecialchars($dat['name'] ?? ''); ?></td>
                                                                            <td><?php echo htmlspecialchars($dat['last_name'] ?? ''); ?></td>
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
                                                    <div class="row form-material">
                                                        <div class="col-md-12">
                                                            <label class="m-t-20">ผู้เข้าร่วมประชุมที่เลือก</label>
                                                            <div class="table-responsive" >
                                                                <table class="table table-striped table-bordered" id="selected_attendees">
                                                                    <thead>
                                                                    <tr>
                                                                        <th>ลำดับที่</th>
                                                                        <th>ชื่อ</th>
                                                                        <th>นามสกุล</th>
                                                                        <th>ตำแหน่ง</th>
                                                                        <th>สาขาวิชา/ฝ่าย/หน่วย</th>
                                                                        <th>E-mail address</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <!-- This empty row will prevent "No data available in table" from showing -->
                                                                    <tr style="display:none;"></tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="tab_external">
                                                    <div class="row form-material">
                                                        <div class="col-md-12">
                                                            <form id="info_external_form">
                                                                <div class="form-row">
                                                                    <div class="form-group col-md-6">
                                                                        <label>ชื่อ-นามสกุล</label>
                                                                        <input type="text" class="form-control" placeholder="ชื่อ-นามสกุล" id="external_full_name"  />
                                                                    </div>
                                                                    <div class="form-group col-md-6">
                                                                        <label>ตำแหน่ง</label>
                                                                        <input type="text" class="form-control" placeholder="ตำแหน่ง" id="external_position"  />
                                                                    </div>
                                                                </div>
                                                                <div class="form-row">
                                                                    <div class="form-group col-md-6">
                                                                        <label>หน่วยงาน</label>
                                                                        <input type="text" class="form-control" placeholder="หน่วยงาน" id="external_department"  />
                                                                    </div>
                                                                    <div class="form-group col-md-6">
                                                                        <label>E-mail</label>
                                                                        <input type="email" class="form-control" placeholder="E-mail" id="external_email"  />
                                                                    </div>
                                                                </div>
                                                                <button type="button" class="btn btn-success" onclick="function addExternalToTable() {
                                                                    const fullname = document.getElementById('external_full_name').value;
                                                                    const position = document.getElementById('external_position').value;
                                                                    const department = document.getElementById('external_department').value;
                                                                    const email = document.getElementById('external_email').value;

                                                                                // Find the table body
                                                                    const table = document.getElementById('data_external').getElementsByTagName('tbody')[0];

                                                                    // Create a new row
                                                                    const newRow = table.insertRow();

                                                                    // Insert cells and fill them with data
                                                                    newRow.insertCell(0).textContent = '';
                                                                    newRow.insertCell(1).textContent = fullname;
                                                                    newRow.insertCell(2).textContent = position;
                                                                    newRow.insertCell(3).textContent = department;
                                                                    newRow.insertCell(4).textContent = email;

                                                                    const removeCell = newRow.insertCell(4);
                                                                    const removeButton = document.createElement('button');
                                                                    removeButton.textContent = 'ลบ';
                                                                    removeButton.className = 'btn btn-sm btn-danger';
                                                                    removeButton.onclick = function() {
                                                                        table.deleteRow(newRow.rowIndex - 1);
                                                                        updateRunningNumbers();
                                                                        updateAttendeesAmount();
                                                                    };
                                                                    removeCell.appendChild(removeButton);
                                                                    updateRunningNumbers();
                                                                    updateAttendeesAmount();
                                                                    // Optionally clear the form fields
                                                                    document.getElementById('info_external_form').reset();
                                                                }

                                                                 function updateRunningNumbers() {
                                                                    const rows = document.querySelectorAll('#data_external tbody tr');
                                                                    let count = 1;

                                                                    rows.forEach(function(row) {
                                                                        row.cells[0].textContent = count; // Update the first cell with the running number
                                                                        count++;
                                                                    });
                                                                }
                                                                addExternalToTable()">เพิ่มข้อมูล</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    <div class="row form-material">
                                                        <div class="col-md-12">
                                                            <table class="table table-striped table-bordered" id="data_external">
                                                                <thead>
                                                                <tr>
                                                                    <th>ลำดับที่</th>
                                                                    <th>ชื่อ-นามสกุล</th>
                                                                    <th>ตำแหน่ง</th>
                                                                    <th>หน่วยงาน</th>
                                                                    <th>E-mail address</th>
                                                                    <th>ลบ</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <!-- Rows will be added here -->
                                                                </tbody>
                                                            </table>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row form-material">
                                    <div class="col-md-12 text-right">
                                        <button class="btn btn-primary" id="btn-find-meeting-room">ค้นหาห้องประชุม</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Card -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">ห้องประชุมที่แนะนำ</h4>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="available_meeting_room">
                                                <thead>
                                                <tr>
                                                    <th>Select</th>
                                                    <th>ชื่อห้องประชุม</th>
                                                    <th>ความจุ (ที่นั่ง)</th>
                                                    <th>สถานที่</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <!-- Rows will be added dynamically by JavaScript -->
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
                    <div class="col-6">
                        <!-- Card -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">สื่อโสตทัศนูปกรณ์</h4>
                                <div class="row form-material">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="equipments">
                                                <thead>
                                                <tr>
                                                    <th>เลือก</th>
                                                    <th>สื่อฯ</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach ($equipments as $dat): ?>
                                                    <?php $checkboxId = 'checkbox_' . htmlspecialchars($dat['id'] ?? ''); ?>
                                                    <tr>
                                                        <td><input type="checkbox" id="<?php echo $checkboxId; ?>" name="equipments[]" value="<?php echo htmlspecialchars($dat['id'] ?? ''); ?>"></td>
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
                    <div class="col-6">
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
                                                    <th>เลือก</th>
                                                    <th>จัดเลี้ยง</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach ($foods as $dat): ?>
                                                    <?php $checkboxId = 'checkbox_' . htmlspecialchars($dat['id'] ?? ''); ?>
                                                    <tr>
                                                        <td><input type="checkbox" id="<?php echo $checkboxId; ?>" name="foods[]" value="<?php echo htmlspecialchars($dat['id'] ?? ''); ?>"></td>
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
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary" id="btn_reserve">จองห้องประชุม</button>
                </div>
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
    <script src="./plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="./plugins/clockpicker/dist/jquery-clockpicker.min.js"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="./plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="./plugins/timepicker/bootstrap-timepicker.min.js"></script>

    <script src="./plugins/tables/js/jquery.dataTables.min.js"></script>
    <script src="./plugins/tables/js/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="./plugins/tables/js/datatable-init/datatable-basic.min.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            let tableBody = document.getElementById('selected_attendees').querySelector('tbody');
            tableBody.innerHTML = ''; // Clear the table body content
        });

        function updateAttendeesAmount(){
            let rowCount = document.getElementById('selected_attendees').querySelector('tbody').rows.length;
            rowCount += document.getElementById('data_external').querySelector('tbody').rows.length;

            document.getElementById('attendees_amount').innerText = rowCount;
        }

        function updateRunningNumbers() {
            let rows = document.querySelectorAll('#selected_attendees tbody tr');
            let count = 1;

            rows.forEach(function(row) {
                if (row.style.display !== 'none') { // Skip hidden rows
                    let firstCell = row.querySelector('td:first-child');
                    firstCell.textContent = count;
                    count++;
                }
            });
        }
        // Array of checkbox IDs
        let checkboxIds = <?php echo json_encode(array_map(function($dat) { return 'checkbox_' . htmlspecialchars($dat['employee_code'] ?? ''); }, $attendees)); ?>;

        checkboxIds.forEach(function(id) {
            let checkbox = document.getElementById(id);
            checkbox.addEventListener('change', function() {
                let tableBody = document.getElementById('selected_attendees').querySelector('tbody');

                if (checkbox.checked) {
                    // Add the selected row
                    let row = document.createElement('tr');
                    row.id = 'row_' + checkbox.value;
                    row.innerHTML = `
                        <td></td>
                        <td>${checkbox.dataset.name}</td>
                        <td>${checkbox.dataset.lastname}</td>
                        <td>${checkbox.dataset.position}</td>
                        <td>${checkbox.dataset.department}</td>
                        <td>${checkbox.dataset.email}</td>
                    `;
                    tableBody.appendChild(row);
                } else {
                    // Remove the unselected row
                    let rowToRemove = document.getElementById('row_' + checkbox.value);
                    if (rowToRemove) {
                        tableBody.removeChild(rowToRemove);
                    }
                }
                updateAttendeesAmount();
                updateRunningNumbers();
            });
        });



        (function($) {
            "use strict"
            let today = new Date();
            let tomorrow = new Date(today);
            tomorrow.setDate(today.getDate() + 1);
            // MAterial Date picker
            $('#meeting_date').bootstrapMaterialDatePicker({
                weekStart: 0,
                time: false,
                format: 'DD/MM/YYYY',
                minDate: tomorrow // Set minimum date to the next day
            });
            $('#timepicker').bootstrapMaterialDatePicker({
                format: 'HH:mm',
                time: true,
                date: false
            });
            $('#date-format').bootstrapMaterialDatePicker({
                format: 'dddd DD MMMM YYYY - HH:mm'
            });
            // Clock pickers
            $('#single-input').clockpicker({
                placement: 'bottom',
                align: 'left',
                autoclose: true,
                'default': 'now'
            });
            $('.clockpicker').clockpicker({
                donetext: 'Done',
            }).find('input').change(function() {
                console.log(this.value);
            });

            $('#check-minutes').click(function(e) {
                // Have to stop propagation here
                e.stopPropagation();
                input.clockpicker('show').clockpicker('toggleView', 'minutes');
            });
            if (/mobile/i.test(navigator.userAgent)) {
                $('input').prop('readOnly', true);
            }
            // Date Picker
            jQuery('.mydatepicker, #datepicker').datepicker();
            jQuery('#datepicker-autoclose').datepicker({
                autoclose: true,
                todayHighlight: true
            });

        })(jQuery);

        document.getElementById('btn-find-meeting-room').addEventListener('click', function(event) {
            event.preventDefault(); // Prevent form submission if this button is within a form


            const topicSelect = document.getElementById('topic');
            const meetingDate = document.getElementById('meeting_date').value;
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;
            const selectedTopicId = topicSelect.value;
            const selectedTopicText = topicSelect.options[topicSelect.selectedIndex].text;

            // Get selected attendees
            const selectedAttendees = [];
            const checkboxes = document.querySelectorAll('input[name="attendees[]"]:checked');
            checkboxes.forEach(function(checkbox) {
                selectedAttendees.push(checkbox.value);
            });

            // Now you have selectedTopicId, selectedTopicText, and selectedAttendees
            console.log('Selected Topic ID:', selectedTopicId);
            console.log('Selected Topic:', selectedTopicText);
            console.log('Selected Attendees:', selectedAttendees);
            console.log('Selected meetingDate:', meetingDate);
            console.log('Selected startTime:', startTime);
            console.log('Selected endTime:', endTime);

            // Prepare data for API request
            const requestData = {
                topic: selectedTopicId,
                attendees: selectedAttendees,
                meetingDate: meetingDate,
                startTime: startTime,
                endTime: endTime,
            };

            // Send POST request to the API
            fetch('api_find_meeting_room.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(requestData)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Update the table with meeting rooms
                        console.log(data.meeting_rooms);
                        updateMeetingRoomsTable(data.meeting_rooms);
                    } else {
                        // Handle error
                        console.error('Error:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                });
        });

        function updateMeetingRoomsTable(meetingRooms) {

            const tableBody = document.querySelector('#available_meeting_room tbody');

            // Clear existing rows
            tableBody.innerHTML = '';

            // Add rows for each meeting room
            meetingRooms.available_rooms.forEach((room, index) => {
                const row = document.createElement('tr');
                // Check if the room is recommended
                if (room.recommend === 'Y') {
                    row.style.backgroundColor = '#dff0d8'; // Set to your desired color, e.g., light green
                }
                row.innerHTML = `
                    <td><input type="radio" name="meeting_room" value="${room.id}" id="room_${index}"></td>
                    <td>${room.name}</td>
                    <td>${room.capacity}</td>
                    <td>${room.location}</td>
                `;
                tableBody.appendChild(row);
            });

            // If no data, show a message
            if (meetingRooms.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = '<td colspan="3">No meeting rooms available</td>';
                tableBody.appendChild(row);
            }
        }

        // Function to get the selected meeting room
        function getSelectedMeetingRoom() {
            const selectedRadio = document.querySelector('input[name="meeting_room"]:checked');
            if (selectedRadio) {
                return selectedRadio.value;
            } else {
                console.log('No meeting room selected.');
                return null;
            }
        }

        document.getElementById('btn_reserve').addEventListener('click', function(event) {

            event.preventDefault();
            const button = this;
            button.disabled = true;
            button.textContent = 'ประมวลผล...';

            const meeting_date = document.getElementById('meeting_date').value;
            const start_time = document.getElementById('start_time').value;
            const end_time = document.getElementById('end_time').value;
            const topic = document.getElementById('topic').value;
            const meeting_topic = document.getElementById('meeting_topic').value;

            const selectedAttendees = [];
            let checkboxes = document.querySelectorAll('input[name="attendees[]"]:checked');
            checkboxes.forEach(function(checkbox) {
                selectedAttendees.push(checkbox.value);
            });

            const externalTableBody = document.getElementById('data_external').getElementsByTagName('tbody')[0];
            const externalRows = externalTableBody.rows;
            const externalList = [];

            // Loop through each row and extract data
            for (let i = 1; i < externalRows.length; i++) {
                const cells = externalRows[i].cells;
                const rowData = {
                    fullname: cells[0]?.textContent.trim() || '',
                    position: cells[1]?.textContent.trim() || '',
                    department: cells[2]?.textContent.trim() || '',
                    email: cells[3]?.textContent.trim() || ''
                };
                externalList.push(rowData);
            }

            const selectedEquipment = [];
            checkboxes = document.querySelectorAll('input[name="equipments[]"]:checked');
            checkboxes.forEach(function(checkbox) {
                selectedEquipment.push(checkbox.value);
            });

            const selectedFood = [];
            checkboxes = document.querySelectorAll('input[name="foods[]"]:checked');
            checkboxes.forEach(function(checkbox) {
                selectedFood.push(checkbox.value);
            });

            const radios = document.querySelectorAll('input[name="meeting_room"]');
            let selectedRoom = null;

            // Loop through the radio buttons to find the checked one
            radios.forEach(radio => {
                if (radio.checked) {
                    selectedRoom = {
                        id: radio.value
                    };
                }
            });
            const fileInput = document.getElementById('file_upload');
            const files = fileInput.files;

            console.log('Meeting Date:', meeting_date);
            console.log('Start Time:', start_time);
            console.log('End Time:', end_time);
            console.log('Topic:', topic);
            console.log('Meeting Topic:', meeting_topic);
            console.log('selectedAttendees:', selectedAttendees);
            console.log('external:', externalList);
            console.log('selectedEquipment:', selectedEquipment);
            console.log('selectedFood:', selectedFood);
            console.log('Selected Room ID:', selectedRoom.id);
            console.log('files.length:', files.length);

            const data = {
                meeting_date: meeting_date,
                start_time: start_time,
                end_time: end_time,
                topic: topic,
                meeting_topic: meeting_topic,
                selectedAttendees: selectedAttendees,
                externalList: externalList,
                selectedEquipment: selectedEquipment,
                selectedFood: selectedFood,
                selectedRoom: selectedRoom,
                user: '<?php echo htmlspecialchars($_SESSION['username']); ?>'
            };


            fetch('api_reserve.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(responseData => {
                // Handle file upload after meeting is successfully saved
                    if(files.length > 0) {
                        const formData = new FormData();
                        for (let i = 0; i < files.length; i++) {
                            formData.append('files[]', files[i]);
                        }
                        formData.append('meeting_id', responseData.meeting_id);

                        fetch('api_upload.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(uploadResponse => uploadResponse.json())
                            .then(uploadData => {
                                if (uploadData.status === 'success') {
                                    //window.location.href = 'reserve_list.php';
                                    //alert('Success');
                                } else {
                                    console.error('File Upload Error:', uploadData.message);
                                    alert('An error occurred while uploading files.');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('An error occurred during file upload.');
                            });
                    }
                    fetch('api_reserve_process.php?action=reserve_notification', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: responseData.meeting_id
                        })
                    })
                        .then(data => {
                            window.location.href = 'reserve_list.php';
                        })
            }).catch((error) => {
                console.error('Error:', error);
                alert('An error occurred while saving the meeting. >> ' . error);
            });

        });

        document.getElementById('file_upload').addEventListener('change', function(event) {
            const files = event.target.files;
            const maxSize = 10 * 1024 * 1024; // 10 MB in bytes

            for (let i = 0; i < files.length; i++) {
                if (files[i].size > maxSize) {
                    alert('The file "' + files[i].name + '" exceeds the maximum size of 10 MB.');
                    // Clear the file input if a file exceeds the size limit
                    event.target.value = '';
                    break;
                }
            }
        });
    </script>
</body>

</html>