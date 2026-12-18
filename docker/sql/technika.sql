CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'technik', 'sofer') NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `description` VARCHAR(255) NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS `vehicles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `capacity` INT NOT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'Dostupné'
);

CREATE TABLE IF NOT EXISTS `boxes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `description` VARCHAR(255) NOT NULL,
    `vehicle_id` INT NULL,
    CONSTRAINT `fk_boxes_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS `equipment` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_number` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `manufacturer` VARCHAR(100) NULL,
    `model` VARCHAR(100) NULL,
    `category_id` INT NOT NULL,
    `box_id` INT NULL,
    `status` VARCHAR(20) NOT NULL,
    `note` TEXT NULL,
    `acquired_at` DATE NULL,
    CONSTRAINT `fk_equipment_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_equipment_box` FOREIGN KEY (`box_id`) REFERENCES `boxes`(`id`) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS `equipment_service` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `equipment_id` INT NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `date_from` DATE NOT NULL,
    `date_to` DATE NULL,
    `cost` DECIMAL(10,2) NULL,
    `user_id` INT NULL,
    CONSTRAINT `fk_equipment_service_equipment` FOREIGN KEY (`equipment_id`) REFERENCES `equipment`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_equipment_service_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS `vehicle_service` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `vehicle_id` INT NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `date_from` DATE NOT NULL,
    `date_to` DATE NULL,
    `cost` DECIMAL(10,2) NULL,
    `user_id` INT NULL,
    CONSTRAINT `fk_vehicle_service_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_vehicle_service_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS `equipment_photos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `equipment_id` INT NOT NULL,
    `file_name` VARCHAR(255) NOT NULL,
    `caption` VARCHAR(255) NULL,
    `uploaded_by` INT NULL,
    `uploaded_at` DATETIME NOT NULL,
    CONSTRAINT `fk_equipment_photos_equipment` FOREIGN KEY (`equipment_id`) REFERENCES `equipment`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_equipment_photos_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

INSERT INTO `users` (`username`, `email`, `password_hash`, `name`, `role`) VALUES
('admin', 'admin@sonusbox.sk', '$2y$10$lFSH1XdHE1boiYIdsLW8Jufb7CoPEyrsgU5uJmuXTbOteTezJtlEC', 'Peter Správca', 'admin'),
('technik', 'technik@sonusbox.sk', '$2y$10$CqD6huaelGUDpKplsvbaQOgUU8aIR5PuL4JMV1tNuxhIVmHHYf1Bu', 'Ján Novák', 'technik'),
('sofer', 'sofer@sonusbox.sk', '$2y$10$c7ZEZY/MZQmPlF4TGYWLXOlxFtjT5QsO/6ME7kzcNuLm.ePjnvWO.', 'Marek Vodič', 'sofer');

INSERT INTO `categories` (`name`, `description`) VALUES
('Mikrofóny', 'Dynamické, kondenzátorové a bezdrôtové'),
('Mixpulty', 'Digitálne a analógové pulty'),
('Kabeláž', 'XLR, jack, napájanie, multicore'),
('Reproboxy', 'Aktívne a pasívne, monitory'),
('DI boxy', 'Aktívne a pasívne DI'),
('Stojany', 'Mikrofónové a reproduktorové stojany');

INSERT INTO `vehicles` (`name`, `capacity`, `status`) VALUES
('Ford Transit', 8, 'Dostupné'),
('Iveco Daily', 12, 'Dostupné'),
('VW Crafter', 8, 'Dostupné'),
('Renault Master', 6, 'V servise');

INSERT INTO `boxes` (`id`, `code`, `description`, `vehicle_id`) VALUES
(1, 'BOX-A1', 'Hlavný mikrofónový case', 1),
(2, 'BOX-C3', 'Kabeláž XLR dlhá', 1),
(3, 'RACK-01', 'Zosilňovače a DSP', 2);

INSERT INTO `equipment` (`serial_number`, `name`, `manufacturer`, `model`, `category_id`, `box_id`, `status`, `note`, `acquired_at`) VALUES
('#0812', 'Shure SM58', 'Shure', 'SM58', 1, 1, 'Dostupná', NULL, '2024-03-15'),
('#0441', 'Soundcraft Si Expression', 'Soundcraft', 'Si Expression 2', 2, NULL, 'V servise', 'Nefunguje fader na kanáli 5', '2022-09-01'),
('#1092', 'XLR kábel 10 m', 'Cordial', 'CCM 10', 3, 2, 'Poškodená', 'Prasknutý konektor', '2023-05-20'),
('#0221', 'Shure Beta 58A', 'Shure', 'Beta 58A', 1, 1, 'Dostupná', NULL, '2024-03-15'),
('#0555', 'Sennheiser e835', 'Sennheiser', 'e835', 1, 1, 'Dostupná', NULL, '2024-06-10'),
('#0777', 'Behringer X32 Compact', 'Behringer', 'X32 Compact', 2, 3, 'Dostupná', NULL, '2023-11-02'),
('#1101', 'XLR kábel 5 m', 'Cordial', 'CCM 5', 3, 2, 'Dostupná', NULL, '2023-05-20'),
('#0901', 'Allen & Heath SQ-5', 'Allen & Heath', 'SQ-5', 2, NULL, 'V servise', NULL, '2025-01-18');

INSERT INTO `equipment_service` (`equipment_id`, `description`, `date_from`, `date_to`, `cost`, `user_id`) VALUES
(2, 'Nefunguje fader na kanáli 5, výmena potenciometra', '2026-12-03', NULL, NULL, 2),
(3, 'Prasknutý konektor XLR, opravené spájkovaním', '2026-11-20', '2026-11-22', 15.00, 2),
(8, 'Aktualizácia firmvéru', '2026-12-09', NULL, NULL, 2);

INSERT INTO `vehicle_service` (`vehicle_id`, `description`, `date_from`, `date_to`, `cost`, `user_id`) VALUES
(1, 'Pravidelný servis, výmena oleja', '2026-10-12', '2026-10-12', 120.00, 3),
(4, 'Výmena spojky', '2026-12-05', NULL, 450.00, 3);