-- Add the admin note field used by the bus-booking management screen.
USE `webdulich`;

ALTER TABLE `bus_bookings`
  ADD COLUMN `admin_notes` mediumtext DEFAULT NULL AFTER `status`;