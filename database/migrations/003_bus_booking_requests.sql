USE `webdulich`;

INSERT IGNORE INTO `bus_routes` (`origin`, `destination`) VALUES
  ('Hà Nội', 'Thanh Hóa'),
  ('Hà Nội', 'Thành phố Hồ Chí Minh'),
  ('Hà Nội', 'Nghệ An'),
  ('Hà Nội', 'Bắc Ninh'),
  ('Hà Nội', 'Nam Định');

ALTER TABLE `bus_bookings`
  ADD COLUMN `route_id` int unsigned DEFAULT NULL AFTER `user_id`,
  ADD COLUMN `departure_at` datetime DEFAULT NULL AFTER `route_id`,
  ADD COLUMN `passenger_count` smallint unsigned NOT NULL DEFAULT 1 AFTER `departure_at`,
  ADD COLUMN `legacy_booking_id` int(11) DEFAULT NULL AFTER `passenger_count`,
  ADD UNIQUE KEY `uq_bus_bookings_legacy_booking` (`legacy_booking_id`),
  ADD KEY `idx_bus_bookings_route_departure` (`route_id`, `departure_at`),
  ADD CONSTRAINT `fk_bus_bookings_route` FOREIGN KEY (`route_id`) REFERENCES `bus_routes` (`route_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT;

INSERT IGNORE INTO `bus_bookings`
  (`booking_code`, `user_id`, `route_id`, `departure_at`, `passenger_count`, `legacy_booking_id`,
   `contact_name`, `contact_phone`, `contact_email`, `total_amount`, `status`, `created_at`)
SELECT
  CONCAT('LEG', LPAD(b.`BookingId`, 10, '0')),
  u.`id`,
  r.`route_id`,
  TIMESTAMP(b.`FromDate`, '00:00:00'),
  GREATEST(COALESCE(b.`NumberOfPeople`, 1), 1),
  b.`BookingId`,
  COALESCE(u.`FullName`, b.`UserEmail`),
  COALESCE(u.`MobileNumber`, ''),
  b.`UserEmail`,
  b.`TotalPrice`,
  CASE b.`status`
    WHEN 1 THEN 'confirmed'
    WHEN 2 THEN 'cancelled'
    WHEN 3 THEN 'completed'
    ELSE 'pending'
  END,
  COALESCE(b.`RegDate`, CURRENT_TIMESTAMP)
FROM `tblbooking` b
LEFT JOIN `tblusers` u ON u.`EmailId` = b.`UserEmail`
JOIN `bus_routes` r ON r.`origin` = 'Hà Nội' AND r.`destination` = CASE b.`PackageId`
  WHEN 201 THEN 'Thanh Hóa'
  WHEN 202 THEN 'Thành phố Hồ Chí Minh'
  WHEN 203 THEN 'Nghệ An'
  WHEN 204 THEN 'Bắc Ninh'
  WHEN 205 THEN 'Nam Định'
  ELSE ''
END
WHERE b.`PackageId` IN (201, 202, 203, 204, 205);