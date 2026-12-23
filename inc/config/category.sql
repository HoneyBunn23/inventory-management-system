-- =====================================================
-- MANAGE CATEGORIES: database changes
-- Run this ONCE on the shop_inventory database
-- (phpMyAdmin -> shop_inventory -> Import, or SQL tab)
-- =====================================================

-- 1. New table to store categories
CREATE TABLE IF NOT EXISTS `category` (
  `categoryID` int(11) NOT NULL AUTO_INCREMENT,
  `categoryName` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Active',
  `createdOn` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`categoryID`),
  UNIQUE KEY `uniqueCategoryName` (`categoryName`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- 2. Link every item to a category (empty = no category yet)
ALTER TABLE `item`
  ADD COLUMN `categoryID` int(11) DEFAULT NULL AFTER `itemName`;

-- 3. Foreign key: an item can only point to a category that exists,
--    and a category that still has items cannot be deleted
ALTER TABLE `item`
  ADD CONSTRAINT `fk_item_category`
  FOREIGN KEY (`categoryID`) REFERENCES `category` (`categoryID`)
  ON DELETE RESTRICT ON UPDATE CASCADE;

-- 4. Starter categories for the sample bags
INSERT IGNORE INTO `category` (`categoryName`, `description`, `status`) VALUES
('School & Office Bags', 'Bags for school, office and laptops', 'Active'),
('Travel & Outdoor Bags', 'Bags for travelling and hiking', 'Active'),
('Sports Bags', 'Bags for the gym and sports', 'Active'),
('Fashion Bags', 'Leather bags and handbags', 'Active');

-- 5. Put the sample items into those categories
--    (First Aid Bag is left without a category on purpose, for the demo)
UPDATE `item` SET `categoryID` = (SELECT `categoryID` FROM `category` WHERE `categoryName` = 'School & Office Bags') WHERE `itemNumber` IN ('1', '2', '3', '8');
UPDATE `item` SET `categoryID` = (SELECT `categoryID` FROM `category` WHERE `categoryName` = 'Travel & Outdoor Bags') WHERE `itemNumber` IN ('5', '14');
UPDATE `item` SET `categoryID` = (SELECT `categoryID` FROM `category` WHERE `categoryName` = 'Sports Bags') WHERE `itemNumber` IN ('6', '10');
UPDATE `item` SET `categoryID` = (SELECT `categoryID` FROM `category` WHERE `categoryName` = 'Fashion Bags') WHERE `itemNumber` IN ('4', '7');
