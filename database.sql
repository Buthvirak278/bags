 
CREATE TABLE `products` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `page_link` VARCHAR(255) NOT NULL,
  `image_url` TEXT NOT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

 
INSERT INTO `products` (`page_link`, `image_url`, `product_name`, `price`) VALUES
('index1.php', 'https://www.sprayground.com/cdn/shop/files/file_2269f40f-b160-48fd-a271-29d974dd3302.png?v=1749485750', 'ABEARICAN SUCCESS DLXR BACKPACK', 70.00),
('index2.php', 'https://www.sprayground.com/cdn/shop/files/file_e8576cba-223e-4e69-b47c-6ef5c4adeb0b.png?v=1748981735', 'DIABLO SAVINGS ACCOUNT DLXSV BACKPACK', 80.00),
('index3.php', 'https://www.sprayground.com/cdn/shop/files/file_37ee2caf-83c9-4a02-a1a8-521c43a43853.png?v=1749493054', 'MONOPOLY WHEEL BARREL BACKPACK', 80.00),
('index4.php', 'https://www.sprayground.com/cdn/shop/files/file_253b4df6-1e2b-46e0-8bdd-77209b60af4d.png?v=1748981979', 'PARALLEL UNIVERSE BEAR SHARK DLXR BACKPACK', 70.00),
('index5.php', 'https://www.sprayground.com/cdn/shop/files/file_8be8356f-bd8a-4a6d-a679-432d9749869a.png?v=1748981759', 'HYPESHARK DLX BACKPACK', 120.00),
('index6.php', 'https://www.sprayground.com/cdn/shop/files/file_bd7ebb0e-1ec7-4b31-9b99-9a337e88bf43.png?v=1748981895', 'GUMMY SPRAY DLXR BACKPACK', 65.00),
('indexW1.php', 'https://www.sprayground.com/cdn/shop/files/file_cd189763-51e0-4ccd-aa86-7398362a32de.png?v=1748981993', 'BRICK BOTANIST DLXR BACKPACK', 65.00),
('indexW2.php', 'https://www.sprayground.com/cdn/shop/files/file_289e8cd3-902b-462b-88f1-ac1ee29bdfa8.png?v=1748982083', 'CANDY POP DLXR BACKPACK', 80.00),
('indexW3.php', 'https://www.sprayground.com/cdn/shop/files/file_756b4689-7d4a-42a2-8ec6-e6bbbedc3a65.png?v=1748982091', 'ELEGANT BOMBASTIC DLXSV BACKPACK', 90.00),
('indexW4.php', 'https://www.sprayground.com/cdn/shop/files/file_e30ad884-ab5e-446a-891f-453b0b4b45e7.png?v=1748982225', 'ASTROGALAXY DLXSV BACKPACK', 80.00),
('indexW5.php', 'https://www.sprayground.com/cdn/shop/files/file_1fa05564-fff2-4b28-a5b9-56ea8b614e17.png?v=1748981869', 'SHARK CENTRAL PULSE BACKPACK', 80.00),
('indexW6.php', 'https://www.sprayground.com/cdn/shop/files/file_39db3f87-9f18-4a4e-81f6-6a417d14aa1b.png?v=1748982222', 'KITTY KASH: ON THE EDGE DLXR BACKPACK', 70.00);
