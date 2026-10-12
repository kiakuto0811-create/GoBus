-- Additive bus ticketing schema for the existing webdulich database.
-- Apply after database.sql. Existing tour tables and data are untouched.

USE `webdulich`;

CREATE TABLE IF NOT EXISTS `bus_routes` (
  `route_id` int unsigned NOT NULL AUTO_INCREMENT,
  `origin` varchar(120) NOT NULL,
  `destination` varchar(120) NOT NULL,
  `distance_km` decimal(8,2) DEFAULT NULL,
  `estimated_minutes` smallint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`route_id`),
  UNIQUE KEY `uq_bus_routes_endpoints` (`origin`, `destination`),
  KEY `idx_bus_routes_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `buses` (
  `bus_id` int unsigned NOT NULL AUTO_INCREMENT,
  `operator_name` varchar(150) NOT NULL,
  `license_plate` varchar(20) NOT NULL,
  `bus_type` varchar(80) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`bus_id`),
  UNIQUE KEY `uq_buses_license_plate` (`license_plate`),
  KEY `idx_buses_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bus_seats` (
  `seat_id` int unsigned NOT NULL AUTO_INCREMENT,
  `bus_id` int unsigned NOT NULL,
  `seat_label` varchar(12) NOT NULL,
  `seat_type` varchar(40) NOT NULL DEFAULT 'standard',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`seat_id`),
  UNIQUE KEY `uq_bus_seats_label` (`bus_id`, `seat_label`),
  UNIQUE KEY `uq_bus_seats_bus_seat` (`bus_id`, `seat_id`),
  KEY `idx_bus_seats_bus_active` (`bus_id`, `is_active`),
  CONSTRAINT `fk_bus_seats_bus` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`bus_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bus_trips` (
  `trip_id` int unsigned NOT NULL AUTO_INCREMENT,
  `route_id` int unsigned NOT NULL,
  `bus_id` int unsigned NOT NULL,
  `departure_at` datetime NOT NULL,
  `arrival_at` datetime NOT NULL,
  `base_fare` decimal(10,2) NOT NULL,
  `status` enum('scheduled','cancelled','completed') NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`trip_id`),
  UNIQUE KEY `uq_bus_trips_trip_bus` (`trip_id`, `bus_id`),
  KEY `idx_bus_trips_search` (`route_id`, `departure_at`, `status`),
  KEY `idx_bus_trips_bus_departure` (`bus_id`, `departure_at`),
  CONSTRAINT `fk_bus_trips_route` FOREIGN KEY (`route_id`) REFERENCES `bus_routes` (`route_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_bus_trips_bus` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`bus_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_bus_trips_time` CHECK (`arrival_at` > `departure_at`),
  CONSTRAINT `chk_bus_trips_fare` CHECK (`base_fare` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bus_bookings` (
  `booking_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(24) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `contact_name` varchar(100) NOT NULL,
  `contact_phone` varchar(20) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  UNIQUE KEY `uq_bus_bookings_code` (`booking_code`),
  KEY `idx_bus_bookings_user_created` (`user_id`, `created_at`),
  KEY `idx_bus_bookings_status_created` (`status`, `created_at`),
  CONSTRAINT `fk_bus_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `tblusers` (`id`)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `chk_bus_bookings_amount` CHECK (`total_amount` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bus_booking_seats` (
  `booking_seat_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `trip_id` int unsigned NOT NULL,
  `bus_id` int unsigned NOT NULL,
  `seat_id` int unsigned NOT NULL,
  `seat_price` decimal(10,2) NOT NULL,
  `passenger_name` varchar(100) NOT NULL,
  `passenger_phone` varchar(20) DEFAULT NULL,
  `passenger_document` varchar(40) DEFAULT NULL,
  `status` enum('held','confirmed','cancelled') NOT NULL DEFAULT 'held',
  `hold_expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `active_trip_id` int unsigned GENERATED ALWAYS AS
    (CASE WHEN `status` IN ('held', 'confirmed') THEN `trip_id` ELSE NULL END) STORED,
  `active_seat_id` int unsigned GENERATED ALWAYS AS
    (CASE WHEN `status` IN ('held', 'confirmed') THEN `seat_id` ELSE NULL END) STORED,
  PRIMARY KEY (`booking_seat_id`),
  UNIQUE KEY `uq_bus_booking_seats_active` (`active_trip_id`, `active_seat_id`),
  KEY `idx_bus_booking_seats_booking` (`booking_id`),
  KEY `idx_bus_booking_seats_trip` (`trip_id`, `seat_id`, `status`),
  CONSTRAINT `fk_bus_booking_seats_booking` FOREIGN KEY (`booking_id`) REFERENCES `bus_bookings` (`booking_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_bus_booking_seats_trip_bus` FOREIGN KEY (`trip_id`, `bus_id`) REFERENCES `bus_trips` (`trip_id`, `bus_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_bus_booking_seats_bus_seat` FOREIGN KEY (`bus_id`, `seat_id`) REFERENCES `bus_seats` (`bus_id`, `seat_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_bus_booking_seats_price` CHECK (`seat_price` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bus_payments` (
  `payment_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `provider` varchar(40) NOT NULL,
  `provider_transaction_id` varchar(120) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','succeeded','failed','refunded') NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `uq_bus_payments_provider_transaction` (`provider`, `provider_transaction_id`),
  KEY `idx_bus_payments_booking` (`booking_id`, `created_at`),
  CONSTRAINT `fk_bus_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bus_bookings` (`booking_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_bus_payments_amount` CHECK (`amount` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;