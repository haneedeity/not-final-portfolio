-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2025 at 09:06 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dentalclinic`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `dentist_id` int(11) DEFAULT NULL,
  `service` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_archived` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `dentist_id`, `service`, `appointment_date`, `appointment_time`, `status`, `notes`, `created_at`, `updated_at`, `is_archived`) VALUES
(11, 14, 2, 'Root Canal', '2025-05-17', '10:00:00', 'confirmed', 'Your appointment has been confirmed. Please arrive 15 minutes before your scheduled time. If you need to reschedule, kindly give us at least 24 hours notice. Payment is due after your session (cash only).\r\n\r\nThank you for choosing our clinic!', '2025-05-11 13:50:39', '2025-05-11 15:46:30', 0),
(13, 11, 3, 'Dental Cleaning', '2025-05-14', '10:00:00', 'completed', 'Your appointment has been confirmed. Please arrive 15 minutes before your scheduled time. If you need to reschedule, kindly give us at least 24 hours notice. Payment is due after your session (cash only).\r\n\r\nThank you for choosing our clinic!', '2025-05-11 17:36:07', '2025-05-11 18:10:45', 0),
(14, 11, 3, 'Orthodontic Braces', '2025-05-15', '10:00:00', 'completed', 'Your appointment has been confirmed. Please arrive 15 minutes before your scheduled time. If you need to reschedule, kindly give us at least 24 hours notice. Payment is due after your session (cash only).\r\n\r\nThank you for choosing our clinic!', '2025-05-11 18:30:52', '2025-05-11 18:48:33', 0);

-- --------------------------------------------------------

--
-- Table structure for table `appointment_history`
--

CREATE TABLE `appointment_history` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `performed_by` int(11) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_history`
--

INSERT INTO `appointment_history` (`id`, `appointment_id`, `action`, `performed_by`, `details`, `created_at`) VALUES
(1, 9, 'approved', 13, 'Appointment approved and assigned to Dr. Dr. Carlos G. Policarpio', '2025-05-11 21:00:06'),
(2, 9, 'message_sent', 13, 'Message sent to patient: Required Documents', '2025-05-11 21:26:27'),
(3, 10, 'approved', 13, 'Appointment approved and assigned to Dr. Dr. Redentor Policarpio', '2025-05-11 21:47:00'),
(4, 1, 'message_sent', 13, 'Message sent to patient: Required Documents', '2025-05-11 21:47:12'),
(5, 11, 'approved', 13, 'Appointment approved and assigned to Dr. Dr. Carlos G. Policarpio', '2025-05-11 21:52:18'),
(6, 2, 'declined', 13, 'Appointment declined. Reason: Unfortunately, we have a scheduling conflict for the requested date and time. All our dentists are fully booked during your preferred slot. Would you be willing to choose another date or time? We apologize for the inconvenience and appreciate your understanding.', '2025-05-11 22:07:03'),
(7, 2, 'declined', 13, 'Appointment declined. Reason: Unfortunately, we have a scheduling conflict for the requested date and time. All our dentists are fully booked during your preferred slot. Would you be willing to choose another date or time? We apologize for the inconvenience and appreciate your understanding.', '2025-05-11 22:07:09'),
(8, 5, 'archived', 0, NULL, '2025-05-11 22:17:29'),
(9, 4, 'archived', 0, NULL, '2025-05-11 22:17:33'),
(10, 1, 'archived', 0, NULL, '2025-05-11 22:17:36'),
(11, 8, 'archived', 0, NULL, '2025-05-11 22:17:40'),
(12, 7, 'archived', 0, NULL, '2025-05-11 22:17:44'),
(13, 3, 'archived', 0, NULL, '2025-05-11 22:17:48'),
(14, 6, 'archived', 0, NULL, '2025-05-11 22:17:52'),
(15, 9, 'archived', 0, NULL, '2025-05-11 23:46:10'),
(16, 12, 'archived', 0, NULL, '2025-05-11 23:46:12'),
(17, 10, 'archived', 0, NULL, '2025-05-11 23:46:15'),
(18, 11, 'approved', 13, 'Appointment approved and assigned to Dr. Dr. Carlos G. Policarpio', '2025-05-11 23:46:30'),
(19, 13, 'approved', 13, 'Appointment approved and assigned to Dr. Dr. Catherine M. Policarpio', '2025-05-12 02:10:27'),
(20, 14, 'approved', 13, 'Appointment approved and assigned to Dr. Dr. Catherine M. Policarpio', '2025-05-12 02:31:16');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`) VALUES
(1, 'Jane Doe', 'jane@example.com', 'Pricing Question', 'I was wondering if you could provide information about the cost of braces for my teenager.', 0, '2025-05-10 16:43:17'),
(2, 'Robert Wilson', 'robert@example.com', 'Appointment Request', 'I would like to schedule an emergency appointment for a broken tooth.', 1, '2025-05-10 16:43:17'),
(3, 'Emily Clark', 'emily@example.com', 'Insurance Query', 'Do you accept XYZ insurance? I would like to confirm before making an appointment.', 0, '2025-05-10 16:43:17'),
(4, 'Thomas Rodriguez', 'thomas@example.com', 'Service Information', 'I\'m interested in teeth whitening services. Can you provide more details about the procedure and how long it takes?', 0, '2025-05-10 16:43:17'),
(5, 'Sophia Nguyen', 'sophia@example.com', 'Office Hours', 'Are you open on Saturdays? I work during the week and would like to schedule an appointment on the weekend.', 1, '2025-05-10 16:43:17');

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `dentist_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `diagnosis` text NOT NULL,
  `treatment` text NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`id`, `patient_id`, `dentist_id`, `appointment_id`, `diagnosis`, `treatment`, `notes`, `created_at`, `updated_at`) VALUES
(5, 11, 3, 13, 'test', 'test', 'test', '2025-05-11 18:19:45', '2025-05-11 18:19:45'),
(6, 11, 3, 14, 'Caries affecting tooth/teeth #1, #2, #3, #4, #5, #10, #20, #21, #24, #25, #27. Root surface caries due to gingival recession exposing root surface. Often seen in elderly patients or those with periodontal disease.', 'Cleaning for affected teeth. Professional dental cleaning (prophylaxis) to remove plaque and calculus. Includes polishing to reduce surface stains and smooth tooth surfaces.', '', '2025-05-11 18:48:33', '2025-05-11 18:48:33');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `parent_id` int(11) DEFAULT NULL,
  `related_to` varchar(50) DEFAULT NULL,
  `related_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `subject`, `message`, `is_read`, `created_at`, `parent_id`, `related_to`, `related_id`) VALUES
