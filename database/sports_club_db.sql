-- ============================================================================
-- Sports Club Management System - MySQL Database Schema & Seed Data
-- Database: sports_club_db
-- Engine: InnoDB | Charset: utf8mb4
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `sports_club_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `sports_club_db`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `event_registrations`;
DROP TABLE IF EXISTS `memberships`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `sports`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. Table: users
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(25) NOT NULL,
  `date_of_birth` DATE NULL DEFAULT NULL,
  `gender` ENUM('Male', 'Female', 'Other') NULL DEFAULT NULL,
  `address` TEXT NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('member', 'admin') NOT NULL DEFAULT 'member',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Table: sports
-- ----------------------------------------------------------------------------
CREATE TABLE `sports` (
  `sport_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sport_name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `facilities` VARCHAR(255) NOT NULL DEFAULT '',
  `coach_name` VARCHAR(120) NOT NULL DEFAULT 'Club Coaching Staff',
  `schedule` VARCHAR(150) NOT NULL DEFAULT 'Mon - Sat | 6:00 AM - 8:00 PM',
  `image` VARCHAR(255) NOT NULL DEFAULT 'assets/images/athletics.svg',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`sport_id`),
  UNIQUE KEY `uq_sports_name` (`sport_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Table: memberships
-- ----------------------------------------------------------------------------
CREATE TABLE `memberships` (
  `membership_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `sport_id` INT UNSIGNED NOT NULL,
  `membership_type` ENUM('Monthly', 'Quarterly', 'Annual', 'Student') NOT NULL DEFAULT 'Annual',
  `registration_date` DATE NOT NULL,
  `status` ENUM('Pending', 'Active', 'Suspended', 'Expired') NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`membership_id`),
  UNIQUE KEY `uq_user_sport_membership` (`user_id`, `sport_id`),
  KEY `idx_memberships_user` (`user_id`),
  KEY `idx_memberships_sport` (`sport_id`),
  KEY `idx_memberships_status` (`status`),
  CONSTRAINT `fk_memberships_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_memberships_sport`
    FOREIGN KEY (`sport_id`) REFERENCES `sports` (`sport_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Table: events
-- ----------------------------------------------------------------------------
CREATE TABLE `events` (
  `event_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_name` VARCHAR(160) NOT NULL,
  `sport_id` INT UNSIGNED NOT NULL,
  `event_date` DATE NOT NULL,
  `venue` VARCHAR(180) NOT NULL,
  `description` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`event_id`),
  KEY `idx_events_sport` (`sport_id`),
  KEY `idx_events_date` (`event_date`),
  CONSTRAINT `fk_events_sport`
    FOREIGN KEY (`sport_id`) REFERENCES `sports` (`sport_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Table: event_registrations
-- ----------------------------------------------------------------------------
CREATE TABLE `event_registrations` (
  `registration_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `event_id` INT UNSIGNED NOT NULL,
  `registration_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('Pending', 'Approved', 'Rejected', 'Cancelled') NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`registration_id`),
  UNIQUE KEY `uq_user_event_reg` (`user_id`, `event_id`),
  KEY `idx_event_reg_user` (`user_id`),
  KEY `idx_event_reg_event` (`event_id`),
  KEY `idx_event_reg_status` (`status`),
  CONSTRAINT `fk_event_reg_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_event_reg_event`
    FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Table: contact_messages
-- ----------------------------------------------------------------------------
CREATE TABLE `contact_messages` (
  `message_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`message_id`),
  KEY `idx_contact_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Data
-- Default password for all seeded demo accounts below is: password
-- Hash generated via PHP password_hash('password', PASSWORD_BCRYPT)
-- ============================================================================

INSERT INTO `users` (`user_id`, `name`, `email`, `phone`, `date_of_birth`, `gender`, `address`, `password`, `role`) VALUES
(1, 'Club Administrator', 'admin@apexsportsclub.com', '+91 98765 00001', '1988-05-14', 'Male', 'Apex Sports Complex, Block A, University Road', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'Aarav Sharma', 'aarav@example.com', '+91 98765 43210', '2004-08-21', 'Male', '42 Green Park Avenue, Sector 12', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
(3, 'Priya Nair', 'priya@example.com', '+91 98450 11223', '2005-02-11', 'Female', '18 Lakeview Residency, East Wing', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
(4, 'Rohan Kulkarni', 'rohan@example.com', '+91 97654 22334', '2003-11-03', 'Male', '91 Stadium Enclave, Phase 2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
(5, 'Ananya Verma', 'ananya@example.com', '+91 99112 33445', '2004-06-19', 'Female', '7 Crescent Villa, Civil Lines', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member');

INSERT INTO `sports` (`sport_id`, `sport_name`, `description`, `facilities`, `coach_name`, `schedule`, `image`) VALUES
(1, 'Cricket', 'Comprehensive cricket training program covering batting mechanics, pace and spin bowling, wicketkeeping, and match strategy with seasonal league fixtures.', 'Floodlit Turf Pitch, 6 Astro Practice Nets, Bowling Machines, Video Analysis Pavilion', 'Coach Vikram Rathore', 'Tue - Sun | 6:00 AM - 9:30 AM & 4:00 PM - 7:30 PM', 'assets/images/cricket.svg'),
(2, 'Football', 'High-tempo football academy focusing on tactical formations, first-touch mastery, endurance conditioning, and inter-collegiate 11-a-side tournaments.', 'FIFA-Grade Natural Turf Field, Floodlights, Recovery Ice Baths, Tactical Video Room', 'Coach Marcus D''Souza', 'Mon - Sat | 6:00 AM - 8:30 AM & 5:00 PM - 8:00 PM', 'assets/images/football.svg'),
(3, 'Basketball', 'Fast-paced indoor basketball training emphasizing shooting accuracy, pick-and-roll offense, defensive footwork, and 5v5 competitive scrimmages.', 'Maple Hardwood Indoor Court, Electronic Shot Clocks, Strength & Conditioning Zone', 'Coach Elena Fernandez', 'Mon - Sat | 7:00 AM - 10:00 AM & 5:00 PM - 8:30 PM', 'assets/images/basketball.svg'),
(4, 'Volleyball', 'Structured volleyball coaching for setters, spikers, and liberos, building vertical jump power, serve-receive consistency, and team court communication.', '2 Indoor Synthetic Courts, Beach Sand Training Pit, Plyometric Rig', 'Coach Rajesh Menon', 'Mon - Fri | 6:30 AM - 9:00 AM & 4:30 PM - 7:30 PM', 'assets/images/volleyball.svg'),
(5, 'Badminton', 'Precision racquet program covering footwork drills, net deception, smash power, and singles/doubles tactical play across BWF-standard courts.', '6 BWF-Approved Cushioned Courts, Anti-Glare LED Lighting, Shuttle Launcher', 'Coach Saina Deshmukh', 'Daily | 6:00 AM - 9:00 PM', 'assets/images/badminton.svg'),
(6, 'Tennis', 'All-court tennis development focusing on topspin groundstrokes, serve biomechanics, match temperament, and weekend ladder rankings.', '4 Floodlit Acrylic Hard Courts, Ball Machine, Player Lounge', 'Coach Arjun Kapoor', 'Tue - Sun | 6:30 AM - 10:00 AM & 4:00 PM - 7:30 PM', 'assets/images/tennis.svg'),
(7, 'Athletics', 'Track and field excellence program for sprinters, middle-distance runners, long jumpers, and relay squads with certified timing systems.', '400m 8-Lane Synthetic Track, Photo-Finish Timing Gate, Long Jump Pit, Gym', 'Coach Kavita Krishnan', 'Mon - Sat | 5:30 AM - 8:30 AM & 4:30 PM - 7:00 PM', 'assets/images/athletics.svg');

INSERT INTO `memberships` (`membership_id`, `user_id`, `sport_id`, `membership_type`, `registration_date`, `status`) VALUES
(1, 2, 1, 'Annual', '2026-09-01', 'Active'),
(2, 2, 5, 'Student', '2026-10-12', 'Pending'),
(3, 3, 5, 'Annual', '2026-08-15', 'Active'),
(4, 4, 2, 'Quarterly', '2026-10-05', 'Active'),
(5, 5, 3, 'Student', '2026-11-01', 'Pending');

INSERT INTO `events` (`event_id`, `event_name`, `sport_id`, `event_date`, `venue`, `description`) VALUES
(1, 'Apex Premier T20 Cricket Cup', 1, '2027-01-18', 'Main Floodlit Cricket Ground', 'Annual 8-team knockout T20 tournament featuring college and regional club squads with live scoring and player-of-the-match honors.'),
(2, 'Inter-College Football Super League', 2, '2027-02-05', 'Apex Championship Turf', 'Competitive 11-a-side weekend football league with group stages, semi-finals, and championship trophy presentation.'),
(3, 'All-City 3v3 & 5v5 Basketball Showdown', 3, '2027-01-25', 'Indoor Arena Court 1', 'High-energy indoor basketball tournament featuring three-point shootouts and full-court knockout brackets.'),
(4, 'Monsoon Smash Badminton Open', 5, '2027-02-14', 'Badminton Hall (Courts 1-6)', 'Singles and mixed doubles championship open to registered club members across junior and senior divisions.'),
(5, 'Spring Spike Volleyball Invitational', 4, '2027-03-02', 'Indoor Synthetic Court A', 'Six-team invitational volleyball meet showcasing collegiate and club-level varsity rosters.'),
(6, 'Annual Track & Field Sprint Trials', 7, '2027-02-22', '400m Synthetic Athletics Stadium', 'Official electronic-timed 100m, 200m, 400m, 1500m, and 4x100m relay qualifying trials for the regional games.');

INSERT INTO `event_registrations` (`registration_id`, `user_id`, `event_id`, `status`) VALUES
(1, 2, 1, 'Approved'),
(2, 2, 4, 'Pending'),
(3, 3, 4, 'Approved'),
(4, 4, 2, 'Approved'),
(5, 5, 3, 'Pending');

INSERT INTO `contact_messages` (`message_id`, `name`, `email`, `subject`, `message`) VALUES
(1, 'Siddharth Rao', 'siddharth.rao@example.com', 'Corporate Cricket Ground Booking', 'Hello, our software engineering department would like to inquire about booking the floodlit cricket ground for a Saturday corporate friendly match.'),
(2, 'Meera Iyer', 'meera.iyer@example.com', 'Junior Badminton Coaching Timings', 'Could you please share the weekend batch timings and fee structure for student badminton memberships?');
