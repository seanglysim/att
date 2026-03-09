-- Update locations table to include QR code
ALTER TABLE `locations` ADD COLUMN `qr_token` VARCHAR(255) UNIQUE COMMENT 'Unique token for QR code' AFTER `ip_address`;

-- Generate unique QR tokens for existing locations
UPDATE locations SET qr_token = CONCAT('LOC-', UUID()) WHERE qr_token IS NULL;

-- Add QR scan log table
CREATE TABLE IF NOT EXISTS `qr_scans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `qr_token` varchar(255) NOT NULL,
  `scan_time` timestamp DEFAULT CURRENT_TIMESTAMP,
  `status` enum('success','failed') DEFAULT 'success',
  `device_info` text,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`location_id`) REFERENCES `locations`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
