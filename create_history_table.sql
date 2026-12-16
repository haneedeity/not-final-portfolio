CREATE TABLE IF NOT EXISTS `appointment_history` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `appointment_id` int(11) NOT NULL,
    `action` varchar(50) NOT NULL,
    `performed_by` int(11) NOT NULL,
    `details` text DEFAULT NULL,
    `created_at` datetime NOT NULL,
    PRIMARY KEY (`id`),
    KEY `appointment_id` (`appointment_id`),
    KEY `performed_by` (`performed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; 