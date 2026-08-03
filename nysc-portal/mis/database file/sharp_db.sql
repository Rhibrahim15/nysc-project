-- ============================================================================
-- NYSC CAMP MANAGEMENT INFORMATION SYSTEM (MIS) - UNIFIED DATABASE SCHEMA
-- Yakubu Gowon NYSC Camp, Dutse / Federal Capital Territory Camp
-- Upgraded for Final Year Project Submission (B.Sc. / HND Computer Science)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table structure for table `users` (Admin & Camp Officers)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `accounttype` varchar(30) NOT NULL DEFAULT 'Admin',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping sample data for table `users`
-- Default Login: username = admin | password = admin123
-- Also supports username = admins | password = admin123
--
INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `username`, `password`, `accounttype`) VALUES
(1, 'Camp', 'Director', 'admin', '02adcdf2171dc7e5757cdd7c0b91fa03', 'Admin'),
(2, 'Maxwell', 'Morrison', 'admins', '02adcdf2171dc7e5757cdd7c0b91fa03', 'Admin'),
(3, 'Ibrahim', 'Sani', 'platoon_officer1', '02adcdf2171dc7e5757cdd7c0b91fa03', 'Officer');

-- --------------------------------------------------------
-- Table structure for table `platoons` (Camp Platoons 1 - 10)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `platoons`;
CREATE TABLE `platoons` (
  `platoon_id` int(11) NOT NULL AUTO_INCREMENT,
  `platoon_number` int(11) NOT NULL,
  `platoon_name` varchar(100) NOT NULL,
  `platoon_officer` varchar(100) NOT NULL,
  `cda_group` varchar(100) NOT NULL,
  `meeting_location` varchar(100) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 150,
  PRIMARY KEY (`platoon_id`),
  UNIQUE KEY `platoon_number` (`platoon_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping sample data for table `platoons`
--
INSERT INTO `platoons` (`platoon_id`, `platoon_number`, `platoon_name`, `platoon_officer`, `cda_group`, `meeting_location`, `capacity`) VALUES
(1, 1, 'Platoon 1 (Vanguard)', 'Capt. Ibrahim Sani', 'Agro-Allied CDA', 'Parade Ground East - Block A', 150),
(2, 2, 'Platoon 2 (Strikers)', 'Lt. Col. Musa Bello', 'Medical & Health Service CDA', 'Parade Ground East - Block B', 150),
(3, 3, 'Platoon 3 (Defenders)', 'Major Abubakar Garba', 'Education & ICT CDA', 'Parade Ground West - Block C', 150),
(4, 4, 'Platoon 4 (Warriors)', 'Capt. Chinedu Okafor', 'Environmental Protection CDA', 'Pavilion North - Stand 1', 150),
(5, 5, 'Platoon 5 (Eagles)', 'Lt. Fatima Yusuf', 'Road Safety & Traffic CDA', 'Pavilion North - Stand 2', 150),
(6, 6, 'Platoon 6 (Lions)', 'Capt. David Balogun', 'Charity & Social Welfare CDA', 'Main Hall Lawn - South', 150),
(7, 7, 'Platoon 7 (Titans)', 'Major Tunde Adeleke', 'Culture & Tourism CDA', 'Main Hall Lawn - North', 150),
(8, 8, 'Platoon 8 (Panthers)', 'Lt. Col. Amina Danjuma', 'Sports & Recreation CDA', 'Camp Stadium - Section A', 150),
(9, 9, 'Platoon 9 (Stallions)', 'Capt. Emmanuel Onuoha', 'NDLEA & Drug Free CDA', 'Camp Stadium - Section B', 150),
(10, 10, 'Platoon 10 (Royals)', 'Major Haruna Idris', 'Editorial & Publicity CDA', 'Camp Headquarters Lawn', 150);

-- --------------------------------------------------------
-- Table structure for table `saed_skills` (SAED Vocations)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `saed_skills`;
CREATE TABLE `saed_skills` (
  `skill_id` int(11) NOT NULL AUTO_INCREMENT,
  `skill_name` varchar(100) NOT NULL,
  `instructor_name` varchar(100) NOT NULL,
  `training_venue` varchar(100) NOT NULL,
  `duration_hours` int(11) NOT NULL DEFAULT 40,
  `description` text NOT NULL,
  PRIMARY KEY (`skill_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping sample data for table `saed_skills`
--
INSERT INTO `saed_skills` (`skill_id`, `skill_name`, `instructor_name`, `training_venue`, `duration_hours`, `description`) VALUES
(1, 'ICT & Software Development', 'Engr. Ridwan Aliyu', 'ICT Center Block A', 45, 'Web design, Python programming, graphics design and database administration for digital entrepreneurship.'),
(2, 'Agro-Allied & Modern Farming', 'Dr. Sulieman Kumo', 'Camp Agricultural Demonstration Farm', 40, 'Poultry farming, aquaculture, snail farming and crop processing techniques.'),
(3, 'Food Processing & Catering', 'Mrs. Halima Zubairu', 'Multi-Purpose Kitchen Hall', 35, 'Confectionery, baking, dietary planning and commercial food packaging.'),
(4, 'Fashion Designing & Tailoring', 'Mrs. Funke Adeyemi', 'Vocational Skill Center 2', 50, 'Pattern cutting, modern garment making, embroidery and fashion marketing.'),
(5, 'Renewable Energy & Solar Installation', 'Engr. Chijioke Nwosu', 'Technical Workshop Hall', 45, 'Solar inverter installation, panel maintenance and renewable energy entrepreneurship.'),
(6, 'Photography & Media Production', 'Mr. Kabiru Sani', 'Media Auditorium', 30, 'Digital photography, video editing, drone operation and social media brand management.');

-- --------------------------------------------------------
-- Table structure for table `corps_members` (Prospective Corps Members - PCMs)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `corps_members`;
CREATE TABLE `corps_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `state_code` varchar(50) NOT NULL,
  `call_up_number` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT '',
  `last_name` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL DEFAULT 'Male',
  `phone` varchar(25) NOT NULL,
  `state_of_origin` varchar(50) NOT NULL,
  `institution_attended` varchar(150) NOT NULL,
  `course_of_study` varchar(150) NOT NULL,
  `platoon_number` int(11) NOT NULL DEFAULT 1,
  `saed_skill_id` int(11) NOT NULL DEFAULT 1,
  `clearance_status` varchar(30) NOT NULL DEFAULT 'Pending',
  `callup_verified` tinyint(1) NOT NULL DEFAULT 0,
  `medicals_verified` tinyint(1) NOT NULL DEFAULT 0,
  `biometrics_verified` tinyint(1) NOT NULL DEFAULT 0,
  `ppa_posted` varchar(150) NOT NULL DEFAULT 'Camp Secretariat',
  `passport_image` varchar(255) NOT NULL DEFAULT 'default_avatar.png',
  `medical_cert_image` varchar(255) NOT NULL DEFAULT 'default_med.png',
  `residence_address` text NOT NULL,
  `next_of_kin` varchar(100) NOT NULL,
  `relationship` varchar(50) NOT NULL,
  `phone_of_kin` varchar(25) NOT NULL,
  `date_arrived` date NOT NULL,
  `service_status` varchar(30) NOT NULL DEFAULT 'Active PCM',
  PRIMARY KEY (`id`),
  UNIQUE KEY `state_code` (`state_code`),
  UNIQUE KEY `call_up_number` (`call_up_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping sample data for table `corps_members`
--
INSERT INTO `corps_members` (`id`, `state_code`, `call_up_number`, `first_name`, `middle_name`, `last_name`, `gender`, `phone`, `state_of_origin`, `institution_attended`, `course_of_study`, `platoon_number`, `saed_skill_id`, `clearance_status`, `callup_verified`, `medicals_verified`, `biometrics_verified`, `ppa_posted`, `passport_image`, `medical_cert_image`, `residence_address`, `next_of_kin`, `relationship`, `phone_of_kin`, `date_arrived`, `service_status`) VALUES
(1, 'NYSC/FC/2026/00101', 'NYSC/2026/894101', 'Abubakar', 'Sadiq', 'Ibrahim', 'Male', '08031122334', 'Kano State', 'Ahmadu Bello University, Zaria', 'Computer Science', 1, 1, 'Cleared', 1, 1, 1, 'Federal Ministry of Communications, Abuja', 'default_avatar.png', 'default_med.png', '12 Gana Street, Maitama, Abuja', 'Alhaji Ibrahim Sani', 'Father', '08021112233', '2026-07-20', 'Active PCM'),
(2, 'NYSC/FC/2026/00102', 'NYSC/2026/894102', 'Chidinma', 'Grace', 'Okafor', 'Female', '08123456789', 'Enugu State', 'University of Nigeria, Nsukka', 'Accountancy', 2, 3, 'Cleared', 1, 1, 1, 'Central Bank of Nigeria, FCT', 'default_avatar.png', 'default_med.png', '45 Nnamdi Azikiwe Express, Wuse 2, Abuja', 'Mrs. Ngozi Okafor', 'Mother', '08034567890', '2026-07-20', 'Active PCM'),
(3, 'NYSC/FC/2026/00103', 'NYSC/2026/894103', 'Tunde', 'Ezekiel', 'Adeleke', 'Male', '07065432109', 'Oyo State', 'University of Ibadan', 'Mechanical Engineering', 3, 5, 'Pending', 1, 1, 0, 'Nigerian National Petroleum Corporation (NNPC)', 'default_avatar.png', 'default_med.png', '18 Awolowo Road, Garki, Abuja', 'Chief David Adeleke', 'Father', '08098765432', '2026-07-21', 'Active PCM'),
(4, 'NYSC/FC/2026/00104', 'NYSC/2026/894104', 'Zainab', 'Amina', 'Suleiman', 'Female', '08055554444', 'Kaduna State', 'Bayero University, Kano', 'Mass Communication', 4, 6, 'Cleared', 1, 1, 1, 'Nigerian Television Authority (NTA HQ)', 'default_avatar.png', 'default_med.png', '5 Constitution Avenue, Central Business District, Abuja', 'Alhaji Suleiman Usman', 'Father', '08033332222', '2026-07-20', 'Active PCM'),
(5, 'NYSC/FC/2026/00105', 'NYSC/2026/894105', 'Emmanuel', 'Chuka', 'Eze', 'Male', '09088887777', 'Anambra State', 'Federal University of Technology, Owerri', 'Electrical Engineering', 5, 1, 'Cleared', 1, 1, 1, 'Abuja Electricity Distribution Company (AEDC)', 'default_avatar.png', 'default_med.png', '22 Herbert Macaulay Way, Wuse Zone 5', 'Mr. Chuka Eze Snr', 'Father', '07011110000', '2026-07-20', 'Active PCM'),
(6, 'NYSC/FC/2025/00892', 'NYSC/2025/712345', 'Halima', 'Bello', 'Usman', 'Female', '08077776666', 'Jigawa State', 'Federal University Dutse', 'Biochemistry', 1, 2, 'Cleared', 1, 1, 1, 'Federal Medical Centre, Dutse', 'default_avatar.png', 'default_med.png', '14 Takur Site, Dutse', 'Alhaji Bello Usman', 'Father', '08044445555', '2025-06-10', 'Ex-Corper');

-- --------------------------------------------------------
-- Table structure for table `relocation_requests` (Redeployment)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `relocation_requests`;
CREATE TABLE `relocation_requests` (
  `request_id` int(11) NOT NULL AUTO_INCREMENT,
  `corps_member_id` int(11) NOT NULL,
  `state_code` varchar(50) NOT NULL,
  `current_state` varchar(50) NOT NULL DEFAULT 'FCT Abuja',
  `target_state` varchar(50) NOT NULL,
  `reason_category` varchar(50) NOT NULL,
  `details` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `request_date` date NOT NULL,
  `admin_remarks` text NOT NULL,
  PRIMARY KEY (`request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping sample data for table `relocation_requests`
--
INSERT INTO `relocation_requests` (`request_id`, `corps_member_id`, `state_code`, `current_state`, `target_state`, `reason_category`, `details`, `status`, `request_date`, `admin_remarks`) VALUES
(1, 3, 'NYSC/FC/2026/00103', 'FCT Abuja', 'Lagos State', 'Medical Grounds', 'Chronic respiratory condition requiring specialist medical attention at LUTH Lagos.', 'Pending', '2026-07-22', 'Awaiting Verification of Medical Documents by Camp Doctor.'),
(2, 2, 'NYSC/FC/2026/00102', 'FCT Abuja', 'Enugu State', 'Marital Grounds', 'Recently married to a spouse domiciled and working in Enugu State.', 'Approved', '2026-07-21', 'Marriage certificate and employer verification letter confirmed.');

-- --------------------------------------------------------
-- Table structure for table `camp_notices` (Announcements)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `camp_notices`;
CREATE TABLE `camp_notices` (
  `notice_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `date_posted` date NOT NULL,
  `posted_by` varchar(50) NOT NULL DEFAULT 'Camp Secretariat',
  PRIMARY KEY (`notice_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping sample data for table `camp_notices`
--
INSERT INTO `camp_notices` (`notice_id`, `title`, `content`, `date_posted`, `posted_by`) VALUES
(1, '2026 Batch B Orientation Camp Registration Guidelines', 'All Prospective Corps Members (PCMs) are advised to complete their digital clearance at the Multipurpose Hall. Ensure your Call-up letter, Statement of Result, and Medical Fitness Certificate are presented.', '2026-07-19', 'Camp Director'),
(2, 'SAED Skill Acquisition Registration is Now OPEN', 'All PCMs must register for one mandatory SAED skill module on the portal before Platoon drills commence. Attendance will be monitored by Platoon Officers.', '2026-07-20', 'SAED Coordinator'),
(3, 'Inter-Platoon Sports & Cultural Competition Schedule', 'The Inter-Platoon football, volleyball, and cultural dance competitions will commence on Friday at the Camp Parade Ground. All platoon leaders should submit team lists.', '2026-07-21', 'Camp Socials Officer');

-- --------------------------------------------------------
-- Backward Compatibility VIEW for legacy scripts (`sharp_emp`)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sharp_emp`;
DROP VIEW IF EXISTS `sharp_emp`;
CREATE VIEW `sharp_emp` AS
SELECT
  `id` AS `id`,
  `state_code` AS `employee_id`,
  `first_name` AS `first_name`,
  `middle_name` AS `middle_name`,
  `last_name` AS `last_name`,
  `phone` AS `phone`,
  `passport_image` AS `employee_image`,
  'NYSC ID' AS `id_type`,
  `call_up_number` AS `id_number`,
  `medical_cert_image` AS `id_card_image`,
  `residence_address` AS `residence_address`,
  `institution_attended` AS `residence_location`,
  `course_of_study` AS `residence_direction`,
  CAST(`platoon_number` AS CHAR) AS `residence_gps`,
  `next_of_kin` AS `next_of_kin`,
  `relationship` AS `relationship`,
  `phone_of_kin` AS `phone_of_kin`,
  `state_of_origin` AS `kin_residence`,
  `clearance_status` AS `kin_residence_direction`,
  `date_arrived` AS `date_employed`,
  `ppa_posted` AS `job_type`,
  CASE WHEN `service_status` = 'Active PCM' THEN 'employee' ELSE 'Ex-Corper' END AS `status`
FROM `corps_members`;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
