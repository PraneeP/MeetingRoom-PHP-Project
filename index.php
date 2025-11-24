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
    $stmt = $pdo->query("SELECT
                M.name,
                M.id,
                M.capacity,
                M.location,
                RM.*
            FROM meeting_room M
                LEFT OUTER JOIN (SELECT
                R.room_id,
                COUNT(*) total,
                SUM(IF(R.status = 'APPROVED', 1, 0)) approve,
                SUM(IF(R.status = 'PENDING', 1, 0)) pending,
                SUM(IF(R.status = 'REJECTED', 1, 0)) reject
            FROM reserve_meeting R WHERE R.status = 'APPROVED'
            GROUP BY R.room_id) RM ON M.id = RM.room_id");

    // Fetch all rows
    $meeting_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->query("SELECT
                                    COUNT(*) total,
                                    SUM(IF(R.status = 'APPROVED', 1, 0)) approve,
                                    SUM(IF(R.status = 'PENDING', 1, 0)) pending,
                                    SUM(IF(R.status = 'REJECTED', 1, 0)) reject
                                FROM reserve_meeting R");
    $reserve_stat = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $pdo->query("SELECT M.meeting_date, M.start_time, M.end_time, CONCAT(M.meeting_topic, ' : ', R.name) as meeting_topic FROM reserve_meeting M INNER JOIN meeting_room R ON M.room_id = R.id WHERE M.status = 'APPROVED'");
    $meeting_approve = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $meeting_approve_json = json_encode($meeting_approve);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include '_template_header.php'; ?>
    <link href="./plugins/fullcalendar/css/fullcalendar.min.css" rel="stylesheet">
    <style>
        .popup {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
    </style>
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
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-1">
                            <div class="card-body">
                                <h3 class="card-title text-white">จองทั้งหมด</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?php echo htmlspecialchars($reserve_stat['total']); ?></h2>
<!--                                    <p class="text-white mb-0">Jan - March 2019</p>-->
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-align-justify"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-2">
                            <div class="card-body">
                                <h3 class="card-title text-white">รอดำเนินการ</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?php echo htmlspecialchars($reserve_stat['pending']); ?></h2>
<!--                                    <p class="text-white mb-0">Jan - March 2019</p>-->
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-ticket"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-3">
                            <div class="card-body">
                                <h3 class="card-title text-white">อนุมัติ</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?php echo htmlspecialchars($reserve_stat['approve']); ?></h2>
<!--                                    <p class="text-white mb-0">Jan - March 2019</p>-->
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-check"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card gradient-4">
                            <div class="card-body">
                                <h3 class="card-title text-white">ไม่อนุมัติ</h3>
                                <div class="d-inline-block">
                                    <h2 class="text-white"><?php echo htmlspecialchars($reserve_stat['reject']); ?></h2>
<!--                                    <p class="text-white mb-0">Jan - March 2019</p>-->
                                </div>
                                <span class="float-right display-5 opacity-5"><i class="fa fa-times"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card" style="height: 700px;">
                            <div class="card-body">
                                <div class="card-title">
                                    <h4>ปฏิทิน</h4>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-box m-b-50">
                                            <div id="calendar"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /# card -->
                    </div>
                    <div class="col-lg-6">
                        <div class="card" style="height: 700px;">
                            <div class="card-body">
                                <h4 class="card-title">การใช้งานห้องประชุม</h4>
                                <div id="flotPie1" class="flot-chart" style="height: 500px;"></div>
                                <center>
                                    <div id="legendContainer" style="margin-top: 10px;"></div>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="active-member">
                                    <div class="table-responsive">
                                        <h3>สถิติการจองห้องประชุม</h3>
                                        <table class="table table-xs mb-0 table-striped table-bordered zero-configuration">
                                            <thead>
                                            <tr>
                                                <th>ชื่อห้องประชุม</th>
                                                <th>ความจุ (ที่นั่ง)</th>
                                                <th>สถานที่</th>
                                                <th>ขอจองทั้งหมด</th>
                                                <th>รออนุมัติ</th>
                                                <th>อนุมัติ</th>
                                                <th>ไม่อนุมัติ</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            <?php foreach ($meeting_rooms as $room): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($room['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($room['capacity']); ?></td>
                                                    <td><?php echo htmlspecialchars($room['location']); ?></td>

                                                    <td><?php echo htmlspecialchars($room['total'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($room['pending'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($room['approve'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($room['reject'] ?? ''); ?></td>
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

        <!--  flot-chart js -->
    <script src="./plugins/flot/js/jquery.flot.min.js"></script>
    <script src="./plugins/flot/js/jquery.flot.pie.js"></script>
    <script src="./plugins/flot/js/jquery.flot.resize.js"></script>
    <script src="./plugins/flot/js/jquery.flot.spline.js"></script>
<!--    <script src="./plugins/flot/js/jquery.flot.init.js"></script>-->

    <script src="./plugins/jqueryui/js/jquery-ui.min.js"></script>
    <script src="./plugins/moment/moment.min.js"></script>
    <script src="./plugins/fullcalendar/js/fullcalendar.min.js"></script>
    <script src="./js/plugins-init/fullcalendar-init.js"></script>

    <script>
        var piedata = <?php echo json_encode($meeting_rooms); ?>;
        function labelFormatter(label, series) {
            return "<div style='font-size:8pt; text-align:center; padding:2px; color:white;'>" + label + "<br/>" + Math.round(series.percent) + "%</div>";
        }
        $(document).ready(function() {
            // Ensure that piedata is defined
            if (typeof piedata !== 'undefined') {
                // Prepare pie chart data
                var plotData = piedata.map(function (room) {
                    return {
                        label: room.name, // Use room name as the label
                        data: room.approve // Use the number of approved reservations
                    };
                });

                // Plot the pie chart
                $.plot('#flotPie1', plotData, {
                    series: {
                        pie: {
                            show: true,
                            radius: 1,
                            label: {
                                show: true,
                                radius: 2 / 3,
                                formatter: labelFormatter,
                                threshold: 0.1
                            }
                        }
                    },
                    grid: {
                        hoverable: true,
                        clickable: true
                    },
                    legend: {
                        show: true,
                        position: 'south', // Position the legend at the bottom
                        margin: [0, 0], // Adjust margin as needed
                        backgroundOpacity: 0, // Adjust the opacity if needed
                        container: $('#legendContainer'), // Optional: specify a container for more control
                    }
                });
            } else {
                console.error('No data available for the pie chart.');
            }
        });


        ! function(e) {
            "use strict";
            var t = function() {
                this.$body = e("body"), this.$calendar = e("#calendar"), this.$calendarObj = null
            };
            t.prototype.init = function() {
                var meetingApprove = <?php echo $meeting_approve_json; ?>;

                // Function to parse date and time
                function parseDate(dateStr, timeStr) {
                    var [day, month, year] = dateStr.split('/').map(Number);
                    var [hours, minutes] = timeStr.split(':').map(Number);
                    return new Date(year, month - 1, day, hours, minutes); // Months are 0-based
                }
                const events = meetingApprove.map(function (meeting) {
                    const startDate = parseDate(meeting.meeting_date, meeting.start_time);
                    const endDate = parseDate(meeting.meeting_date, meeting.end_time);

                    return {
                        title: meeting.meeting_topic,
                        start: startDate,
                        end: endDate,
                        className: "bg-dark" // or any class based on your needs
                    };
                });
                const o = this;
                o.$calendarObj = o.$calendar.fullCalendar({
                    defaultView: "month",
                    handleWindowResize: !0,
                    // height: e(window).height() - 200,
                    height: 600,
                    header: {
                        left: "prev,next today",
                        center: "title",
                        right: "month,agendaWeek,agendaDay"
                    },
                    events: events,
                    editable: 0,
                    droppable: 0,
                    eventLimit: !0,
                    selectable: 0,
                    eventClick: function(calEvent, jsEvent, view) {
                        // Create a simple popup with event details
                        var popupContent = `<div>
                                    <h4>${calEvent.title} : (${calEvent.start.format('HH:mm')} - ${calEvent.end.format('HH:mm')})</h4>
                                </div>`;

                        // Show the popup
                        showPopup(popupContent);
                    },
                    dayClick: function(date, jsEvent, view) {
                        // Get all events from the calendar
                        var allEvents = $('#calendar').fullCalendar('clientEvents');

                        // Filter events for the clicked day
                        var eventsForDay = allEvents.filter(function(event) {
                            // Check if the event start date matches the clicked date
                            return event.start.isSame(date, 'day');
                        });

                        // Initialize an empty string to build the event list
                        var eventList = 'Events for ' + date.format('YYYY-MM-DD') + ':\n';

                        var popupContent = ``;
                        if (eventsForDay.length > 0) {
                            // Loop through events for the clicked day and append details to the eventList
                            eventsForDay.forEach(function(event) {
                                // eventList += 'Title: ' + event.title + '\n';
                                // eventList += 'Start: ' + event.start.format('YYYY-MM-DD HH:mm') + '\n';
                                // if (event.end) {
                                //     eventList += 'End: ' + event.end.format('YYYY-MM-DD HH:mm') + '\n';
                                // }
                                // eventList += '---\n'; // Divider between events


                                popupContent += `<div>
                                    <h4>${event.title} : (${event.start.format('HH:mm')} - ${event.end.format('HH:mm')})</h4>
                                </div>`;
                            });
                            showPopup(popupContent);
                        }
                    }
                })
            }, e.CalendarApp = new t, e.CalendarApp.Constructor = t
        }(window.jQuery),
            function(e) {
                "use strict";
                e.CalendarApp.init()
            }(window.jQuery);

        // Function to show the popup
        function showPopup(content) {
            var popup = document.createElement('div');
            popup.className = 'popup';
            popup.innerHTML = content;

            // Style the popup (optional)
            popup.style.position = 'absolute';
            popup.style.top = '50%';
            popup.style.left = '50%';
            popup.style.transform = 'translate(-50%, -50%)';
            popup.style.backgroundColor = '#fff';
            popup.style.padding = '20px';
            popup.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.2)';
            popup.style.zIndex = 1000;

            // Add a close button
            var closeButton = document.createElement('button');
            closeButton.textContent = 'Close';
            closeButton.className= 'btn btn-primary';
            closeButton.onclick = function() {
                document.body.removeChild(popup);
            };

            popup.appendChild(closeButton);
            document.body.appendChild(popup);
        }
    </script>
</body>

</html>