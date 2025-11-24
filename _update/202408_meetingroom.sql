/*
 Navicat Premium Data Transfer

 Source Server         : $$$ localhost
 Source Server Type    : MySQL
 Source Server Version : 80026 (8.0.26)
 Source Host           : localhost:3306
 Source Schema         : 202408_meetingroom

 Target Server Type    : MySQL
 Target Server Version : 80026 (8.0.26)
 File Encoding         : 65001

 Date: 30/08/2024 05:50:56
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for equipment
-- ----------------------------
DROP TABLE IF EXISTS `equipment`;
CREATE TABLE `equipment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of equipment
-- ----------------------------
BEGIN;
INSERT INTO `equipment` (`id`, `name`) VALUES (1, 'กล้องVideo Conference');
INSERT INTO `equipment` (`id`, `name`) VALUES (2, 'LCD Projector');
INSERT INTO `equipment` (`id`, `name`) VALUES (3, 'Computer Notebook');
INSERT INTO `equipment` (`id`, `name`) VALUES (4, 'Computer PC');
INSERT INTO `equipment` (`id`, `name`) VALUES (5, 'Microphone');
INSERT INTO `equipment` (`id`, `name`) VALUES (6, 'Digital Visualizer');
INSERT INTO `equipment` (`id`, `name`) VALUES (7, 'Printer');
INSERT INTO `equipment` (`id`, `name`) VALUES (9, 'จอ โทรทัศน์');
COMMIT;

-- ----------------------------
-- Table structure for food
-- ----------------------------
DROP TABLE IF EXISTS `food`;
CREATE TABLE `food` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of food
-- ----------------------------
BEGIN;
INSERT INTO `food` (`id`, `name`) VALUES (1, 'จัดเลี้้ยง : กาแฟ/ชา (เช้า)');
INSERT INTO `food` (`id`, `name`) VALUES (3, 'จัดเลี้ยง : อาหารกลางวัน');
INSERT INTO `food` (`id`, `name`) VALUES (4, 'จัดเลี้้ยง : กาแฟ/ชา (บ่าย)');
INSERT INTO `food` (`id`, `name`) VALUES (5, 'ไม่จัดเลี้ยง');
COMMIT;

-- ----------------------------
-- Table structure for meeting_room
-- ----------------------------
DROP TABLE IF EXISTS `meeting_room`;
CREATE TABLE `meeting_room` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `capacity` int DEFAULT NULL,
  `location` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin;

-- ----------------------------
-- Records of meeting_room
-- ----------------------------
BEGIN;
INSERT INTO `meeting_room` (`id`, `name`, `capacity`, `location`) VALUES (1, 'ห้องประชุม 910', 40, 'ชั้น 9 อาคารสิรินธรฯ 60 พรรษา สถาบันการพยาบาลศรีสวรินทิรา สภากาชาดไทย');
INSERT INTO `meeting_room` (`id`, `name`, `capacity`, `location`) VALUES (2, 'ห้องประชุม 911', 40, 'ชั้น 9 อาคารสิรินธรฯ 60 พรรษา สถาบันการพยาบาลศรีสวรินทิรา สภากาชาดไทย');
INSERT INTO `meeting_room` (`id`, `name`, `capacity`, `location`) VALUES (3, 'ห้องประชุม 912', 40, 'ชั้น 9 อาคารสิรินธรฯ 60 พรรษา สถาบันการพยาบาลศรีสวรินทิรา สภากาชาดไทย');
INSERT INTO `meeting_room` (`id`, `name`, `capacity`, `location`) VALUES (4, 'ห้องประชุมนายเจริญ คุณหญิงวรรณา สิริวัฒนภักดี (902/3)', 40, 'ชั้น 9 อาคารเฉลิมพระเกียรติ 6 รอบ พระชนมพรรษา สถาบันการพยาบาลศรีสวรินทิรา สภากาชาดไทย');
INSERT INTO `meeting_room` (`id`, `name`, `capacity`, `location`) VALUES (9, ' ห้องประชุม พ.อ. นพ.เยื้อง ท่านผู้หญิงประเทือง คชภักดี (802/4) ', 40, 'ชั้น 8 อาคารเฉลิมพระเกียรติ 6 รอบ พระชนมพรรษา สถาบันการพยาบาล ศรีสวรินทิรา สภากาชาดไทย ');
INSERT INTO `meeting_room` (`id`, `name`, `capacity`, `location`) VALUES (10, ' ห้องประชุม 802/1 ', 20, 'ชั้น 8 อาคารเฉลิมพระเกียรติ 6 รอบ พระชนมพรรษา สถาบันการพยาบาล ศรีสวรินทิรา สภากาชาดไทย ');
INSERT INTO `meeting_room` (`id`, `name`, `capacity`, `location`) VALUES (11, 'ห้องประชุม 502', 20, 'ชั้น 5 อาคารเฉลิมพระเกียรติ 6 รอบ พระชนมพรรษา สถาบันการพยาบาล ศรีสวรินทิรา สภากาชาดไทย ');
COMMIT;

-- ----------------------------
-- Table structure for meeting_topic
-- ----------------------------
DROP TABLE IF EXISTS `meeting_topic`;
CREATE TABLE `meeting_topic` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of meeting_topic
-- ----------------------------
BEGIN;
INSERT INTO `meeting_topic` (`id`, `name`) VALUES (1, 'ประชุมการเงิน');
INSERT INTO `meeting_topic` (`id`, `name`) VALUES (2, 'ประชุมวิจัย');
INSERT INTO `meeting_topic` (`id`, `name`) VALUES (3, 'ประชุมจัดซื้อจัดจ้าง/ตรวจรับงาน');
INSERT INTO `meeting_topic` (`id`, `name`) VALUES (4, 'ประชุมบุคลากร');
INSERT INTO `meeting_topic` (`id`, `name`) VALUES (5, 'ประชุม QA/ Edpec/ SAR/ งานแผน');
INSERT INTO `meeting_topic` (`id`, `name`) VALUES (6, 'ประชุมจัดการศึกษา');
INSERT INTO `meeting_topic` (`id`, `name`) VALUES (7, 'ประชุมเทคโนโลยีสารสนเทศ');
INSERT INTO `meeting_topic` (`id`, `name`) VALUES (8, 'ประชุมเรื่องอื่นๆ');
COMMIT;

-- ----------------------------
-- Table structure for meeting_topic_map_room
-- ----------------------------
DROP TABLE IF EXISTS `meeting_topic_map_room`;
CREATE TABLE `meeting_topic_map_room` (
  `id` int NOT NULL AUTO_INCREMENT,
  `topic_id` int NOT NULL,
  `room_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of meeting_topic_map_room
-- ----------------------------
BEGIN;
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (63, 5, 1);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (64, 5, 2);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (65, 5, 3);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (66, 5, 4);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (67, 5, 9);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (68, 5, 10);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (69, 5, 11);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (70, 1, 1);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (71, 1, 2);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (72, 1, 3);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (73, 1, 4);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (74, 1, 9);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (75, 1, 10);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (76, 1, 11);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (77, 6, 1);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (78, 6, 2);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (79, 6, 3);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (80, 6, 4);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (81, 6, 9);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (82, 6, 10);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (83, 6, 11);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (84, 3, 1);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (85, 3, 2);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (86, 3, 3);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (87, 3, 4);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (88, 3, 9);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (89, 3, 10);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (90, 3, 11);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (98, 4, 1);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (99, 4, 2);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (100, 4, 3);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (101, 4, 4);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (102, 4, 9);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (103, 4, 10);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (104, 4, 11);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (105, 2, 1);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (106, 2, 2);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (107, 2, 3);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (108, 2, 4);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (109, 2, 9);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (110, 2, 10);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (111, 2, 11);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (112, 7, 1);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (113, 7, 2);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (114, 7, 3);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (115, 7, 4);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (116, 7, 9);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (117, 7, 10);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (118, 7, 11);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (119, 8, 1);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (120, 8, 2);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (121, 8, 3);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (122, 8, 4);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (123, 8, 9);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (124, 8, 10);
INSERT INTO `meeting_topic_map_room` (`id`, `topic_id`, `room_id`) VALUES (125, 8, 11);
COMMIT;

-- ----------------------------
-- Table structure for position
-- ----------------------------
DROP TABLE IF EXISTS `position`;
CREATE TABLE `position` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `priority` int NOT NULL DEFAULT '9999',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of position
-- ----------------------------
BEGIN;
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (1, 'อธิการบดี', 1);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (2, 'รองอธิการบดี', 2);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (3, 'คณบดีสำนักวิชาบัณฑิตศึกษา', 3);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (4, 'คณบดีสำนักวิชาพยาบาลศาสตร์', 4);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (5, 'รองคณบดี', 5);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (6, 'ผู้อำนวยการสำนักงานสถาบัน', 6);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (7, 'ผู้อำนวยการศูนย์บริการการพยาบาล', 7);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (8, 'ผู้อำนวยการศูนย์วิจัยและนวัตกรรม', 8);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (9, 'อาจารย์', 9);
INSERT INTO `position` (`id`, `name`, `priority`) VALUES (10, 'เจ้าหน้าที่', 10);
COMMIT;

-- ----------------------------
-- Table structure for position_map_room
-- ----------------------------
DROP TABLE IF EXISTS `position_map_room`;
CREATE TABLE `position_map_room` (
  `id` int NOT NULL AUTO_INCREMENT,
  `position_id` int NOT NULL,
  `room_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `position_map_room_position_id_index` (`position_id`)
) ENGINE=InnoDB AUTO_INCREMENT=233 DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of position_map_room
-- ----------------------------
BEGIN;
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (198, 1, 1);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (199, 1, 2);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (200, 1, 3);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (204, 2, 1);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (205, 2, 2);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (206, 2, 3);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (207, 3, 2);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (208, 3, 3);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (209, 3, 4);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (210, 4, 2);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (211, 4, 3);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (212, 4, 4);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (213, 5, 2);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (214, 5, 3);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (215, 5, 4);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (216, 6, 2);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (217, 6, 3);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (218, 6, 4);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (219, 7, 2);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (220, 7, 3);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (221, 7, 4);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (222, 8, 2);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (223, 8, 3);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (224, 8, 4);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (225, 9, 4);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (226, 9, 9);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (227, 9, 10);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (228, 9, 11);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (229, 10, 4);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (230, 10, 9);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (231, 10, 10);
INSERT INTO `position_map_room` (`id`, `position_id`, `room_id`) VALUES (232, 10, 11);
COMMIT;

-- ----------------------------
-- Table structure for reserve_meeting
-- ----------------------------
DROP TABLE IF EXISTS `reserve_meeting`;
CREATE TABLE `reserve_meeting` (
  `id` int NOT NULL AUTO_INCREMENT,
  `meeting_date` varchar(20) NOT NULL,
  `start_time` varchar(20) NOT NULL,
  `end_time` varchar(20) NOT NULL,
  `topic` varchar(255) NOT NULL,
  `meeting_topic` varchar(255) NOT NULL,
  `room_id` int NOT NULL,
  `request_dt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_update_dt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(50) DEFAULT 'PENDING',
  `user_reserve` varchar(255) DEFAULT NULL,
  `user_last_update` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_id` (`room_id`),
  CONSTRAINT `reserve_meeting_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `meeting_room` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of reserve_meeting
-- ----------------------------
BEGIN;
INSERT INTO `reserve_meeting` (`id`, `meeting_date`, `start_time`, `end_time`, `topic`, `meeting_topic`, `room_id`, `request_dt`, `last_update_dt`, `status`, `user_reserve`, `user_last_update`) VALUES (1, '27/08/2024', '12:00', '13:00', '1', '', 1, '2024-08-26 23:48:24', '2024-08-26 23:48:24', 'PENDING', NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for reserve_meeting_attendees
-- ----------------------------
DROP TABLE IF EXISTS `reserve_meeting_attendees`;
CREATE TABLE `reserve_meeting_attendees` (
  `id` int NOT NULL AUTO_INCREMENT,
  `meeting_id` int NOT NULL,
  `attendee_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `meeting_id` (`meeting_id`),
  CONSTRAINT `reserve_meeting_attendees_ibfk_1` FOREIGN KEY (`meeting_id`) REFERENCES `reserve_meeting` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of reserve_meeting_attendees
-- ----------------------------
BEGIN;
INSERT INTO `reserve_meeting_attendees` (`id`, `meeting_id`, `attendee_id`) VALUES (1, 1, 3);
INSERT INTO `reserve_meeting_attendees` (`id`, `meeting_id`, `attendee_id`) VALUES (2, 1, 9);
COMMIT;

-- ----------------------------
-- Table structure for reserve_meeting_equipment
-- ----------------------------
DROP TABLE IF EXISTS `reserve_meeting_equipment`;
CREATE TABLE `reserve_meeting_equipment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `meeting_id` int NOT NULL,
  `equipment_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `equipment_id` (`equipment_id`),
  KEY `meeting_id` (`meeting_id`),
  CONSTRAINT `reserve_meeting_equipment_ibfk_1` FOREIGN KEY (`meeting_id`) REFERENCES `reserve_meeting` (`id`),
  CONSTRAINT `reserve_meeting_equipment_ibfk_2` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of reserve_meeting_equipment
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for reserve_meeting_external
-- ----------------------------
DROP TABLE IF EXISTS `reserve_meeting_external`;
CREATE TABLE `reserve_meeting_external` (
  `id` int NOT NULL AUTO_INCREMENT,
  `meeting_id` int NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `meeting_id` (`meeting_id`),
  CONSTRAINT `reserve_meeting_external_ibfk_1` FOREIGN KEY (`meeting_id`) REFERENCES `reserve_meeting` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of reserve_meeting_external
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for reserve_meeting_food
-- ----------------------------
DROP TABLE IF EXISTS `reserve_meeting_food`;
CREATE TABLE `reserve_meeting_food` (
  `id` int NOT NULL AUTO_INCREMENT,
  `meeting_id` int NOT NULL,
  `food_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `food_id` (`food_id`),
  KEY `meeting_id` (`meeting_id`),
  CONSTRAINT `reserve_meeting_food_ibfk_1` FOREIGN KEY (`meeting_id`) REFERENCES `reserve_meeting` (`id`),
  CONSTRAINT `reserve_meeting_food_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `food` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- ----------------------------
-- Records of reserve_meeting_food
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for system_users
-- ----------------------------
DROP TABLE IF EXISTS `system_users`;
CREATE TABLE `system_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8_bin NOT NULL,
  `password` varchar(255) COLLATE utf8_bin NOT NULL,
  `employee_code` varchar(30) COLLATE utf8_bin DEFAULT NULL,
  `position` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `department` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `email` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `role` varchar(20) COLLATE utf8_bin DEFAULT NULL,
  `name` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=78 DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin;

-- ----------------------------
-- Records of system_users
-- ----------------------------
BEGIN;
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (3, '5556511', '5556511', '5556511', '10', 'เทคโนโลยีสารสนเทศ', 'pichsinee.c@stin.ac.th', 'ADMIN', 'พิชญ์สินี', 'เซียงเครือ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (8, 'admin', 'admin', 'Admin', '10', 'เทคโนโลยีสารสนเทศ', 'hsrhshs@gmail.com', 'ADMIN', 'afsdgs', 'gshhe');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (9, '5469765', '5469765', '5469765', '1', 'ฝ่ายบริหาร', 'kanogwan.s@stin.ac.th', 'USER', 'ผศ.ดร.กนกวรรณ ', 'สุวรรณปฏิกรณ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (10, '5382521', '5382521', '5382521', '2', 'ฝ่ายบริหาร', 'panchan.t@stin.ac.th', 'USER', 'ผศ.ดร.ปานจันทร์ ', 'ฐาปนกุลศักดิ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (11, '5382491', '5382491', '5382491', '2', 'ฝ่ายบริหาร', 'sarinrat.w@stin.ac.th', 'USER', 'ผศ.ศรินรัตน์  ', 'วัฒนธรนันท์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (12, '5363086', '5363086', '5363086', '2', 'ฝ่ายบริหาร', 'phawida.p@stin.ac.th', 'USER', 'ผศ.ภาวิดา ', 'พุทธิขันธ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (13, '5521790', '5521790', '5521790', '2', 'ฝ่ายบริหาร', 'vilailert.k@stin.ac.th', 'USER', 'ดร.วิไลเลิศ ', 'คำตัน');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (14, '1111111', '1111111', '1111111', '3', 'ฝ่ายบริหาร', 'tasanee.n@stin.ac.th', 'USER', 'ผศ.ดร.ทัศนีย์ ', 'นะแส');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (15, '5371296', '5371296', '5371296', '4', 'ฝ่ายบริหาร', 'kruewan.s@stin.ac.th', 'USER', 'ผศ.เครือวัลย์ ', 'ศรียารัตน์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (16, '1111112', '1111112', '1111112', '6', 'ฝ่ายบริหาร', 'intanon.c@stin.ac.th', 'USER', 'ดร.อินทนนท์ ', 'จั่นนิลลา');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (17, '5430597', '5430597', '5430597', '5', 'ฝ่ายบริหาร', 'Suchanya.l@stin.ac.th', 'USER', 'ผศ.ดร.สุจรรยา ', 'โลหาชีวะ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (18, '1111113', '1111113', '1111113', '5', 'ฝ่ายบริหาร', 'chayabhorn.t@stin.ac.th', 'USER', 'ผศ.ดร.ชญาภรณ์  ', 'ตีวารี');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (19, '5382484', '5382484', '5382484', '5', 'ฝ่ายบริหาร', 'krissana.p@stin.ac.th', 'USER', 'ผศ.กฤษณา  ', 'พูลเพิ่ม');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (20, '5391576', '5391576', '5391576', '5', 'ฝ่ายบริหาร', 'napaporn.p@stin.ac.th', 'USER', 'ผศ.นภาพร ', 'พีรกวี');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (21, '5411893', '5411893', '5411893', '5', 'ฝ่ายบริหาร', 'pornpimol.a@stin.ac.th', 'USER', 'ผศ.ดร.พรพิมล ', 'อาภาสสกุล');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (22, '5472086', '5472086', '5472086', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'jarunee.n@stin.ac.th', 'USER', 'ผศ.จารุณี', 'นุ่มพูล');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (23, '5372178', '5372178', '5372178', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'juthaporn.t@stin.ac.th', 'USER', 'ผศ.ดร.จุฑาภรณ์', 'ทองบุญชู');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (24, '5583891', '5583891', '5583891', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'yanisa.d@stin.ac.th', 'USER', 'นางสาวญานิศา', 'ดวงเดือน');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (25, '5311078', '5311078', '5311078', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'duantip.k@stin.ac.th', 'USER', 'ผศ.เดือนทิพย์', 'เขษมโอภาส');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (26, '5451212', '5451212', '5451212', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'tidarat.v@stin.ac.th', 'USER', 'ดร.ธิดารัตน์', 'วศะรงรอง');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (27, '5400719', '5400719', '5400719', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'panicha.b@stin.ac.th', 'USER', 'ผศ.ดร.ปณิชา', 'บุญสวัสดิ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (28, '5400701', '5400701', '5400701', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'wilaiporn.s@stin.ac.th', 'USER', 'นางวิไลพร', 'สิงหถนัดกิจ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (29, '5520648', '5520648', '5520648', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'sararin.p@stin.ac.th', 'USER', 'ดร.ศรารินทร์', 'พิทธยะพงษ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (33, '5521742', '5521742', '5521742', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'siriphan.p@stin.ac.th', 'USER', 'ผศ.ศิริพรรณ', 'ภมรพล');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (34, '5593153', '5593153', '5593153', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'atchara.t@stin.ac.th', 'USER', 'นางสาวอัจฉรา', 'ธาตุชัย');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (35, '1111114', '1111114', '1111114', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'anchalee@stin.ac.th', 'USER', 'ดร.อัญชลี', 'งามวิทย์โรจน์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (36, '5620878', '5620878', '5620878', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'rungnapa.u@stin.ac.th', 'USER', 'นางสาวรุ่งนภา', 'อุดมลาภ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (37, '5620863', '5620863', '5620863', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'pavitra.t@stin.ac.th', 'USER', 'นางสาวปวิตรา', 'ทองมา');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (38, '1111115', '1111115', '1111115', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'pornkhaun.m@stin.ac.th', 'USER', 'นางสาวพรขวัญ', 'มุ่งกลาง');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (39, '1111116', '1111116', '1111116', '9', 'สาขาวิชาการพยาบาลพื้นฐานและบริหารการพยาบาล', 'rattanaphon.s@stin.ac.th', 'USER', 'นางสาวรัตนาภรณ์', 'สินจีน');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (40, '5601778', '5601778', '5601778', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'netsumol.j@stin.ac.th', 'USER', 'นางสาวเนตรสุมล', 'จตุรจรรยาเลิศ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (41, '5490537', '5490537', '5490537', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'bowchompoo.b@stin.ac.th', 'USER', 'ผศ.โบว์ชมพู', 'บุตรแสงดี');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (42, '5291154', '5291154', '5291154', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'porntip.c@stin.ac.th', 'USER', 'ผศ.พรทิพย์', 'ชีวะพัฒน์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (43, '5410613', '5410613', '5410613', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'rattiya.c@stin.ac.th', 'USER', 'นางรัตติยา', 'ชูโชติ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (44, '5500650', '5500650', '5500650', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'suchada.t@stin.ac.th', 'USER', 'นางสาวสุชาดา', 'เตชวาทกุล');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (45, '5583875', '5583875', '5583875', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'sunee.k@stin.ac.th', 'USER', 'นางสาวสุนีย์', 'กลีบปาน');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (46, '5521783', '5521783', '5521783', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'uas.w@stin.ac.th', 'USER', 'ผศ.อุษา', 'วงศ์พินิจ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (47, '5623413', '5623413', '5623413', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'ratchakan.p@stin.ac.th', 'USER', 'นางสาวรัชกานต์', 'พุ่มมณี');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (48, '5624368', '5624368', '5624368', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'phatsachon.s@stin.ac.th', 'USER', 'นางสาวพรรษชล', 'สุปาลกร');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (49, '5630507', '5630507', '5630507', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'nattawan.p@stin.ac.th', 'USER', 'นางสาวณัฐวรรณ', 'ประทุมวี');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (50, '5630587', '5630587', '5630587', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'minticha.k@stin.ac.th', 'USER', 'นางสาวมินธิฌา', 'ไกรสิทธิ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (51, '5640569', '5640569', '5640569', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'nareerat.b@stin.ac.th', 'USER', 'ผศ.ดร.นารีรัตน์', 'บุญเนตร');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (52, '5650333', '5650333', '5650333', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'nadsuda.c@stin.ac.th', 'USER', 'นางสาวนาถสุดา', 'โชติวัฒนากุลชัย');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (53, '1111117', '1111117', '1111117', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'pankamol.g@stin.ac.th', 'USER', 'นางสาวปานกมล', 'กลีบเมฆ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (54, '1111118', '1111118', '1111118', '9', 'สาขาวิชาการพยาบาลมารดา ทารกและการผดุงครรภ์', 'kritsana.t@stin.ac.th', 'USER', 'นางสาวกฤษณา', 'ทไนสวรรค์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (55, '5500642', '5500642', '5500642', '9', 'สาขาวิชาการพยาบาลเด็ก', 'Kulthida.k@stin.ac.th', 'USER', '5500642', 'เกตุแก้ว');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (56, '5591937', '5591937', '5591937', '9', 'สาขาวิชาการพยาบาลเด็ก', 'jaruwan.t@stin.ac.th', 'USER', 'นางสาวจารุวรรณ', 'ไทยบัณฑิต');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (57, '5442050', '5442050', '5442050', '9', 'สาขาวิชาการพยาบาลเด็ก', 'chayanuj.c@stin.ac.th', 'USER', 'ผศ.ดร.ชยนุช', 'ไชยรัตนะ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (58, '5400680', '5400680', '5400680', '9', 'สาขาวิชาการพยาบาลเด็ก', 'temduang.c@stin.ac.th', 'USER', 'ผศ.ดร.เต็มดวง', 'บุญเปี่ยมศักดิ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (59, '5430601', '5430601', '5430601', '9', 'สาขาวิชาการพยาบาลเด็ก', 'nantaga@stin.ac.th', 'USER', 'ผศ.ดร.นันทกา', 'สวัสดิพานิช');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (60, '5411096', '5411096', '5411096', '9', 'สาขาวิชาการพยาบาลเด็ก', 'bussara.c@stin.ac.th', 'USER', 'ผศ.บุศรา', 'ชัยทัศน์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (61, '5491357', '5491357', '5491357', '9', 'สาขาวิชาการพยาบาลเด็ก', 'panjapa.s@stin.ac.th', 'USER', 'ผศ.ปัญจพาณ์', 'สุขโข');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (62, '5583867', '5583867', '5583867', '9', 'สาขาวิชาการพยาบาลเด็ก', 'porntiwa.s@stin.ac.th', 'USER', 'นางสาวพรทิวา', 'สรรพาวุฒิ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (63, '5363123', '5363123', '5363123', '9', 'สาขาวิชาการพยาบาลเด็ก', 'rose.p@stin.ac.th', 'USER', 'ผศ.โรส', 'ภักดีโต');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (64, '5572948', '5572948', '5572948', '9', 'สาขาวิชาการพยาบาลเด็ก', 'arthittaya.k@stin.ac.th', 'USER', 'นางสาวอาทิตยา', 'แก่นไกร');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (65, '5605371', '5605371', '5605371', '9', 'สาขาวิชาการพยาบาลเด็ก', 'tawanrat.s@stin.ac.th', 'USER', 'นางสาวตะวันรัตน์', 'สกุลรุ่งจรัส');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (66, '5382127', '5382127', '5382127', '9', 'สาขาวิชาการพยาบาลเด็ก', 'waraphan.w@stin.ac.th', 'USER', 'ดร.วราพรรณ', 'วงษ์จันทร์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (67, '5623408', '5623408', '5623408', '9', 'สาขาวิชาการพยาบาลเด็ก', 'supachai.k@stin.ac.th', 'USER', 'นายศุภชัย', 'ขจรวิบูลย์ผล');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (68, '1111119', '1111119', '1111119', '9', 'สาขาวิชาการพยาบาลเด็ก', 'sasithon.p@stin.ac.th', 'USER', 'นางสาวศศิธร', 'ภักตรนรา');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (69, '1111120', '1111120', '1111120', '9', 'สาขาวิชาการพยาบาลเด็ก', 'sirada.t@stin.ac.th', 'USER', 'นางสาวศิรฎา', 'ถาวรวีรสกุล');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (71, '5352140', '5352140', '5352140', '9', 'สาขาวิชาการพยาบาลผู้ใหญ่และผู้สูงอายุ', 'kanokporn.j@stin.ac.th', 'USER', 'นางสาวกนกพร', 'จิวประสาท');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (72, '5280992', '5280992', '5280992', '9', 'สาขาวิชาการพยาบาลผู้ใหญ่และผู้สูงอายุ', 'jpj@stin.ac.th', 'USER', 'รศ.ดร.จอนผะจง', 'เพ็งจาด');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (73, '5583859', '5583859', '5583859', '9', 'สาขาวิชาการพยาบาลผู้ใหญ่และผู้สูงอายุ', 'chulaluk.j@stin.ac.th', 'USER', 'นางสาวจุฬาลักษณ์', 'ใจแปง');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (74, '5511144', '5511144', '5511144', '9', 'สาขาวิชาการพยาบาลผู้ใหญ่และผู้สูงอายุ', 'chatkamon.p@stin.ac.th', 'USER', 'ผศ.ฉัตรกมล', 'ประจวบลาภ');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (75, '5501628', '5501628', '5501628', '9', 'สาขาวิชาการพยาบาลผู้ใหญ่และผู้สูงอายุ', 'natthaya.v@stin.ac.th', 'USER', 'นางสาวณัฐธยาน์', 'วีระพงษ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (76, '5570046', '5570046', '5570046', '9', 'สาขาวิชาการพยาบาลผู้ใหญ่และผู้สูงอายุ', 'nantiya.s@stin.ac.th', 'USER', 'ผศ.นันทิยา', 'แสงทรงฤทธิ์');
INSERT INTO `system_users` (`id`, `username`, `password`, `employee_code`, `position`, `department`, `email`, `role`, `name`, `last_name`) VALUES (77, '5490467', '5490467', '5490467', '9', 'สาขาวิชาการพยาบาลผู้ใหญ่และผู้สูงอายุ', 'bualun.h@stin.ac.th', 'USER', 'ดร.บัวหลัน', 'หินแก้ว');
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
