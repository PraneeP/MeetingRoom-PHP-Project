
        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <div class="brand-logo">
                <a href="index.php">
                    <b class="logo-abbr"><img src="images/logo.png" alt=""> </b>
                    <span class="logo-compact"><img src="./images/logo-compact.png" alt=""></span>
                    <span class="brand-title">
                        <center>
                            <img src="images/STIN_ID_Logo_text_1.png" style="height: 20px" alt="">
                        </center>
                    </span>
                </a>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">    
            <div class="header-content clearfix">
                
                <div class="nav-control">
                    <div class="hamburger">
                        
                    </div>
                </div>
                <div class="header-left">
                    <h4><br />
                        Welcome,
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                        <?php echo htmlspecialchars($_SESSION['name']); ?>
                        <?php echo htmlspecialchars($_SESSION['last_name']); ?>
                    </h4>
                </div>
                <div class="header-right">
                    <ul class="clearfix">
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                                <span class="active"></span>
                                <?php

                                // Check if the username is set and matches 'USER'
                                if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'USER') {
                                    echo '<img src="images/logo_user.png" height="40" width="40" alt="User Logo">';
                                }else{
                                    echo '<img src="images/logo_admin.png" height="40" width="40" alt="User Logo">';
                                }
                                ?>
                            </div>
                            <div class="drop-down dropdown-profile   dropdown-menu">
                                <div class="dropdown-content-body">
                                    <ul>
                                        <!-- <li>
                                            <a href="app-profile.php"><i class="icon-user"></i> <span>Profile</span></a>
                                        </li> -->
                                        
                                        <!-- <hr class="my-2"> -->
                                        <li><a href="logout.php"><i class="icon-key"></i> <span>ออกจากระบบ</span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="nk-sidebar">           
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                    <li>
                        <a href="index.php" aria-expanded="false">
                            <i class="icon-speedometer menu-icon"></i><span class="nav-text">หน้าหลัก</span>
                        </a>
                    </li>
                    <li>
                        <a href="reserve.php" aria-expanded="false">
                            <i class="icon-menu menu-icon"></i><span class="nav-text">จองห้องประชุม</span>
                        </a>
                    </li>
                    <li>
                        <a href="reserve_list.php" aria-expanded="false">
                            <i class="icon-menu menu-icon"></i><span class="nav-text">ตรวจสอบสถานะการจอง</span>
                        </a>
                    </li>
                    <li>
                        <a href="meeting_room_view.php" aria-expanded="false">
                            <i class="icon-menu menu-icon"></i><span class="nav-text">ห้องประชุม</span>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN') { ?>
                        <li class="nav-label">---------</li>
                        <li class="nav-label">ADMIN</li>

                        <li>
                            <a href="reserve_list_admin.php" aria-expanded="false">
                                <i class="icon-globe-alt menu-icon"></i><span class="nav-text">ตรวจสอบการจองห้องประชุม</span>
                            </a>
                        </li>
                        <li>
                            <a href="user.php" aria-expanded="false">
                                <i class="icon-globe-alt menu-icon"></i><span class="nav-text">ระบบการจัดการรายชื่อผู้ใช้งาน</span>
                            </a>
                        </li>
                        <li>
                            <a href="position.php" aria-expanded="false">
                                <i class="icon-globe-alt menu-icon"></i><span class="nav-text">ระบบการจัดการตําแหน่ง</span>
                            </a>
                        </li>
                        <li>
                            <a href="meeting_topic.php" aria-expanded="false">
                                <i class="icon-globe-alt menu-icon"></i><span class="nav-text">ระบบการจัดการหัวข้อการประชุม</span>
                            </a>
                        </li>
                        <li>
                            <a href="meeting_room.php" aria-expanded="false">
                                <i class="icon-globe-alt menu-icon"></i><span class="nav-text">ระบบการจัดการห้องประชุม</span>
                            </a>
                        </li>
                        <li>
                            <a href="equipment.php" aria-expanded="false">
                                <i class="icon-globe-alt menu-icon"></i><span class="nav-text">ระบบการจัดการสื่อโสตทัศนูปกรณ์</span>
                            </a>
                        </li>
                        <li>
                            <a href="food.php" aria-expanded="false">
                                <i class="icon-globe-alt menu-icon"></i><span class="nav-text">ระบบการจัดการการจัดเลี้ยง</span>
                            </a>
                        </li>
                        <li>
                            <a href="report.php" aria-expanded="false">
                                <i class="icon-globe-alt menu-icon"></i><span class="nav-text">รายงาน</span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->