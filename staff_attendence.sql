-- Setup Database for Staff Attendance System
-- Run this script to create all tables and views

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `staff_attendence`;
USE `staff_attendence`;

-- ----------------------------
-- Table structure for attendances
-- ----------------------------
DROP TABLE IF EXISTS `attendances`;
CREATE TABLE `attendances`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `device_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `date_clock_in` datetime NULL DEFAULT NULL,
  `date_clock_out` datetime NULL DEFAULT NULL,
  `work_time` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `date` datetime NULL DEFAULT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 24 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for departments
-- ----------------------------
DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `code_name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `status` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `id` int NOT NULL AUTO_INCREMENT,
  `password` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `depart_id` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 22 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of departments
-- ----------------------------
INSERT INTO `departments` VALUES (2, 'Software Development', 'Hi Software Development', 'SD');
INSERT INTO `departments` VALUES (3, 'Accountant ', 'Hi account ', 'AC');
INSERT INTO `departments` VALUES (4, 'Digital Designer', '', 'DD');
INSERT INTO `departments` VALUES (7, 'Sales', 'for sales', 'S');

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES ('Vanthorng', 'Staff', 'Vanthorng@gmail.com', '0908734734', '1', 10, '123', '002', 4);
INSERT INTO `users` VALUES ('Makara OP', 'Admin', 'Makara@gmail.com', '0908734734', '1', 11, '123', '001', 3);
INSERT INTO `users` VALUES ('Vanak', 'Staff', 'Vanak@gmail.com', '0908734734', '1', 12, '123', '003', 4);
INSERT INTO `users` VALUES ('Sinthon', 'Staff', 'sinthon@gmail.com', '0987654323', '1', 13, '123', '004', 4);
INSERT INTO `users` VALUES ('Sus Si', 'Staff', 's.si@gamail.com', '09876543', '1', 14, '123', '005', 2);
INSERT INTO `users` VALUES ('Pheara', 'Staff', 'pheara@gmail.com', '0908734734', '1', 15, '123', '006', 3);
INSERT INTO `users` VALUES ('GI GA', 'Staff', 'giga@gmail.com', '0908734734', '1', 16, '123', '007', 3);
INSERT INTO `users` VALUES ('Titan', 'Staff', 'titan@gmail.com', '0987654', '1', 17, '123', '008', 4);
INSERT INTO `users` VALUES ('YImom', 'Staff', 'yinom@gmail.com', '0908734734', '1', 18, '123', '009', 4);
INSERT INTO `users` VALUES ('JiTa', 'Staff', 'jita@gmail.com', '0908734734', '1', 19, '123', '010', 2);
INSERT INTO `users` VALUES ('Gytaa', 'Staff', 'gytaa@gmail.com', '0908734734', '1', 20, '123', '011', 2);
INSERT INTO `users` VALUES ('Heng', 'Staff', 'heng@gamail.com', '098765', '1', 21, '123', '012', 2);

-- ----------------------------
-- Records of attendances (Sample data)
-- ----------------------------
INSERT INTO `attendances` VALUES (1, 10, 'Siem reap,Cambodia', 'PC', '2023-01-24 08:20:07', '2023-01-24 20:44:44', NULL, '2023-01-24 13:33:37', NULL);
INSERT INTO `attendances` VALUES (2, 11, 'Siem reap,Cambodia', 'Iphone', '2023-01-24 08:20:47', '2023-01-24 21:01:23', NULL, '2023-01-24 13:33:41', NULL);
INSERT INTO `attendances` VALUES (3, 11, 'Siem reap,Cambodia', 'iphone', '2023-01-25 08:21:33', '2023-01-26 07:16:05', NULL, '2023-01-25 08:21:39', NULL);
INSERT INTO `attendances` VALUES (4, 10, 'Siem reap,Cambodia', 'PC', '2023-01-25 08:25:45', '2023-01-26 07:16:08', NULL, '2023-01-25 08:25:49', NULL);
INSERT INTO `attendances` VALUES (5, 13, 'Siem reap,Cambodia', 'PC', '2023-01-25 11:18:27', '2023-01-26 07:16:11', NULL, '2023-01-25 11:18:32', NULL);
INSERT INTO `attendances` VALUES (6, 14, 'Phnom Penh,Cambodia', 'phone', '2023-01-25 12:46:26', '2023-01-26 07:16:13', NULL, '2023-01-25 12:46:32', NULL);

-- ----------------------------
-- View structure for view_staff_list
-- ----------------------------
DROP VIEW IF EXISTS `view_staff_list`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `view_staff_list` AS SELECT 
users.id,
users.`code`,
users.`name`,
users.phone,
users.email,
users.role,
users.`password`,
users.`status`,
departments.id as `depart_id`,
departments.code_name,
departments.`name` as `depart_name`
FROM users 
LEFT JOIN departments on users.depart_id = departments.id ;

-- ----------------------------
-- View structure for view_attendances_list
-- ----------------------------
DROP VIEW IF EXISTS `view_attendances_list`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `view_attendances_list` AS SELECT 
attendances.id,
attendances.date,
attendances.note,
attendances.location,
attendances.device_name,
attendances.date_clock_in,
attendances.date_clock_out,
users.id as 'user_id',
(CASE
    WHEN attendances.date_clock_out IS NOT NULL THEN SEC_TO_TIME(GREATEST(0,  ROUND((UNIX_TIMESTAMP(attendances.date_clock_out) - UNIX_TIMESTAMP(attendances.date_clock_in))))) 
    ELSE SEC_TO_TIME(GREATEST(0,  ROUND((UNIX_TIMESTAMP() - UNIX_TIMESTAMP(attendances.date_clock_in))))) 
END) as 'work_time',
users.`name`,
departments.`name` as 'depart_name',
departments.code_name as 'depart_code',
departments.id as 'depart_id'
FROM  attendances
LEFT JOIN users on users.id = attendances.user_id
LEFT JOIN departments ON users.depart_id = departments.id 
ORDER BY attendances.date DESC ;

SET FOREIGN_KEY_CHECKS = 1;