(5, 4, 1, 'Staff Meeting', 'Reminder about the staff meeting this Friday at 9 AM to discuss the new scheduling system.', 0, '2025-05-10 16:43:17', NULL, NULL, NULL),
(7, 13, 11, 'Required Documents', 'Dear Patient,\r\n\r\nWe need to request some additional documents for your appointment. Please provide the following:\r\n1. Any previous dental records or x-rays\r\n2. If you&#039;re taking any medications, please bring a list of them\r\n3. Payment method: Cash only after your session\r\n\r\nThank you for your cooperation and understanding!', 1, '2025-05-11 13:26:27', NULL, 'appointment', 9),
(8, 11, 13, 'Re: Required Documents', 'this is noted thank you very much!', 1, '2025-05-11 13:26:53', 7, NULL, NULL),
(9, 13, 11, 'Re: Re: Required Documents', 'hehe', 1, '2025-05-11 13:38:42', 7, NULL, NULL),
(10, 11, 13, 'Re: Re: Re: Required Documents', 'haha', 1, '2025-05-11 13:40:51', 7, NULL, NULL),
(12, 11, 13, 'Prescription refill request', 'Dear Clinic Staff,\r\n\r\nI would like to request a refill for my prescription:\r\n\r\nMedication name: [name]\r\nDosage: [dosage]\r\nOriginal prescription date: [date]\r\n\r\nThank you for your assistance.\r\n\r\nBest regards,\r\nHana Mae Bulotano', 1, '2025-05-11 14:05:51', NULL, NULL, NULL),
(13, 3, 12, 'Required Documents', 'hi', 0, '2025-05-11 15:08:10', NULL, NULL, NULL),
(14, 3, 13, 'updates', 'please update me all about the client&#039;s schedule, thank you', 1, '2025-05-11 15:17:01', NULL, NULL, NULL),
(15, 13, 3, 'Re: updates', 'this is noted dra. will forward to you', 1, '2025-05-11 15:17:35', 14, NULL, NULL),
(16, 3, 13, 'Re: Re: updates', 'and the stocks are they good?', 1, '2025-05-11 15:19:25', NULL, NULL, NULL),
(17, 13, 3, 'Cancellation', 'The patient has canceled.', 1, '2025-05-11 15:40:20', NULL, NULL, NULL),
(18, 13, 4, 'Cancellation', 'The patient has canceled.', 1, '2025-05-11 15:40:40', NULL, NULL, NULL),
(19, 14, 2, 'Required Documents', 'Dear Clinic Staff,\r\n\r\nI have a question regarding my dental treatment:\r\n\r\n[Please describe your question or concern here]\r\n\r\nThank you for your assistance.\r\n\r\nBest regards,\r\nHeneral Luna', 1, '2025-05-11 15:53:26', NULL, NULL, NULL),
(20, 2, 14, 'Re: Required Documents', 'please see me tomorrow thank you', 1, '2025-05-11 15:54:34', NULL, NULL, NULL),
(21, 11, 13, 'New Appointment Request', 'A new appointment has been requested with the following details:\n\nPatient: Hana Mae Bulotano\nService: Dental Cleaning\nDate: May 14, 2025\nTime: 10:00 AM\nRequested Dentist: Dr. Catherine M. Policarpio\n\nNotes: i need it badly\n\nPlease review and confirm this appointment as soon as possible.\n\nThank you,\nAppointment System', 1, '2025-05-11 17:36:07', NULL, NULL, NULL),
(22, 3, 11, 'Than you', 'Thank you for trusting', 1, '2025-05-11 18:20:13', NULL, NULL, NULL),
(23, 11, 13, 'New Appointment Request', 'A new appointment has been requested with the following details:\n\nPatient: Hana Mae Bulotano\nService: Orthodontic Braces\nDate: May 15, 2025\nTime: 10:00 AM\nRequested Dentist: Dr. Catherine M. Policarpio\n\nPlease review and confirm this appointment as soon as possible.\n\nThank you,\nAppointment System', 1, '2025-05-11 18:30:52', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` int(11) NOT NULL COMMENT 'Duration in minutes',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `duration`, `created_at`, `updated_at`) VALUES
(1, 'Dental Check-up', 'Regular dental examination and cleaning', 50.00, 60, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(2, 'Tooth Extraction', 'Simple tooth extraction procedure', 100.00, 45, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(3, 'Dental Filling', 'Cavity filling with composite material', 80.00, 30, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(4, 'Root Canal', 'Root canal treatment for infected teeth', 200.00, 120, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(5, 'Teeth Whitening', 'Professional teeth whitening treatment', 150.00, 90, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(6, 'Dental Crown', 'Custom-made crown to cover a damaged tooth', 300.00, 90, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(7, 'Dental Bridge', 'Fixed replacement for missing teeth', 500.00, 120, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(8, 'Dental Implant', 'Artificial tooth root to support restorations', 1200.00, 180, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(9, 'Orthodontic Braces', 'Traditional metal braces for teeth alignment', 2500.00, 90, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(10, 'Invisalign', 'Clear aligners for teeth straightening', 3000.00, 60, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(11, 'Dental Cleaning', 'Professional removal of plaque and tartar', 80.00, 45, '2025-05-10 16:43:17', '2025-05-10 16:43:17'),
(12, 'TMJ Treatment', 'Diagnosis and treatment of temporomandibular joint disorders', 250.00, 60, '2025-05-10 16:43:17', '2025-05-10 16:43:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dentist','staff','customer') NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `password`, `role`, `profile_image`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@dentalclinic.com', '1234567890', 'Admin Office', 'admin123', 'admin', NULL, '2025-05-10 16:43:17', '2025-05-11 10:59:05'),
(2, 'Dr. Carlos G. Policarpio', 'cm_carlos@gmail.com', '2345678901', '123 Dentist St.', '$2y$10$jmDv8yPn6SPkoltKBfRP8uBlNqb.wCECzDA1M2iUdrcHJSEIaQtw2', 'dentist', NULL, '2025-05-10 16:43:17', '2025-05-11 15:53:57'),
(3, 'Dr. Catherine M. Policarpio', 'cm_cath@gmail.com', '3456789012', '456 Tooth Ave.', '$2y$10$m7yQTfdt8PcKf4kwQQDQGeuf5qmLs.A3iOcgPihThr6nH.2yjMqeu', 'dentist', NULL, '2025-05-10 16:43:17', '2025-05-11 15:07:43'),
(4, 'Dr. Redentor Policarpio', 'cm_redentor@gmail.com', '4567890123', '789 Dental Blvd.', '$2y$10$0MmTs57Djl2lvnnRF4yLAuZfgfa7qHMimIZfPAQ.kaS9gCO93mxGK', 'dentist', NULL, '2025-05-10 16:43:17', '2025-05-11 15:54:05'),
(11, 'Hana Mae Bulotano', 'hanamae@gmail.com', '095655068779', 'Brgy. Pandan, Angeles City', '$2y$10$FZhrx7ZjWyFUR.qVMT1w4e8a0PMNJks91.gpDNJ/SlMjQKtru.R8u', 'customer', '11_1746969471.jpg', '2025-05-11 09:15:48', '2025-05-11 13:57:48'),
(12, 'cm_admin', 'cmdentalclinic@gmail.com', '09123456789', 'Angeles City', '$2y$10$C.XaQfjA7hqIkNNCqH9JbeuweCRxfdkG8O8IDR0MeG2nIaeef.Cxe', 'admin', NULL, '2025-05-11 11:04:45', '2025-05-11 11:04:45'),
(13, 'cm_staff', 'cmstaff@gmail.com', '09123456789', 'Angeles City', '$2y$10$.IX2lvvhXxwN1yCy2rFsK.7zA0QYI3wRcggoc0PqXNPqS1CLoKOkC', 'staff', NULL, '2025-05-11 12:39:20', '2025-05-11 12:39:20'),
(14, 'Heneral Luna', 'test1@gmail.com', '09123456789', 'Angeles City', '$2y$10$eW7yEB8hItFxm6Sf1xk56OI3yO7kboJeDjEkEHKNFpVv6eUUeWV0a', 'customer', '14_1746971342.jpg', '2025-05-11 13:48:50', '2025-05-11 13:49:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `dentist_id` (`dentist_id`);

--
-- Indexes for table `appointment_history`
--
ALTER TABLE `appointment_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `performed_by` (`performed_by`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `dentist_id` (`dentist_id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `appointment_history`
--
ALTER TABLE `appointment_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`dentist_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `medical_records_ibfk_2` FOREIGN KEY (`dentist_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `medical_records_ibfk_3` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
