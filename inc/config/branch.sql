-- Vendor Branch Management
-- Create branches table

CREATE TABLE IF NOT EXISTS `branches` (
    `branch_id` int(11) NOT NULL AUTO_INCREMENT,
    `vendorID` int(11) DEFAULT NULL,
    `branch_name` varchar(100) NOT NULL,
    `branch_address` varchar(255) NOT NULL,
    `branch_phone` varchar(20) DEFAULT NULL,
    `branch_manager` varchar(100) DEFAULT NULL,
    `status` enum('Active','Inactive') DEFAULT 'Active',
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`branch_id`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;
-- Add branch reference to purchase table

ALTER TABLE `purchase`
ADD COLUMN `branch_id` int(11) DEFAULT NULL
AFTER `vendorID`;