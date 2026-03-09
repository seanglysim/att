-- Create locations table if not exists
CREATE TABLE IF NOT EXISTS `locations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'Location name (HQ, Branch1, etc)',
  `description` text,
  `ip_address` varchar(255) NOT NULL COMMENT 'IP address or IP range (e.g., 192.168.1.0/24 or single IP)',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ip_address` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT IGNORE INTO `locations` (`name`, `description`, `ip_address`, `is_active`) VALUES
('Localhost Development', 'Local machine testing', '127.0.0.1', 1),
('Headquarters', 'Main office HQ', '192.168.1.0/24', 1),
('Branch Office', 'Secondary office', '10.0.0.0/24', 1);
