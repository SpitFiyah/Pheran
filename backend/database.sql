-- Create Database
CREATE DATABASE IF NOT EXISTS `pheran_store`;
USE `pheran_store`;

-- Drop tables if they exist (respecting foreign key relationships)
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;

-- Table structure for table `products`
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `stock` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `orders`
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `address` TEXT NOT NULL,
  `city` VARCHAR(255) NOT NULL,
  `pincode` VARCHAR(20) NOT NULL,
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'Cash On Delivery',
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `order_items`
CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample products
INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `stock`) VALUES
-- Primary Products using 100% reliable local image files (copied to htdocs/Pheran/images)
(1, 'Chinar Dusk Pheran', 4899.00, 'Thoughtfully crafted with rich wool, fine embroidery, and the quiet poetry of fall in the valley.', 'images/kashmiri.embroideredpheranbrowndark.webp', 3),
(2, 'Classic Wool Pheran', 2999.00, 'Earthy brown wool with a clean drape and everyday comfort for crisp autumn mornings.', 'images/classic_wool.png', 5),
(3, 'Embroidered Maple Pheran', 4599.00, 'Detailed neckline embroidery inspired by falling chinar leaves and saffron dusk.', 'images/embroidered_maple.png', 2),
(4, 'Winter Royal Pheran', 3999.00, 'A richer silhouette with elevated detailing for festive evenings and colder nights.', 'images/winter_royal.png', 8),
(5, 'Saffron Velvet Pheran', 5499.00, 'A premium deep amber velvet pheran featuring delicate silver tilla work along the collar and cuffs.', 'images/saffron_velvet.png', 1),
(6, 'Walnut Bark Pheran', 3299.00, 'A minimalist relaxed wool-blend pheran in deep warm grey, styled for cozy indoors.', 'images/walnut_bark.png', 0),

-- Additional Products using downloaded local image files
(7, 'Zarq-e-Khak Pheran', 6899.00, 'Earth brown premium pheran with fine ivory zari Kashmiri embroidery along the neckline and sleeves.', 'images/zarq_e_khak.jpg', 4),
(8, 'Tilla Work Pheran', 7500.00, 'Authentic Kashmiri wool pheran showcasing elegant and intricate gold tilla embroidery.', 'images/tilla_work.jpg', 2),
(9, 'Traditional Red Pheran', 4200.00, 'Vibrant crimson wool pheran detailed with traditional colorful Kashmiri floral needlework.', 'images/maroonpheranembroiderywomens.jpg', 5);
