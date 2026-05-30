-- UniEquip Database Schema
-- Database: if0_39265998_system (converted to local: UniEquip)

SET FOREIGN_KEY_CHECKS = 0;

-- =============================================
-- TABLE: user (Student Accounts)
-- =============================================
CREATE TABLE IF NOT EXISTS `user` (
  `stud_num` varchar(50) PRIMARY KEY NOT NULL,
  `stud_name` varchar(255) NOT NULL,
  `stud_pass` varchar(255) NOT NULL,
  `stud_tel` varchar(20) NOT NULL,
  `stud_email` varchar(255) UNIQUE NOT NULL,
  `course_code` varchar(100),
  `faculty` varchar(255),
  `date_created` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- TABLE: admin (Staff/Admin Accounts)
-- =============================================
CREATE TABLE IF NOT EXISTS `admin` (
  `staff_num` varchar(50) PRIMARY KEY NOT NULL,
  `staff_name` varchar(255) NOT NULL,
  `staff_password` varchar(255) NOT NULL,
  `staff_tel` varchar(20) NOT NULL,
  `staff_email` varchar(255) UNIQUE NOT NULL,
  `date_created` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- TABLE: equipment
-- =============================================
CREATE TABLE IF NOT EXISTS `equipment` (
  `id_equipment` int AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) UNIQUE NOT NULL,
  `category` varchar(100) NOT NULL,
  `status` varchar(50) DEFAULT 'Available' COMMENT 'Available or Unavailable',
  `qty` int NOT NULL DEFAULT 0,
  `model` varchar(255),
  `picture` varchar(500),
  `date_created` timestamp DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_category` (`category`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- TABLE: club
-- =============================================
CREATE TABLE IF NOT EXISTS `club` (
  `id_club` int AUTO_INCREMENT PRIMARY KEY,
  `club_name` varchar(255) UNIQUE NOT NULL,
  `type` varchar(100) NOT NULL,
  `adv_name` varchar(255) NOT NULL,
  `adv_tel` varchar(20) NOT NULL,
  `adv_email` varchar(255) NOT NULL,
  `adv_num` varchar(50) NOT NULL,
  `status` varchar(50) DEFAULT 'active' COMMENT 'active or inactive',
  `date_created` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- TABLE: booking
-- =============================================
CREATE TABLE IF NOT EXISTS `booking` (
  `id_booking` int AUTO_INCREMENT PRIMARY KEY,
  `stud_num` varchar(50) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `status` varchar(50) DEFAULT 'pending' COMMENT 'pending, approved, rejected, borrowed, returned',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `club_name` varchar(255) NOT NULL,
  `return_date` date,
  `date_created` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`stud_num`) REFERENCES `user` (`stud_num`) ON DELETE CASCADE,
  INDEX `idx_status` (`status`),
  INDEX `idx_start_date` (`start_date`),
  INDEX `idx_end_date` (`end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- TABLE: booking_equipment (Many-to-Many: Booking & Equipment)
-- =============================================
CREATE TABLE IF NOT EXISTS `booking_equipment` (
  `id_booking_equipment` int AUTO_INCREMENT PRIMARY KEY,
  `id_equipment` int NOT NULL,
  `id_booking` int NOT NULL,
  `qty` int NOT NULL DEFAULT 1,
  `date_added` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`id_equipment`) REFERENCES `equipment` (`id_equipment`) ON DELETE CASCADE,
  FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE,
  UNIQUE KEY `unique_booking_equipment` (`id_equipment`, `id_booking`),
  INDEX `idx_id_booking` (`id_booking`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================
-- SAMPLE DATA (Optional - for testing)
-- =============================================

-- Sample Students
INSERT INTO `user` (`stud_num`, `stud_name`, `stud_pass`, `stud_tel`, `stud_email`, `course_code`, `faculty`) VALUES
('S001', 'John Smith', 'password123', '0123456789', 'john.smith@student.edu', 'CS101', 'Engineering'),
('S002', 'Jane Doe', 'password456', '0198765432', 'jane.doe@student.edu', 'CS102', 'Engineering'),
('S003', 'Ahmed Hassan', 'password789', '0111234567', 'ahmed.hassan@student.edu', 'BUS201', 'Business');

-- Sample Admin/Staff
INSERT INTO `admin` (`staff_num`, `staff_name`, `staff_password`, `staff_tel`, `staff_email`) VALUES
('A001', 'Mr. Ahmad Rahman', 'admin123', '0123456789', 'ahmad@university.edu'),
('A002', 'Mrs. Siti Aminah', 'admin456', '0198765432', 'siti@university.edu');

-- Sample Equipment
INSERT INTO `equipment` (`name`, `category`, `status`, `qty`, `model`) VALUES
('Projector 1', 'Projector', 'Available', 5, 'Sony VPL-PHZ10'),
('Projector 2', 'Projector', 'Available', 3, 'Epson EB-2250U'),
('Microphone Set', 'Audio', 'Available', 8, 'Shure SM58'),
('Sound System', 'Audio', 'Available', 4, 'JBL LSR308'),
('Speaker Pods', 'Furniture', 'Available', 10, 'Generic Podium'),
('Camera Kit', 'Video', 'Available', 2, 'Canon EOS R5'),
('Laptop', 'IT', 'Available', 6, 'Dell XPS 15'),
('Whiteboard', 'Furniture', 'Available', 15, 'Generic 2x3m');

-- Sample Clubs
INSERT INTO `club` (`club_name`, `type`, `adv_name`, `adv_tel`, `adv_email`, `adv_num`, `status`) VALUES
('Robotics Club', 'Technical', 'Dr. Mohamed Ali', '0123456789', 'm.ali@university.edu', 'S001', 'active'),
('Drama Society', 'Cultural', 'Mrs. Fatimah Zain', '0198765432', 'f.zain@university.edu', 'S002', 'active'),
('Sports Club', 'Sports', 'Mr. Karim Zainal', '0111234567', 'k.zainal@university.edu', 'S003', 'active');
