-- ลบฐานข้อมูลเก่าออกเพื่อเริ่มใหม่ (ป้องกันข้อมูลค้าง)
DROP DATABASE IF EXISTS `final_db_67700975`;
CREATE DATABASE `final_db_67700975` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `final_db_67700975`;

-- สร้างตาราง members
CREATE TABLE `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` varchar(20) NOT NULL COMMENT 'รหัสนักศึกษา/บุคลากร',
  `fullname` varchar(150) NOT NULL COMMENT 'ชื่อ-นามสกุล',
  `faculty` varchar(100) NOT NULL COMMENT 'คณะต้นสังกัด',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP COMMENT 'วันที่เพิ่มข้อมูล',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- เพิ่มข้อมูลตัวอย่างตามโจทย์ (บังคับข้อมูล)
INSERT INTO `members` (`member_id`, `fullname`, `faculty`) VALUES
('41970334', 'อ.ศรทัศน์ อินทรบุตร', 'คณะเทคโนโลยีสารสนเทศ'),
('41970389', 'อ.สิทธิพงษ์ พุทธวงษ์', 'คณะเทคโนโลยีสารสนเทศ');