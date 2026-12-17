-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 11, 2026 at 01:09 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bscinema`
--

DELIMITER $$
--
-- Procedures
--
DROP PROCEDURE IF EXISTS `check_hall_free`$$
CREATE PROCEDURE `check_hall_free` (IN `p_hall` INT, IN `p_start` DATETIME, IN `p_end` DATETIME, IN `p_showing` INT, IN `p_event` INT)   BEGIN
  DECLARE busy INT DEFAULT 0;
  -- check showings
  SELECT COUNT(*) INTO busy FROM `showing`
    WHERE hall_id = p_hall
      AND (p_showing IS NULL OR showing_id <> p_showing)
      -- check for 15 minutes before and after the showing
      AND starts_at < DATE_ADD(p_end, INTERVAL 15 MINUTE)
      AND DATE_ADD(ends_at, INTERVAL 15 MINUTE) > p_start;
  IF busy = 0 THEN
  -- check events
    SELECT COUNT(*) INTO busy FROM `event`
      WHERE hall_id = p_hall
        AND (p_event IS NULL OR event_id <> p_event)
        AND event_start < DATE_ADD(p_end, INTERVAL 15 MINUTE)
        AND DATE_ADD(event_end, INTERVAL 15 MINUTE) > p_start;
  END IF;
  IF busy > 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'The hall is already booked at that time';
  END IF;
END$$

DROP PROCEDURE IF EXISTS `check_payment_plan`$$
CREATE PROCEDURE `check_payment_plan` (IN `p_invoice` INT, IN `p_payer` INT, IN `p_paid_for` INT)   BEGIN

  DECLARE invoice_plan INT DEFAULT NULL;
  DECLARE payer_plan INT DEFAULT NULL;
  DECLARE paid_for_plan INT DEFAULT NULL;

  SELECT plan_id INTO invoice_plan FROM `invoice` WHERE invoice_id = p_invoice;
  SELECT plan_id INTO payer_plan FROM `participant` WHERE participant_id = p_payer;
  SELECT plan_id INTO paid_for_plan FROM `participant` WHERE participant_id = p_paid_for;
  -- checks if the invoice and both participants belong to the same plan, and raises an error if not
  IF invoice_plan IS NULL OR payer_plan IS NULL OR paid_for_plan IS NULL
     OR invoice_plan <> payer_plan OR invoice_plan <> paid_for_plan THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Payment invoice and participants must belong to the same plan';
  END IF;
END$$

DROP PROCEDURE IF EXISTS `check_plan_seat`$$
CREATE PROCEDURE `check_plan_seat` (IN `p_seat` INT, IN `p_plan` INT, IN `p_old_seat` INT, IN `p_old_plan` INT)   BEGIN
-- hall plan belongs to, hall seat belongs to, and whether the seat is already taken for this showing or event
  DECLARE expected_hall INT DEFAULT NULL;
  DECLARE actual_hall INT DEFAULT NULL;
  DECLARE taken INT DEFAULT 0;
  -- check what hall the showing or event, that the plan belongs to, is in, and what hall the seat belongs to
  SELECT COALESCE(s.hall_id, e.hall_id) INTO expected_hall
    FROM `plan` p
    LEFT JOIN `showing` s ON s.showing_id = p.showing_id
    LEFT JOIN `event` e ON e.event_id = p.event_id
    WHERE p.plan_id = p_plan;

  SELECT hall_id INTO actual_hall FROM `seat` WHERE seat_id = p_seat;
  -- check if the seat belongs to the same hall as the plan
  IF expected_hall IS NULL OR actual_hall IS NULL OR expected_hall <> actual_hall THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Seat does not belong to the plan hall';
  END IF;

  SELECT COUNT(*) INTO taken
    FROM `plan_seat` ps
    JOIN `plan` other ON other.plan_id = ps.plan_id
    JOIN `plan` mine ON mine.plan_id = p_plan
    -- check if the seat is already taken by another plan for the same showing or event
    WHERE ps.seat_id = p_seat
    -- ignore the old seat and plan if this is an update
      AND (p_old_seat IS NULL OR ps.seat_id <> p_old_seat OR ps.plan_id <> p_old_plan)
      -- ignore the current plan
      AND other.plan_id <> p_plan
      -- only check plans that are open or confirmed
      AND other.status IN ('open','confirmed')
      AND mine.status IN ('open','confirmed')
      AND ((other.showing_id IS NOT NULL AND other.showing_id = mine.showing_id)
        OR (other.event_id IS NOT NULL AND other.event_id = mine.event_id));

  IF taken > 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'The seat is already reserved for this showing or event';
  END IF;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `cast`
--

DROP TABLE IF EXISTS `cast`;
CREATE TABLE IF NOT EXISTS `cast` (
  `cast_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`cast_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cast`
--

INSERT INTO `cast` (`cast_id`, `first_name`, `last_name`) VALUES
(1, 'Austin', 'Abrams'),
(2, 'Paul Walter', 'Hauser'),
(3, 'Zach', 'Cregger'),
(4, 'Tom', 'Cruise'),
(5, 'Alejandro G.', 'Iñárritu');

-- --------------------------------------------------------

--
-- Table structure for table `cast_film`
--

DROP TABLE IF EXISTS `cast_film`;
CREATE TABLE IF NOT EXISTS `cast_film` (
  `cast_id` int NOT NULL,
  `film_id` int NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`cast_id`,`film_id`),
  KEY `film_id` (`film_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cast_film`
--

INSERT INTO `cast_film` (`cast_id`, `film_id`, `role`) VALUES
(1, 5, 'Actor'),
(2, 5, 'Actor'),
(3, 5, 'Director'),
(4, 1, 'Actor'),
(5, 1, 'Director');

-- --------------------------------------------------------

--
-- Table structure for table `company_info`
--

DROP TABLE IF EXISTS `company_info`;
CREATE TABLE IF NOT EXISTS `company_info` (
  `company_info_id` int NOT NULL AUTO_INCREMENT,
  `heading` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`company_info_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_info`
--

INSERT INTO `company_info` (`company_info_id`, `heading`, `body_text`) VALUES
(1, 'A cinema for you and your friends', 'BSCinema is built for going together. The best part of a night at the cinema is the people you go with, so booking for them should not be a chore. Pick a film, share one link and everyone pays their own part.\n\nWe also think a good night is more than two hours in the dark. That is why we work with restaurants, bars and activities nearby, so you can have dinner before, drinks after, or an escape room to get everyone in the mood. Our three halls range from a big screen for blockbusters to a cosy room with sofa seats for smaller groups.');

-- --------------------------------------------------------

--
-- Table structure for table `contact_info`
--

DROP TABLE IF EXISTS `contact_info`;
CREATE TABLE IF NOT EXISTS `contact_info` (
  `contact_info_id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`contact_info_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_info`
--

INSERT INTO `contact_info` (`contact_info_id`, `email`, `phone`, `address`) VALUES
(1, 'hello@bscinema.dk', '+45 12 34 56 78', 'Storegade 1, 6700 Esbjerg');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

DROP TABLE IF EXISTS `event`;
CREATE TABLE IF NOT EXISTS `event` (
  `event_id` int NOT NULL AUTO_INCREMENT,
  `hall_id` int NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_start` datetime NOT NULL,
  `event_end` datetime NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upcoming',
  `includes_desc` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_price` int NOT NULL,
  `min_attend` int NOT NULL,
  `max_attend` int NOT NULL,
  PRIMARY KEY (`event_id`),
  KEY `hall_id` (`hall_id`)
) ;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`event_id`, `hall_id`, `title`, `description`, `picture_1`, `picture_2`, `event_start`, `event_end`, `status`, `includes_desc`, `base_price`, `min_attend`, `max_attend`) VALUES
(1, 3, 'Quiz night', 'Bring your team for a quiz night on the big screen, with questions about film, series and games.', 'assets/media/quiz-night-1.jpg', 'assets/media/quiz-night-2.jpg', '2026-11-06 19:30:00', '2026-11-06 22:00:00', 'upcoming', 'Quiz sheets and one free drink per person', 85, 4, 96),
(2, 3, 'Horror marathon', 'Ready for the thrill of your life? Two horror films back to back, with a break in the middle. Best watched together.', 'assets/media/horror-marathon-1.jpg', 'assets/media/horror-marathon-2.jpg', '2027-11-01 19:00:00', '2027-11-01 23:30:00', 'upcoming', 'Popcorn to share', 120, 2, 96);

--
-- Triggers `event`
--
DROP TRIGGER IF EXISTS `trg_event_before_insert`;
DELIMITER $$
CREATE TRIGGER `trg_event_before_insert` BEFORE INSERT ON `event` FOR EACH ROW BEGIN
  CALL `check_hall_free`(NEW.hall_id, NEW.event_start, NEW.event_end, NULL, NULL);
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_event_before_update`;
DELIMITER $$
CREATE TRIGGER `trg_event_before_update` BEFORE UPDATE ON `event` FOR EACH ROW BEGIN
-- ignore showing id
  CALL `check_hall_free`(NEW.hall_id, NEW.event_start, NEW.event_end, NULL, OLD.event_id);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `event_timeline`
--

DROP TABLE IF EXISTS `event_timeline`;
CREATE TABLE IF NOT EXISTS `event_timeline` (
  `event_timeline_id` int NOT NULL AUTO_INCREMENT,
  `event_id` int NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time_offset` int NOT NULL COMMENT 'minutes relative to event start; negative = before start, positive = after start',
  PRIMARY KEY (`event_timeline_id`),
  KEY `event_id` (`event_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_timeline`
--

INSERT INTO `event_timeline` (`event_timeline_id`, `event_id`, `title`, `description`, `time_offset`) VALUES
(1, 1, 'Doors open', 'Find your team and your seats', -30),
(2, 1, 'Quiz starts', 'The first round begins', 0),
(3, 1, 'Winners announced', 'Prizes for the top teams', 15),
(4, 2, 'Doors open', 'Grab your popcorn and your seats', -30),
(5, 2, 'First film starts', 'The marathon begins', 0);

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
CREATE TABLE IF NOT EXISTS `faq` (
  `faq_id` int NOT NULL AUTO_INCREMENT,
  `company_info_id` int NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`faq_id`),
  KEY `company_info_id` (`company_info_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`faq_id`, `company_info_id`, `title`, `text`) VALUES
(1, 1, 'Do I have to pay now?', 'No. You reserve the seats and invite your friends, and everyone pays their own part before the deadline.'),
(2, 1, 'What if not everyone pays?', 'The organiser can go ahead with the people who have paid, or cancel the plan. Seats are released for the people who did not pay.'),
(3, 1, 'Do I get my money back?', 'Yes. If a plan is cancelled, everyone who paid is refunded automatically.'),
(4, 1, 'What do you use my data for?', 'We only use your booking history for personal offers if you have said yes to it, and you can turn it off in your profile.');

-- --------------------------------------------------------

--
-- Table structure for table `film`
--

DROP TABLE IF EXISTS `film`;
CREATE TABLE IF NOT EXISTS `film` (
  `film_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `trailer_url` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `length_mins` int NOT NULL,
  `age_rating` int NOT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `premiere` date DEFAULT NULL,
  PRIMARY KEY (`film_id`)
) ;

--
-- Dumping data for table `film`
--

INSERT INTO `film` (`film_id`, `title`, `description`, `trailer_url`, `poster`, `length_mins`, `age_rating`, `rating`, `premiere`) VALUES
(1, 'Digger', 'A darkly comic drama from director Alejandro G. Iñárritu, in cinemas from 1 October.', 'https://www.youtube.com/embed/JFqnE4GMYNg?si=vi0EYVrQRH8XgU0r', 'assets/media/digger.jpg', 118, 15, 4.1, '2026-10-01'),
(2, 'Street Fighter', 'The legendary fighting game comes to the big screen, with fighters from around the world in one tournament.', 'https://www.youtube.com/embed/U6sbm1OaJb8?si=Cd-EJgjVdmNC18Bx', 'assets/media/street-fighter.jpg', 125, 15, 3.9, '2026-10-16'),
(3, 'Verity', 'Based on the international bestselling novel. A thriller where nothing is what it seems.', 'https://www.youtube.com/embed/xdPMKhjMSFs?si=Zy3I69BlTQfHBE66', 'assets/media/verity.jpg', 108, 15, 4.0, '2026-10-02'),
(4, 'Avengers: Doomsday', 'The Avengers face their most dangerous enemy yet in this big action adventure.', 'https://www.youtube.com/embed/irVNGjRFZGk?si=kaXXVIj7fs43lDUz', 'assets/media/avengers-doomsday.jpg', 140, 11, 4.4, '2026-10-09'),
(5, 'Resident Evil', 'When a deadly virus escapes containment, Raccoon City descends into chaos. A group of survivors must fight their way through the nightmare while uncovering the dark secrets of the Umbrella Corporation.', 'https://www.youtube.com/embed/mNd1gb19A-c?si=Zqq2pnU8C4YWr0vr', 'assets/media/resident-evil.jpg', 93, 15, 4.5, '2026-09-17'),
(6, 'Spider-Man: Brand New Day', 'Spider-Man returns for a brand new chapter, with new friends, new enemies and a lot at stake.', 'https://www.youtube.com/embed/62bIsvRcPv0?si=1kjcrE3cYs3D6GbL', 'assets/media/spider-man.jpg', 135, 11, 4.3, '2026-10-09'),
(8, 'testfilm', 'testinggg', 'https://www.youtube.com/watch?v=p1nUvvz5r2M', 'ac.jpg', 90, 15, 5.0, '2026-11-20'),
(9, 'testfilm2', 'testfilm2', 'https://www.youtube.com/watch?v=p1nUvvz5r2M', 'ac.jpg', 40, 3, 3.0, '2026-11-26'),
(11, 'test111', 'test111', 'https://www.youtube.com/watch?v=p1nUvvz5r2M', 'ac.jpg', 22, 2, 2.0, '2026-11-27');

-- --------------------------------------------------------

--
-- Table structure for table `film_genre`
--

DROP TABLE IF EXISTS `film_genre`;
CREATE TABLE IF NOT EXISTS `film_genre` (
  `film_id` int NOT NULL,
  `genre_id` int NOT NULL,
  PRIMARY KEY (`film_id`,`genre_id`),
  KEY `genre_id` (`genre_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `film_genre`
--

INSERT INTO `film_genre` (`film_id`, `genre_id`) VALUES
(1, 3),
(1, 5),
(2, 4),
(3, 3),
(3, 5),
(4, 2),
(4, 4),
(4, 7),
(5, 1),
(5, 2),
(5, 3),
(6, 2),
(6, 4),
(6, 7),
(7, 4),
(8, 4),
(9, 6),
(9, 7),
(10, 7),
(11, 4),
(11, 6),
(11, 7),
(12, 7),
(12, 10);

-- --------------------------------------------------------

--
-- Table structure for table `genre`
--

DROP TABLE IF EXISTS `genre`;
CREATE TABLE IF NOT EXISTS `genre` (
  `genre_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`genre_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genre`
--

INSERT INTO `genre` (`genre_id`, `name`) VALUES
(1, 'Horror'),
(2, 'Science fiction'),
(3, 'Thriller'),
(4, 'Action'),
(5, 'Drama'),
(6, 'Comedy'),
(7, 'Adventure'),
(8, 'ypee'),
(9, 'hell yea'),
(10, 'hell yeaaaa'),
(13, 'hey');

-- --------------------------------------------------------

--
-- Table structure for table `hall`
--

DROP TABLE IF EXISTS `hall`;
CREATE TABLE IF NOT EXISTS `hall` (
  `hall_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`hall_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hall`
--

INSERT INTO `hall` (`hall_id`, `name`, `description`, `photo`) VALUES
(1, 'Storsalen', 'Our biggest screen, made for blockbusters and big groups.', 'storsalen.jpg'),
(2, 'Hyggesalen', 'A small hall with sofa-style seats, ideal for 2 to 6 friends.', 'hyggesalen.jpg'),
(3, 'Premieresalen', 'Used for events and special screenings.', 'premieresalen.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

DROP TABLE IF EXISTS `invoice`;
CREATE TABLE IF NOT EXISTS `invoice` (
  `invoice_id` int NOT NULL AUTO_INCREMENT,
  `plan_id` int NOT NULL,
  `invoice_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `participant_id` int NOT NULL,
  PRIMARY KEY (`invoice_id`),
  UNIQUE KEY `invoice_number` (`invoice_number`),
  UNIQUE KEY `uq_invoice_participant_plan` (`plan_id`,`participant_id`),
  KEY `fk_invoice_participant` (`participant_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`invoice_id`, `plan_id`, `invoice_number`, `total`, `participant_id`) VALUES
(1, 1, 'INV-2026-0001', 300.00, 0),
(2, 2, 'INV-2026-0002', 1240.00, 0),
(3, 3, 'INV-2026-0003', 130.00, 0),
(4, 4, 'INV-2026-0004', 340.00, 0),
(5, 16, 'INV-AD40BA6C8BEB', 49.40, 34),
(6, 17, 'INV-F4FCB1D7DE2E', 291.80, 35),
(7, 21, 'INV-8B8688F9603D', 307.00, 39),
(8, 18, 'INV-FE473997FF24', 49.40, 36),
(9, 20, 'INV-5BB70113AC9C', 49.40, 38),
(10, 22, 'INV-88551A0E2E43', 57.00, 40),
(11, 23, 'INV-32559615A748', 54.50, 41),
(12, 25, 'INV-CE0B7179DD65', 49.40, 43),
(13, 27, 'INV-2D6E000ED4FB', 291.80, 45),
(14, 26, 'INV-97ED9FFFC53C', 57.00, 44),
(15, 32, 'INV-BAE675A94F1D', 57.00, 52),
(16, 34, 'INV-D4557DF8C2D3', 199.40, 57),
(17, 45, 'INV-DBE6DC0BFA50', 120.00, 68),
(18, 46, 'INV-2E64288A6285', 71.25, 69),
(19, 47, 'INV-7FAFA08104B8', 57.00, 71),
(20, 47, 'INV-6BBEA8B4DB77', 57.00, 70),
(21, 48, 'INV-58A4A769058A', 41.80, 72),
(22, 48, 'INV-248AAC493F1D', 41.80, 73);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_lines`
--

DROP TABLE IF EXISTS `invoice_lines`;
CREATE TABLE IF NOT EXISTS `invoice_lines` (
  `invoice_lines_id` int NOT NULL AUTO_INCREMENT,
  `invoice_id` int NOT NULL,
  `description` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(8,2) NOT NULL,
  PRIMARY KEY (`invoice_lines_id`),
  KEY `invoice_id` (`invoice_id`)
) ENGINE=MyISAM AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_lines`
--

INSERT INTO `invoice_lines` (`invoice_lines_id`, `invoice_id`, `description`, `quantity`, `unit_price`) VALUES
(1, 1, 'Cinema ticket, Resident Evil', 5, 75.00),
(2, 1, 'Group discount, 4 or more (20%)', 1, -75.00),
(3, 2, 'Cinema ticket, Hyggesalen', 4, 75.00),
(4, 2, 'Group discount, 4 or more (20%)', 1, -60.00),
(5, 2, 'Restaurant Flammen package', 4, 250.00),
(6, 3, 'Cinema ticket, Storsalen', 2, 65.00),
(7, 4, 'Quiz night', 4, 85.00),
(8, 5, 'Cinema ticket', 1, 65.00),
(9, 5, 'Group discount (5 people)', 1, -13.00),
(10, 5, 'Membership discount', 1, -2.60),
(11, 6, 'Cinema ticket', 1, 55.00),
(12, 6, 'Group discount (6 people)', 1, -11.00),
(13, 6, 'Membership discount', 1, -2.20),
(14, 6, 'Restaurant Flammen', 1, 250.00),
(15, 7, 'Cinema ticket', 1, 75.00),
(16, 7, 'Group discount (6 people)', 1, -15.00),
(17, 7, 'Membership discount', 1, -3.00),
(18, 7, 'Restaurant Flammen', 1, 250.00),
(19, 8, 'Cinema ticket', 1, 65.00),
(20, 8, 'Group discount (5 people)', 1, -13.00),
(21, 8, 'Membership discount', 1, -2.60),
(22, 9, 'Cinema ticket', 1, 65.00),
(23, 9, 'Group discount (6 people)', 1, -13.00),
(24, 9, 'Membership discount', 1, -2.60),
(25, 10, 'Cinema ticket', 1, 75.00),
(26, 10, 'Group discount (6 people)', 1, -15.00),
(27, 10, 'Membership discount', 1, -3.00),
(28, 11, 'Cinema ticket', 1, 75.00),
(29, 11, 'Group discount (4 people)', 1, -15.00),
(30, 11, 'Membership discount', 1, -3.00),
(31, 11, 'Offer discount', 1, -2.50),
(32, 12, 'Cinema ticket', 1, 65.00),
(33, 12, 'Group discount (4 people)', 1, -13.00),
(34, 12, 'Membership discount', 1, -2.60),
(35, 13, 'Cinema ticket', 1, 55.00),
(36, 13, 'Group discount (6 people)', 1, -11.00),
(37, 13, 'Membership discount', 1, -2.20),
(38, 13, 'Restaurant Flammen', 1, 250.00),
(39, 14, 'Cinema ticket', 1, 75.00),
(40, 14, 'Group discount (6 people)', 1, -15.00),
(41, 14, 'Membership discount', 1, -3.00),
(42, 15, 'Cinema ticket', 1, 75.00),
(43, 15, 'Group discount (5 people)', 1, -15.00),
(44, 15, 'Membership discount', 1, -3.00),
(45, 16, 'Cinema ticket', 1, 65.00),
(46, 16, 'Group discount (4 people)', 1, -13.00),
(47, 16, 'Membership discount', 1, -2.60),
(48, 16, 'Vinbar Sigma', 1, 150.00),
(49, 17, 'Horror marathon', 1, 120.00),
(50, 18, 'Cinema ticket', 1, 75.00),
(51, 18, 'Membership discount', 1, -3.75),
(52, 19, 'Cinema ticket', 1, 75.00),
(53, 19, 'Group discount (4 people)', 1, -15.00),
(54, 19, 'Membership discount', 1, -3.00),
(55, 20, 'Cinema ticket', 1, 75.00),
(56, 20, 'Group discount (4 people)', 1, -15.00),
(57, 20, 'Membership discount', 1, -3.00),
(58, 21, 'Cinema ticket', 1, 55.00),
(59, 21, 'Group discount (4 people)', 1, -11.00),
(60, 21, 'Membership discount', 1, -2.20),
(61, 22, 'Cinema ticket', 1, 55.00),
(62, 22, 'Group discount (4 people)', 1, -11.00),
(63, 22, 'Membership discount', 1, -2.20);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
CREATE TABLE IF NOT EXISTS `news` (
  `news_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime NOT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  PRIMARY KEY (`news_id`)
) ;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`news_id`, `title`, `body`, `image`, `published_at`, `status`) VALUES
(1, 'Quiz night is back', 'Grab your team for the first quiz night of the season in Premieresalen. Book for the whole group and everyone pays their own part.', 'assets/media/news1.jpg', '2026-11-02 23:50:45', 'published'),
(2, 'New partner: Escapezone', 'You can now start your evening in an escape room before the movie. Add the Escapezone package to your plan when you book.', 'assets/media/news2.jpg', '2026-10-29 23:50:45', 'published'),
(3, 'Group deal extended', 'Book for 4 or more and get 20% off. The group deal now runs all year.', 'assets/media/news3.jpg', '2026-10-23 23:50:45', 'published'),
(4, 'Halloween plans', 'We are planning something spooky for the end of the month. More news soon.', NULL, '2026-11-09 23:50:45', 'draft');

-- --------------------------------------------------------

--
-- Table structure for table `offer`
--

DROP TABLE IF EXISTS `offer`;
CREATE TABLE IF NOT EXISTS `offer` (
  `offer_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(8,2) DEFAULT NULL COMMENT 'empty for gifts',
  `valid_from` datetime NOT NULL,
  `valid_till` datetime NOT NULL,
  `min_people` int DEFAULT NULL,
  `required_user_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `min_points` int DEFAULT NULL,
  `req_member` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`offer_id`)
) ;

--
-- Dumping data for table `offer`
--

INSERT INTO `offer` (`offer_id`, `title`, `description`, `discount_type`, `discount_value`, `valid_from`, `valid_till`, `min_people`, `required_user_type`, `min_points`, `req_member`) VALUES
(1, 'Group discount, 3 or more', '15% off for groups of 3 or more.', 'percent', 15.00, '2026-10-05 23:43:37', '2027-11-04 23:43:37', 3, NULL, NULL, 0),
(2, 'Group discount, 4 or more', '20% off for groups of 4 or more.', 'percent', 20.00, '2026-10-05 23:43:37', '2027-11-04 23:43:37', 4, NULL, NULL, 0),
(3, 'Member price', '5 kr. off every ticket for members.', 'fixed', 5.00, '2026-10-05 23:43:37', '2027-11-04 23:43:37', NULL, NULL, NULL, 1),
(4, 'Student discount', '10 kr. off per ticket. Show your student card at the cinema.', 'fixed', 10.00, '2026-10-05 23:43:37', '2027-11-04 23:43:37', NULL, 'student', NULL, 0),
(5, 'Bring 4 friends', 'You usually book for 4. Bring 4 friends and get 20% off.', 'percent', 20.00, '2026-10-05 23:43:37', '2027-01-03 23:43:37', 5, 'youth', NULL, 0),
(6, 'Free popcorn to share', 'A free popcorn to share on your next booking.', 'gift', NULL, '2026-10-05 23:43:37', '2027-11-04 23:43:37', NULL, NULL, 300, 1),
(7, '200 kr. discount', 'Save 200 kr. on your next booking!', 'fixed', 200.00, '2026-11-08 19:40:15', '2026-12-08 19:40:15', NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `opening_hours`
--

DROP TABLE IF EXISTS `opening_hours`;
CREATE TABLE IF NOT EXISTS `opening_hours` (
  `opening_hours_id` int NOT NULL AUTO_INCREMENT,
  `days` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `opens` time DEFAULT NULL,
  `closes` time DEFAULT NULL,
  `is_closed` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`opening_hours_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `opening_hours`
--

INSERT INTO `opening_hours` (`opening_hours_id`, `days`, `opens`, `closes`, `is_closed`) VALUES
(1, 'Tue to Thu', '10:00:00', '22:00:00', 0),
(2, 'Fri to Sun', '10:00:00', '23:30:00', 0),
(4, 'Cristmas and new years', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `package`
--

DROP TABLE IF EXISTS `package`;
CREATE TABLE IF NOT EXISTS `package` (
  `package_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `base_price` int NOT NULL,
  `min_movie_start` time NOT NULL,
  `max_movie_start` time NOT NULL,
  `min_attend` int NOT NULL,
  `max_attend` int NOT NULL,
  `includes_desc` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`package_id`)
) ;

--
-- Dumping data for table `package`
--

INSERT INTO `package` (`package_id`, `title`, `description`, `picture_1`, `picture_2`, `address`, `status`, `base_price`, `min_movie_start`, `max_movie_start`, `min_attend`, `max_attend`, `includes_desc`) VALUES
(1, 'Escapezone', 'Want to set the mood before a scary or dramatic movie? Bring your friends to a spooky escape room before the movie, where you have to work together to get out alive!', 'assets/media/escapezone-1.jpg', 'assets/media/escapezone-2.jpg', 'Escape Zone Esbjerg, Storegade 12, Esbjerg', 'active', 300, '18:00:00', '23:59:59', 6, 10, '1 cinema ticket and a 60 minute private escape room session'),
(2, 'Restaurant Flammen', 'Enjoy an evening with both cinema and tasty food. A reserved table at Restaurant Flammen near the cinema, before the movie, at a discounted price.', 'assets/media/flammen-1.jpg', 'assets/media/flammen-2.jpg', 'Restaurant Flammen, Kongensgade 8, Esbjerg', 'active', 250, '00:00:00', '19:00:00', 4, 12, '1 cinema ticket, 1 free drink and 1 free main course'),
(3, 'Vinbar Sigma', 'Why should the fun end when the movie does? Continue with wine and cocktails after the movie ends, alongside your friends.', 'assets/media/sigma-1.jpg', 'assets/media/sigma-2.jpg', 'Vinbar Sigma, Torvegade 5, Esbjerg', 'active', 150, '12:00:00', '23:59:59', 2, 12, '1 cinema ticket and 2 free drinks');

-- --------------------------------------------------------

--
-- Table structure for table `package_timeline`
--

DROP TABLE IF EXISTS `package_timeline`;
CREATE TABLE IF NOT EXISTS `package_timeline` (
  `package_timeline_id` int NOT NULL AUTO_INCREMENT,
  `package_id` int NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time_offset` int NOT NULL COMMENT 'minutes; negative = before film start, positive = after film end',
  PRIMARY KEY (`package_timeline_id`),
  KEY `package_id` (`package_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `package_timeline`
--

INSERT INTO `package_timeline` (`package_timeline_id`, `package_id`, `title`, `description`, `time_offset`) VALUES
(1, 1, 'Escape room', '60 minute private session', -90),
(2, 1, 'Walk to the cinema', 'About 10 minutes', -30),
(3, 1, 'Movie starts', 'Your film begins', 0),
(4, 2, 'Dinner', 'Reserved table with a main course and a drink', -120),
(5, 2, 'Walk to the cinema', 'About 5 minutes', -20),
(6, 2, 'Movie starts', 'Your film begins', 0),
(7, 3, 'Movie starts', 'Your film begins', 0),
(8, 3, 'Walk to Vinbar Sigma', 'About 5 minutes', 15),
(9, 3, 'Drinks', 'Two free drinks each', 30);

-- --------------------------------------------------------

--
-- Table structure for table `participant`
--

DROP TABLE IF EXISTS `participant`;
CREATE TABLE IF NOT EXISTS `participant` (
  `participant_id` int NOT NULL AUTO_INCREMENT,
  `plan_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `first_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`participant_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_participant_plan` (`plan_id`)
) ENGINE=MyISAM AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `participant`
--

INSERT INTO `participant` (`participant_id`, `plan_id`, `user_id`, `first_name`, `email`) VALUES
(1, 1, 2, 'Benjamin', 'benjamin@example.com'),
(2, 1, 3, 'Cecilie', 'cecilie@example.com'),
(3, 1, 4, 'Dennis', 'dennis@example.com'),
(4, 1, NULL, 'Elon', 'elon@example.com'),
(5, 2, 5, 'Sofie', 'sofie@example.com'),
(6, 2, 6, 'Mads', 'mads@example.com'),
(7, 2, NULL, 'Anna', 'anna@example.com'),
(8, 2, NULL, 'Jonas', 'jonas@example.com'),
(9, 3, 3, 'Cecilie', 'cecilie@example.com'),
(10, 3, 6, 'Mads', 'mads@example.com'),
(11, 4, 4, 'Dennis', 'dennis@example.com'),
(12, 5, 2, 'Benjamin', 'benjamin@example.com'),
(13, 5, 2, 'Benjamin Holm', 'benjamin@example.com'),
(14, 6, 2, 'Benjamin', 'benjamin@example.com'),
(15, 6, 2, 'Benjamin Holm', 'benjamin@example.com'),
(16, 7, 2, 'Benjamin', 'benjamin@example.com'),
(17, 7, 2, 'Benjamin Holm', 'benjamin@example.com'),
(18, 8, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(19, 8, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(20, 9, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(21, 9, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(22, 10, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(23, 10, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(24, 11, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(25, 11, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(26, 12, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(27, 12, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(28, 13, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(29, 13, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(30, 14, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(31, 15, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(32, 15, NULL, 'Lukas', 'benj5102@easv365.dk'),
(33, 15, NULL, 'max', 'hihi@gmail.com'),
(34, 16, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(35, 17, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(36, 18, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(37, 19, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(38, 20, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(39, 21, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(40, 22, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(41, 23, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(42, 24, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(43, 25, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(44, 26, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(45, 27, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(46, 28, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(47, 29, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(48, 30, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(49, 30, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(50, 31, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(51, 31, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(52, 32, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(53, 32, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(54, 32, NULL, 'anders', 'jeiner@email.com'),
(55, 33, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(56, 33, 7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com'),
(57, 34, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(58, 35, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(59, 36, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(60, 37, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(61, 38, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(62, 39, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(63, 40, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(64, 41, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(65, 42, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(66, 43, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(67, 44, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(68, 45, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(69, 46, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(70, 47, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(71, 47, NULL, 'anders', 'heinystickman@gmail.com'),
(72, 48, 7, 'Benjamin', 'benjasteckmetz@gmail.com'),
(73, 48, NULL, 'jon', 'heinystickman@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
CREATE TABLE IF NOT EXISTS `payment` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `invoice_id` int NOT NULL,
  `payer_id` int NOT NULL,
  `paid_for_id` int NOT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `method` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int NOT NULL,
  `paid_at` datetime DEFAULT NULL,
  `stripe_payment_intent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`payment_id`),
  KEY `invoice_id` (`invoice_id`),
  KEY `payer_id` (`payer_id`),
  KEY `idx_payment_paid_for` (`paid_for_id`)
) ;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `invoice_id`, `payer_id`, `paid_for_id`, `status`, `method`, `amount`, `paid_at`, `stripe_payment_intent_id`) VALUES
(1, 1, 1, 1, 'refunded', 'MobilePay', 60, '2026-11-04 21:20:08', NULL),
(2, 1, 2, 2, 'refunded', 'Card', 60, '2026-11-04 21:50:08', NULL),
(3, 1, 3, 3, 'refunded', 'MobilePay', 60, '2026-11-04 22:20:08', NULL),
(4, 2, 5, 5, 'paid', 'MobilePay', 310, '2026-11-03 07:50:08', NULL),
(5, 2, 5, 6, 'paid', 'MobilePay', 310, '2026-11-03 07:50:08', NULL),
(6, 2, 7, 7, 'paid', 'Card', 310, '2026-11-03 17:50:08', NULL),
(7, 2, 8, 8, 'paid', 'Apple Pay', 310, '2026-11-03 21:50:08', NULL),
(8, 3, 9, 9, 'refunded', 'MobilePay', 65, '2026-11-01 23:50:08', NULL),
(9, 3, 10, 10, 'refunded', 'Card', 65, '2026-11-01 23:50:08', NULL),
(10, 4, 11, 11, 'refunded', 'MobilePay', 85, '2026-11-04 19:50:08', NULL),
(11, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UkmKA2Syi9n7QWS1v6jPXhs'),
(12, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UkmL72Syi9n7QWS1OTimlpE'),
(13, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksDq2Syi9n7QWS0H3s4hqQ'),
(14, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksDv2Syi9n7QWS0Ir6lAUf'),
(15, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksGt2Syi9n7QWS0IsWgdME'),
(16, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksHE2Syi9n7QWS1wGSM50b'),
(17, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksIv2Syi9n7QWS0DPa6RTd'),
(18, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksJw2Syi9n7QWS0arv72YS'),
(19, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksKR2Syi9n7QWS1idbLAkn'),
(20, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksKW2Syi9n7QWS0nT1WLRt'),
(21, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksL72Syi9n7QWS0eLFAUGR'),
(22, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksLX2Syi9n7QWS1cjy6MLi'),
(23, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksM22Syi9n7QWS0CzUv83m'),
(24, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksMA2Syi9n7QWS0CIQcqVB'),
(25, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksMN2Syi9n7QWS0PL6Zr79'),
(26, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksNI2Syi9n7QWS0O91rY9e'),
(27, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksNM2Syi9n7QWS1peaRLYM'),
(28, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksOK2Syi9n7QWS1ot0Xg3Q'),
(29, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksOZ2Syi9n7QWS0kwdvjeN'),
(30, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksPl2Syi9n7QWS1lUlnFkk'),
(31, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksQ12Syi9n7QWS1beASSwN'),
(32, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksQ82Syi9n7QWS1YzfTuDR'),
(33, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksRI2Syi9n7QWS1WEkFufU'),
(34, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksRc2Syi9n7QWS0J56JQBp'),
(35, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksS92Syi9n7QWS1E6fTODo'),
(36, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksT82Syi9n7QWS1NN5YhyJ'),
(37, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksTP2Syi9n7QWS1IHGWCwt'),
(38, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksTn2Syi9n7QWS1QeAFk1r'),
(39, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksTw2Syi9n7QWS1VXxMmbz'),
(40, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksVs2Syi9n7QWS0HoqNQrW'),
(41, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UksW02Syi9n7QWS1754953W'),
(42, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3Ukse52Syi9n7QWS0oPhtiif'),
(43, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UkseQ2Syi9n7QWS0c7DvZsh'),
(44, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3UkseY2Syi9n7QWS1zuEqqTy'),
(45, 20, 70, 70, 'pending', 'card', 5700, NULL, 'pi_3Uksnq2Syi9n7QWS1LiPjLZ6'),
(46, 18, 69, 69, 'pending', 'card', 7125, NULL, 'pi_3Ukso62Syi9n7QWS03aF5Bjo'),
(47, 18, 69, 69, 'pending', 'card', 7125, NULL, 'pi_3Uksoo2Syi9n7QWS1gwLij2I'),
(48, 18, 69, 69, 'pending', 'card', 7125, NULL, 'pi_3UkspF2Syi9n7QWS0mTOM4k5'),
(49, 18, 69, 69, 'pending', 'card', 7125, NULL, 'pi_3UkspP2Syi9n7QWS0kPvpS3z'),
(50, 18, 69, 69, 'pending', 'card', 7125, NULL, 'pi_3Uksr02Syi9n7QWS1Joj3znw'),
(51, 18, 69, 69, 'pending', 'card', 7125, NULL, 'pi_3Ul4pZ2Syi9n7QWS1i7u09or'),
(52, 18, 69, 69, 'pending', 'card', 7125, NULL, 'pi_3Ul4pr2Syi9n7QWS1dkCIyh6'),
(53, 21, 72, 72, 'paid', 'card', 4180, '2026-12-10 13:05:41', 'pi_3Ul61f2Syi9n7QWS01wiQFxF'),
(54, 22, 72, 73, 'pending', 'card', 4180, NULL, 'pi_3Ul67I2Syi9n7QWS0GIKpvcT');

--
-- Triggers `payment`
--
DROP TRIGGER IF EXISTS `trg_payment_before_insert`;
DELIMITER $$
CREATE TRIGGER `trg_payment_before_insert` BEFORE INSERT ON `payment` FOR EACH ROW BEGIN
  CALL `check_payment_plan`(NEW.invoice_id, NEW.payer_id, NEW.paid_for_id);
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_payment_before_update`;
DELIMITER $$
CREATE TRIGGER `trg_payment_before_update` BEFORE UPDATE ON `payment` FOR EACH ROW BEGIN
  CALL `check_payment_plan`(NEW.invoice_id, NEW.payer_id, NEW.paid_for_id);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `plan`
--

DROP TABLE IF EXISTS `plan`;
CREATE TABLE IF NOT EXISTS `plan` (
  `plan_id` int NOT NULL AUTO_INCREMENT,
  `organiser_id` int NOT NULL,
  `showing_id` int DEFAULT NULL,
  `event_id` int DEFAULT NULL,
  `offer_id` int DEFAULT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `total_price` int NOT NULL,
  `invite_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `deadline` datetime NOT NULL,
  `confirmed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`plan_id`),
  UNIQUE KEY `invite_code` (`invite_code`),
  KEY `organiser_id` (`organiser_id`),
  KEY `event_id` (`event_id`),
  KEY `offer_id` (`offer_id`),
  KEY `idx_plan_showing` (`showing_id`)
) ;

--
-- Dumping data for table `plan`
--

INSERT INTO `plan` (`plan_id`, `organiser_id`, `showing_id`, `event_id`, `offer_id`, `status`, `total_price`, `invite_code`, `created_at`, `deadline`, `confirmed_at`) VALUES
(1, 2, 12, NULL, 2, 'expired', 300, 'x7k2p9', '2026-11-04 20:44:33', '2026-11-06 01:44:33', NULL),
(2, 5, 23, NULL, 2, 'confirmed', 1240, 'm3q8r1', '2026-11-02 23:44:33', '2026-11-05 23:44:33', '2026-11-03 23:44:33'),
(3, 3, 28, NULL, NULL, 'cancelled', 130, 'b5t6w2', '2026-10-31 23:44:33', '2026-11-03 23:44:33', NULL),
(4, 4, NULL, 1, NULL, 'expired', 340, 'k9d4z7', '2026-11-04 18:44:33', '2026-11-06 05:44:33', NULL),
(5, 2, 41, NULL, 7, 'expired', 4700, '8706926C9F', '2026-11-09 16:27:53', '2026-11-10 13:26:44', NULL),
(8, 7, 41, NULL, 7, 'expired', 26000, 'DA11A6FC93', '2026-11-09 16:43:22', '2026-11-10 13:31:10', NULL),
(9, 7, 41, NULL, 7, 'expired', 16575, 'F41BC1995A', '2026-11-09 16:52:05', '2026-11-10 13:33:39', NULL),
(10, 7, 41, NULL, 7, 'expired', 13000, '81ACA40650', '2026-11-09 16:55:42', '2026-11-10 13:34:41', NULL),
(11, 7, 41, NULL, 7, 'expired', 31200, '17F2F0BF22', '2026-11-09 16:57:27', '2026-11-10 13:35:11', NULL),
(12, 7, 41, NULL, 7, 'expired', 26000, 'B6AF07A55A', '2026-11-09 17:01:29', '2026-11-10 13:36:21', NULL),
(13, 7, 41, NULL, 7, 'expired', 26000, '39DB39E993', '2026-11-09 17:04:29', '2026-11-10 13:37:12', NULL),
(14, 7, 41, NULL, 7, 'expired', 52000, 'F9B9574438', '2026-11-09 17:09:28', '2026-11-10 13:38:38', NULL),
(15, 7, 41, NULL, 7, 'expired', 36400, 'D374963C58', '2026-11-09 17:15:53', '2026-11-10 13:40:28', NULL),
(16, 7, 41, NULL, 7, 'expired', 24700, '467533B1FD', '2026-11-10 03:10:13', '2026-11-10 16:30:26', NULL),
(17, 7, 72, NULL, NULL, 'expired', 25080, 'F2204024DB', '2026-11-11 13:16:42', '2026-11-14 11:50:12', NULL),
(18, 7, 55, NULL, NULL, 'expired', 24700, 'F6A53A97F8', '2026-11-11 17:06:33', '2026-11-12 13:37:47', NULL),
(19, 7, NULL, 2, NULL, 'expired', 24000, '77A0B1E82F', '2026-11-11 17:07:34', '2026-11-25 07:45:44', NULL),
(20, 7, 48, NULL, NULL, 'expired', 29640, 'DB36A95A82', '2026-11-11 18:37:36', '2026-11-11 20:55:40', NULL),
(21, 7, 68, NULL, NULL, 'expired', 34200, '39DC618E66', '2026-11-11 18:52:09', '2026-11-13 20:39:24', NULL),
(22, 7, 68, NULL, NULL, 'expired', 34200, '319280A068', '2026-11-11 18:53:01', '2026-11-13 20:39:39', NULL),
(23, 7, 64, NULL, 4, 'expired', 21800, 'AC2DCF52BD', '2026-11-13 10:21:44', '2026-11-13 16:46:45', NULL),
(24, 7, 99, NULL, NULL, 'expired', 24700, '7E776C744A', '2026-11-20 12:27:48', '2026-11-21 10:20:16', NULL),
(25, 7, 97, NULL, NULL, 'expired', 19760, '4B6B875D21', '2026-11-20 12:34:14', '2026-11-20 18:07:29', NULL),
(26, 7, 102, NULL, NULL, 'expired', 34200, '07FA741DE1', '2026-11-20 12:49:32', '2026-11-21 10:37:11', NULL),
(27, 7, 98, NULL, NULL, 'expired', 25080, 'AAFACC06A4', '2026-11-20 12:50:37', '2026-11-21 08:18:16', NULL),
(28, 7, 154, NULL, NULL, 'expired', 28500, '918B7F3FE9', '2026-12-08 04:57:20', '2026-12-09 08:22:08', NULL),
(29, 7, 154, NULL, NULL, 'expired', 28500, 'CD012E69FF', '2026-12-08 04:59:33', '2026-12-09 08:22:46', NULL),
(30, 7, 154, NULL, NULL, 'expired', 28500, '5EAF24373F', '2026-12-08 05:04:49', '2026-12-09 08:24:17', NULL),
(31, 7, 154, NULL, NULL, 'expired', 28500, '79953C8D1D', '2026-12-08 05:05:15', '2026-12-09 08:24:24', NULL),
(32, 7, 154, NULL, NULL, 'expired', 28500, 'BC2C4BCD4F', '2026-12-08 05:32:59', '2026-12-09 08:32:20', NULL),
(33, 7, 151, NULL, NULL, 'expired', 19760, '1741F080B5', '2026-12-08 12:38:56', '2026-12-09 10:23:27', NULL),
(34, 7, 144, NULL, NULL, 'expired', 19760, '4632BB5461', '2026-12-08 12:43:07', '2026-12-08 17:16:29', NULL),
(35, 7, 148, NULL, NULL, 'expired', 34580, 'EE0E20FA81', '2026-12-08 16:54:46', '2026-12-08 17:00:00', NULL),
(42, 7, NULL, 2, NULL, 'open', 24000, '49D2E3A261', '2026-12-08 23:44:13', '2027-07-31 00:40:37', NULL),
(43, 7, NULL, 2, NULL, 'open', 24000, 'C719014CE5', '2026-12-08 23:58:26', '2027-07-31 00:44:41', NULL),
(44, 7, NULL, 2, NULL, 'open', 24000, '933572FB63', '2026-12-08 23:58:31', '2027-07-31 00:44:42', NULL),
(45, 7, NULL, 2, NULL, 'open', 36000, '8384536376', '2026-12-09 00:01:40', '2027-07-31 00:45:36', NULL),
(46, 7, 173, NULL, NULL, 'open', 7125, '5ABFC81205', '2026-12-09 00:04:00', '2026-12-11 17:14:34', NULL),
(47, 7, 154, NULL, NULL, 'expired', 22800, '7E477C6FAA', '2026-12-09 14:00:58', '2026-12-09 17:49:27', NULL),
(48, 7, 169, NULL, NULL, 'open', 16720, 'FA37F67BA3', '2026-12-10 13:00:37', '2026-12-12 01:29:17', NULL);

--
-- Triggers `plan`
--
DROP TRIGGER IF EXISTS `trg_plan_after_insert`;
DELIMITER $$
CREATE TRIGGER `trg_plan_after_insert` AFTER INSERT ON `plan` FOR EACH ROW BEGIN
-- insert the organiser as a participant in the plan, using their first name and email from the user table
  INSERT INTO `participant` (plan_id, user_id, first_name, email)
    SELECT NEW.plan_id, u.user_id, SUBSTRING_INDEX(u.name, ' ', 1), u.email
    FROM `user` u WHERE u.user_id = NEW.organiser_id;
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_plan_after_update`;
DELIMITER $$
CREATE TRIGGER `trg_plan_after_update` AFTER UPDATE ON `plan` FOR EACH ROW BEGIN
-- check if the plan status has changed to cancelled or expired
  IF NEW.status IN ('cancelled','expired') AND OLD.status NOT IN ('cancelled','expired') THEN
    UPDATE `payment` 
      SET status = 'refunded'
        WHERE status = 'paid'
        -- subquery to find all participants in the plan, and only refund payments for those participants
          AND paid_for_id IN (SELECT participant_id FROM `participant` WHERE plan_id = NEW.plan_id);
    -- subquery to find all participants in the plan, and only refund tickets for those participants
    UPDATE `ticket` SET status = 'refunded'
      WHERE status = 'issued'
        AND participant_id IN (SELECT participant_id FROM `participant` WHERE plan_id = NEW.plan_id);
    -- release the seats and package, and make the personal offer usable again
    DELETE FROM `plan_seat` WHERE plan_id = NEW.plan_id;
    UPDATE `plans_package` SET status = 'released' WHERE plan_id = NEW.plan_id;
    IF NEW.offer_id IS NOT NULL THEN
      UPDATE `user_offer` SET is_redeemed = 0, redeemed_at = NULL
        WHERE user_id = NEW.organiser_id AND offer_id = NEW.offer_id;
    END IF;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `plans_package`
--

DROP TABLE IF EXISTS `plans_package`;
CREATE TABLE IF NOT EXISTS `plans_package` (
  `plan_id` int NOT NULL,
  `package_id` int NOT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'held',
  `price` int NOT NULL COMMENT 'price per person when the package was added',
  PRIMARY KEY (`plan_id`,`package_id`),
  KEY `package_id` (`package_id`)
) ;

--
-- Dumping data for table `plans_package`
--

INSERT INTO `plans_package` (`plan_id`, `package_id`, `status`, `price`) VALUES
(2, 2, 'confirmed', 250),
(17, 2, 'released', 25000),
(21, 2, 'released', 25000),
(27, 2, 'released', 25000),
(34, 3, 'released', 15000),
(33, 3, 'released', 15000),
(35, 1, 'released', 30000);

-- --------------------------------------------------------

--
-- Stand-in structure for view `plan_details`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `plan_details`;
CREATE TABLE IF NOT EXISTS `plan_details` (
`created_at` datetime
,`deadline` datetime
,`ends_at` datetime
,`hall_name` varchar(30)
,`invite_code` varchar(20)
,`offer_id` int
,`organiser_id` int
,`paid_count` bigint
,`plan_id` int
,`seat_count` bigint
,`starts_at` datetime
,`status` varchar(10)
,`title` varchar(100)
,`total_price` int
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `plan_packages`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `plan_packages`;
CREATE TABLE IF NOT EXISTS `plan_packages` (
`address` varchar(150)
,`base_price` int
,`description` varchar(255)
,`includes_desc` varchar(255)
,`package_id` int
,`plan_id` int
,`title` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `plan_price_lines`
--

DROP TABLE IF EXISTS `plan_price_lines`;
CREATE TABLE IF NOT EXISTS `plan_price_lines` (
  `price_line_id` int NOT NULL AUTO_INCREMENT,
  `plan_id` int NOT NULL,
  `description` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` decimal(8,2) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`price_line_id`),
  KEY `plan_id` (`plan_id`)
) ENGINE=MyISAM AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plan_price_lines`
--

INSERT INTO `plan_price_lines` (`price_line_id`, `plan_id`, `description`, `unit_price`, `sort_order`) VALUES
(1, 16, 'Cinema ticket', 65.00, 0),
(2, 16, 'Group discount (5 people)', -13.00, 1),
(3, 16, 'Membership discount', -2.60, 2),
(4, 17, 'Cinema ticket', 55.00, 0),
(5, 17, 'Group discount (6 people)', -11.00, 1),
(6, 17, 'Membership discount', -2.20, 2),
(7, 18, 'Cinema ticket', 65.00, 0),
(8, 18, 'Group discount (5 people)', -13.00, 1),
(9, 18, 'Membership discount', -2.60, 2),
(10, 19, 'Horror marathon', 120.00, 0),
(11, 20, 'Cinema ticket', 65.00, 0),
(12, 20, 'Group discount (6 people)', -13.00, 1),
(13, 20, 'Membership discount', -2.60, 2),
(14, 21, 'Cinema ticket', 75.00, 0),
(15, 21, 'Group discount (6 people)', -15.00, 1),
(16, 21, 'Membership discount', -3.00, 2),
(17, 22, 'Cinema ticket', 75.00, 0),
(18, 22, 'Group discount (6 people)', -15.00, 1),
(19, 22, 'Membership discount', -3.00, 2),
(20, 23, 'Cinema ticket', 75.00, 0),
(21, 23, 'Group discount (4 people)', -15.00, 1),
(22, 23, 'Membership discount', -3.00, 2),
(23, 23, 'Offer discount', -2.50, 3),
(24, 24, 'Cinema ticket', 65.00, 0),
(25, 24, 'Group discount (5 people)', -13.00, 1),
(26, 24, 'Membership discount', -2.60, 2),
(27, 25, 'Cinema ticket', 65.00, 0),
(28, 25, 'Group discount (4 people)', -13.00, 1),
(29, 25, 'Membership discount', -2.60, 2),
(30, 26, 'Cinema ticket', 75.00, 0),
(31, 26, 'Group discount (6 people)', -15.00, 1),
(32, 26, 'Membership discount', -3.00, 2),
(33, 27, 'Cinema ticket', 55.00, 0),
(34, 27, 'Group discount (6 people)', -11.00, 1),
(35, 27, 'Membership discount', -2.20, 2),
(36, 30, 'Cinema ticket', 75.00, 0),
(37, 30, 'Group discount (5 people)', -15.00, 1),
(38, 30, 'Membership discount', -3.00, 2),
(39, 31, 'Cinema ticket', 75.00, 0),
(40, 31, 'Group discount (5 people)', -15.00, 1),
(41, 31, 'Membership discount', -3.00, 2),
(42, 32, 'Cinema ticket', 75.00, 0),
(43, 32, 'Group discount (5 people)', -15.00, 1),
(44, 32, 'Membership discount', -3.00, 2),
(45, 33, 'Cinema ticket', 65.00, 0),
(46, 33, 'Group discount (4 people)', -13.00, 1),
(47, 33, 'Membership discount', -2.60, 2),
(48, 34, 'Cinema ticket', 65.00, 0),
(49, 34, 'Group discount (4 people)', -13.00, 1),
(50, 34, 'Membership discount', -2.60, 2),
(51, 35, 'Cinema ticket', 65.00, 0),
(52, 35, 'Group discount (7 people)', -13.00, 1),
(53, 35, 'Membership discount', -2.60, 2),
(54, 36, 'Horror marathon', 120.00, 0),
(55, 37, 'Horror marathon', 120.00, 0),
(56, 38, 'Horror marathon', 120.00, 0),
(57, 39, 'Horror marathon', 120.00, 0),
(58, 40, 'Horror marathon', 120.00, 0),
(59, 41, 'Horror marathon', 120.00, 0),
(60, 42, 'Horror marathon', 120.00, 0),
(61, 43, 'Horror marathon', 120.00, 0),
(62, 44, 'Horror marathon', 120.00, 0),
(63, 45, 'Horror marathon', 120.00, 0),
(64, 46, 'Cinema ticket', 75.00, 0),
(65, 46, 'Membership discount', -3.75, 1),
(66, 47, 'Cinema ticket', 75.00, 0),
(67, 47, 'Group discount (4 people)', -15.00, 1),
(68, 47, 'Membership discount', -3.00, 2),
(69, 48, 'Cinema ticket', 55.00, 0),
(70, 48, 'Group discount (4 people)', -11.00, 1),
(71, 48, 'Membership discount', -2.20, 2);

-- --------------------------------------------------------

--
-- Table structure for table `plan_seat`
--

DROP TABLE IF EXISTS `plan_seat`;
CREATE TABLE IF NOT EXISTS `plan_seat` (
  `seat_id` int NOT NULL,
  `plan_id` int NOT NULL,
  PRIMARY KEY (`seat_id`,`plan_id`),
  KEY `plan_id` (`plan_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plan_seat`
--

INSERT INTO `plan_seat` (`seat_id`, `plan_id`) VALUES
(1, 48),
(2, 48),
(3, 48),
(4, 48),
(6, 6),
(6, 7),
(7, 6),
(7, 7),
(8, 6),
(8, 7),
(9, 6),
(9, 7),
(10, 6),
(10, 7),
(221, 46),
(272, 2),
(273, 2),
(274, 2),
(275, 2),
(317, 43),
(318, 43),
(319, 44),
(320, 44),
(337, 45),
(338, 45),
(339, 45);

--
-- Triggers `plan_seat`
--
DROP TRIGGER IF EXISTS `trg_plan_seat_before_insert`;
DELIMITER $$
CREATE TRIGGER `trg_plan_seat_before_insert` BEFORE INSERT ON `plan_seat` FOR EACH ROW BEGIN
  CALL `check_plan_seat`(NEW.seat_id, NEW.plan_id, NULL, NULL);
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_plan_seat_before_update`;
DELIMITER $$
CREATE TRIGGER `trg_plan_seat_before_update` BEFORE UPDATE ON `plan_seat` FOR EACH ROW BEGIN
  CALL `check_plan_seat`(NEW.seat_id, NEW.plan_id, OLD.seat_id, OLD.plan_id);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `seat`
--

DROP TABLE IF EXISTS `seat`;
CREATE TABLE IF NOT EXISTS `seat` (
  `seat_id` int NOT NULL AUTO_INCREMENT,
  `row_num` int NOT NULL,
  `seat_number` int NOT NULL,
  `hall_id` int NOT NULL,
  PRIMARY KEY (`seat_id`),
  UNIQUE KEY `uq_seat_position` (`hall_id`,`row_num`,`seat_number`)
) ENGINE=MyISAM AUTO_INCREMENT=413 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seat`
--

INSERT INTO `seat` (`seat_id`, `row_num`, `seat_number`, `hall_id`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 1),
(3, 1, 3, 1),
(4, 1, 4, 1),
(5, 1, 5, 1),
(6, 1, 6, 1),
(7, 1, 7, 1),
(8, 1, 8, 1),
(9, 1, 9, 1),
(10, 1, 10, 1),
(11, 1, 11, 1),
(12, 1, 12, 1),
(13, 1, 13, 1),
(14, 1, 14, 1),
(15, 1, 15, 1),
(16, 1, 16, 1),
(17, 1, 17, 1),
(18, 1, 18, 1),
(19, 1, 19, 1),
(20, 1, 20, 1),
(21, 2, 1, 1),
(22, 2, 2, 1),
(23, 2, 3, 1),
(24, 2, 4, 1),
(25, 2, 5, 1),
(26, 2, 6, 1),
(27, 2, 7, 1),
(28, 2, 8, 1),
(29, 2, 9, 1),
(30, 2, 10, 1),
(31, 2, 11, 1),
(32, 2, 12, 1),
(33, 2, 13, 1),
(34, 2, 14, 1),
(35, 2, 15, 1),
(36, 2, 16, 1),
(37, 2, 17, 1),
(38, 2, 18, 1),
(39, 2, 19, 1),
(40, 2, 20, 1),
(41, 3, 1, 1),
(42, 3, 2, 1),
(43, 3, 3, 1),
(44, 3, 4, 1),
(45, 3, 5, 1),
(46, 3, 6, 1),
(47, 3, 7, 1),
(48, 3, 8, 1),
(49, 3, 9, 1),
(50, 3, 10, 1),
(51, 3, 11, 1),
(52, 3, 12, 1),
(53, 3, 13, 1),
(54, 3, 14, 1),
(55, 3, 15, 1),
(56, 3, 16, 1),
(57, 3, 17, 1),
(58, 3, 18, 1),
(59, 3, 19, 1),
(60, 3, 20, 1),
(61, 4, 1, 1),
(62, 4, 2, 1),
(63, 4, 3, 1),
(64, 4, 4, 1),
(65, 4, 5, 1),
(66, 4, 6, 1),
(67, 4, 7, 1),
(68, 4, 8, 1),
(69, 4, 9, 1),
(70, 4, 10, 1),
(71, 4, 11, 1),
(72, 4, 12, 1),
(73, 4, 13, 1),
(74, 4, 14, 1),
(75, 4, 15, 1),
(76, 4, 16, 1),
(77, 4, 17, 1),
(78, 4, 18, 1),
(79, 4, 19, 1),
(80, 4, 20, 1),
(81, 5, 1, 1),
(82, 5, 2, 1),
(83, 5, 3, 1),
(84, 5, 4, 1),
(85, 5, 5, 1),
(86, 5, 6, 1),
(87, 5, 7, 1),
(88, 5, 8, 1),
(89, 5, 9, 1),
(90, 5, 10, 1),
(91, 5, 11, 1),
(92, 5, 12, 1),
(93, 5, 13, 1),
(94, 5, 14, 1),
(95, 5, 15, 1),
(96, 5, 16, 1),
(97, 5, 17, 1),
(98, 5, 18, 1),
(99, 5, 19, 1),
(100, 5, 20, 1),
(101, 6, 1, 1),
(102, 6, 2, 1),
(103, 6, 3, 1),
(104, 6, 4, 1),
(105, 6, 5, 1),
(106, 6, 6, 1),
(107, 6, 7, 1),
(108, 6, 8, 1),
(109, 6, 9, 1),
(110, 6, 10, 1),
(111, 6, 11, 1),
(112, 6, 12, 1),
(113, 6, 13, 1),
(114, 6, 14, 1),
(115, 6, 15, 1),
(116, 6, 16, 1),
(117, 6, 17, 1),
(118, 6, 18, 1),
(119, 6, 19, 1),
(120, 6, 20, 1),
(121, 7, 1, 1),
(122, 7, 2, 1),
(123, 7, 3, 1),
(124, 7, 4, 1),
(125, 7, 5, 1),
(126, 7, 6, 1),
(127, 7, 7, 1),
(128, 7, 8, 1),
(129, 7, 9, 1),
(130, 7, 10, 1),
(131, 7, 11, 1),
(132, 7, 12, 1),
(133, 7, 13, 1),
(134, 7, 14, 1),
(135, 7, 15, 1),
(136, 7, 16, 1),
(137, 7, 17, 1),
(138, 7, 18, 1),
(139, 7, 19, 1),
(140, 7, 20, 1),
(141, 8, 1, 1),
(142, 8, 2, 1),
(143, 8, 3, 1),
(144, 8, 4, 1),
(145, 8, 5, 1),
(146, 8, 6, 1),
(147, 8, 7, 1),
(148, 8, 8, 1),
(149, 8, 9, 1),
(150, 8, 10, 1),
(151, 8, 11, 1),
(152, 8, 12, 1),
(153, 8, 13, 1),
(154, 8, 14, 1),
(155, 8, 15, 1),
(156, 8, 16, 1),
(157, 8, 17, 1),
(158, 8, 18, 1),
(159, 8, 19, 1),
(160, 8, 20, 1),
(161, 9, 1, 1),
(162, 9, 2, 1),
(163, 9, 3, 1),
(164, 9, 4, 1),
(165, 9, 5, 1),
(166, 9, 6, 1),
(167, 9, 7, 1),
(168, 9, 8, 1),
(169, 9, 9, 1),
(170, 9, 10, 1),
(171, 9, 11, 1),
(172, 9, 12, 1),
(173, 9, 13, 1),
(174, 9, 14, 1),
(175, 9, 15, 1),
(176, 9, 16, 1),
(177, 9, 17, 1),
(178, 9, 18, 1),
(179, 9, 19, 1),
(180, 9, 20, 1),
(181, 10, 1, 1),
(182, 10, 2, 1),
(183, 10, 3, 1),
(184, 10, 4, 1),
(185, 10, 5, 1),
(186, 10, 6, 1),
(187, 10, 7, 1),
(188, 10, 8, 1),
(189, 10, 9, 1),
(190, 10, 10, 1),
(191, 10, 11, 1),
(192, 10, 12, 1),
(193, 10, 13, 1),
(194, 10, 14, 1),
(195, 10, 15, 1),
(196, 10, 16, 1),
(197, 10, 17, 1),
(198, 10, 18, 1),
(199, 10, 19, 1),
(200, 10, 20, 1),
(201, 11, 1, 1),
(202, 11, 2, 1),
(203, 11, 3, 1),
(204, 11, 4, 1),
(205, 11, 5, 1),
(206, 11, 6, 1),
(207, 11, 7, 1),
(208, 11, 8, 1),
(209, 11, 9, 1),
(210, 11, 10, 1),
(211, 11, 11, 1),
(212, 11, 12, 1),
(213, 11, 13, 1),
(214, 11, 14, 1),
(215, 11, 15, 1),
(216, 11, 16, 1),
(217, 11, 17, 1),
(218, 11, 18, 1),
(219, 11, 19, 1),
(220, 11, 20, 1),
(221, 1, 1, 2),
(222, 1, 2, 2),
(223, 1, 3, 2),
(224, 1, 4, 2),
(225, 1, 5, 2),
(226, 1, 6, 2),
(227, 1, 7, 2),
(228, 1, 8, 2),
(229, 1, 9, 2),
(230, 1, 10, 2),
(231, 1, 11, 2),
(232, 1, 12, 2),
(233, 2, 1, 2),
(234, 2, 2, 2),
(235, 2, 3, 2),
(236, 2, 4, 2),
(237, 2, 5, 2),
(238, 2, 6, 2),
(239, 2, 7, 2),
(240, 2, 8, 2),
(241, 2, 9, 2),
(242, 2, 10, 2),
(243, 2, 11, 2),
(244, 2, 12, 2),
(245, 3, 1, 2),
(246, 3, 2, 2),
(247, 3, 3, 2),
(248, 3, 4, 2),
(249, 3, 5, 2),
(250, 3, 6, 2),
(251, 3, 7, 2),
(252, 3, 8, 2),
(253, 3, 9, 2),
(254, 3, 10, 2),
(255, 3, 11, 2),
(256, 3, 12, 2),
(257, 4, 1, 2),
(258, 4, 2, 2),
(259, 4, 3, 2),
(260, 4, 4, 2),
(261, 4, 5, 2),
(262, 4, 6, 2),
(263, 4, 7, 2),
(264, 4, 8, 2),
(265, 4, 9, 2),
(266, 4, 10, 2),
(267, 4, 11, 2),
(268, 4, 12, 2),
(269, 5, 1, 2),
(270, 5, 2, 2),
(271, 5, 3, 2),
(272, 5, 4, 2),
(273, 5, 5, 2),
(274, 5, 6, 2),
(275, 5, 7, 2),
(276, 5, 8, 2),
(277, 5, 9, 2),
(278, 5, 10, 2),
(279, 5, 11, 2),
(280, 5, 12, 2),
(281, 6, 1, 2),
(282, 6, 2, 2),
(283, 6, 3, 2),
(284, 6, 4, 2),
(285, 6, 5, 2),
(286, 6, 6, 2),
(287, 6, 7, 2),
(288, 6, 8, 2),
(289, 6, 9, 2),
(290, 6, 10, 2),
(291, 6, 11, 2),
(292, 6, 12, 2),
(293, 7, 1, 2),
(294, 7, 2, 2),
(295, 7, 3, 2),
(296, 7, 4, 2),
(297, 7, 5, 2),
(298, 7, 6, 2),
(299, 7, 7, 2),
(300, 7, 8, 2),
(301, 7, 9, 2),
(302, 7, 10, 2),
(303, 7, 11, 2),
(304, 7, 12, 2),
(305, 8, 1, 2),
(306, 8, 2, 2),
(307, 8, 3, 2),
(308, 8, 4, 2),
(309, 8, 5, 2),
(310, 8, 6, 2),
(311, 8, 7, 2),
(312, 8, 8, 2),
(313, 8, 9, 2),
(314, 8, 10, 2),
(315, 8, 11, 2),
(316, 8, 12, 2),
(317, 1, 1, 3),
(318, 1, 2, 3),
(319, 1, 3, 3),
(320, 1, 4, 3),
(321, 1, 5, 3),
(322, 1, 6, 3),
(323, 1, 7, 3),
(324, 1, 8, 3),
(325, 1, 9, 3),
(326, 1, 10, 3),
(327, 1, 11, 3),
(328, 1, 12, 3),
(329, 2, 1, 3),
(330, 2, 2, 3),
(331, 2, 3, 3),
(332, 2, 4, 3),
(333, 2, 5, 3),
(334, 2, 6, 3),
(335, 2, 7, 3),
(336, 2, 8, 3),
(337, 2, 9, 3),
(338, 2, 10, 3),
(339, 2, 11, 3),
(340, 2, 12, 3),
(341, 3, 1, 3),
(342, 3, 2, 3),
(343, 3, 3, 3),
(344, 3, 4, 3),
(345, 3, 5, 3),
(346, 3, 6, 3),
(347, 3, 7, 3),
(348, 3, 8, 3),
(349, 3, 9, 3),
(350, 3, 10, 3),
(351, 3, 11, 3),
(352, 3, 12, 3),
(353, 4, 1, 3),
(354, 4, 2, 3),
(355, 4, 3, 3),
(356, 4, 4, 3),
(357, 4, 5, 3),
(358, 4, 6, 3),
(359, 4, 7, 3),
(360, 4, 8, 3),
(361, 4, 9, 3),
(362, 4, 10, 3),
(363, 4, 11, 3),
(364, 4, 12, 3),
(365, 5, 1, 3),
(366, 5, 2, 3),
(367, 5, 3, 3),
(368, 5, 4, 3),
(369, 5, 5, 3),
(370, 5, 6, 3),
(371, 5, 7, 3),
(372, 5, 8, 3),
(373, 5, 9, 3),
(374, 5, 10, 3),
(375, 5, 11, 3),
(376, 5, 12, 3),
(377, 6, 1, 3),
(378, 6, 2, 3),
(379, 6, 3, 3),
(380, 6, 4, 3),
(381, 6, 5, 3),
(382, 6, 6, 3),
(383, 6, 7, 3),
(384, 6, 8, 3),
(385, 6, 9, 3),
(386, 6, 10, 3),
(387, 6, 11, 3),
(388, 6, 12, 3),
(389, 7, 1, 3),
(390, 7, 2, 3),
(391, 7, 3, 3),
(392, 7, 4, 3),
(393, 7, 5, 3),
(394, 7, 6, 3),
(395, 7, 7, 3),
(396, 7, 8, 3),
(397, 7, 9, 3),
(398, 7, 10, 3),
(399, 7, 11, 3),
(400, 7, 12, 3),
(401, 8, 1, 3),
(402, 8, 2, 3),
(403, 8, 3, 3),
(404, 8, 4, 3),
(405, 8, 5, 3),
(406, 8, 6, 3),
(407, 8, 7, 3),
(408, 8, 8, 3),
(409, 8, 9, 3),
(410, 8, 10, 3),
(411, 8, 11, 3),
(412, 8, 12, 3);

-- --------------------------------------------------------

--
-- Table structure for table `showing`
--

DROP TABLE IF EXISTS `showing`;
CREATE TABLE IF NOT EXISTS `showing` (
  `showing_id` int NOT NULL AUTO_INCREMENT,
  `film_id` int NOT NULL,
  `hall_id` int NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `base_price` decimal(8,2) NOT NULL,
  PRIMARY KEY (`showing_id`),
  KEY `hall_id` (`hall_id`),
  KEY `idx_showing_starts_at` (`starts_at`),
  KEY `idx_showing_film_starts` (`film_id`,`starts_at`)
) ;

--
-- Dumping data for table `showing`
--

INSERT INTO `showing` (`showing_id`, `film_id`, `hall_id`, `starts_at`, `ends_at`, `base_price`) VALUES
(1, 1, 1, '2026-11-04 16:30:00', '2026-11-04 18:28:00', 55.00),
(2, 3, 1, '2026-11-04 19:30:00', '2026-11-04 21:18:00', 65.00),
(3, 5, 1, '2026-11-04 22:15:00', '2026-11-04 23:48:00', 65.00),
(4, 2, 2, '2026-11-04 17:00:00', '2026-11-04 19:05:00', 75.00),
(5, 4, 2, '2026-11-04 19:45:00', '2026-11-04 22:05:00', 75.00),
(6, 6, 3, '2026-11-04 18:00:00', '2026-11-04 20:15:00', 65.00),
(7, 1, 3, '2026-11-04 20:45:00', '2026-11-04 22:43:00', 65.00),
(8, 2, 1, '2026-11-05 16:30:00', '2026-11-05 18:35:00', 55.00),
(9, 4, 1, '2026-11-05 19:30:00', '2026-11-05 21:50:00', 65.00),
(10, 6, 1, '2026-11-05 22:15:00', '2026-11-06 00:30:00', 65.00),
(11, 3, 2, '2026-11-05 17:00:00', '2026-11-05 18:48:00', 75.00),
(12, 5, 2, '2026-11-05 19:45:00', '2026-11-05 21:18:00', 75.00),
(13, 1, 3, '2026-11-05 18:00:00', '2026-11-05 19:58:00', 65.00),
(14, 2, 3, '2026-11-05 20:45:00', '2026-11-05 22:50:00', 65.00),
(15, 3, 1, '2026-11-06 16:30:00', '2026-11-06 18:18:00', 55.00),
(16, 5, 1, '2026-11-06 19:30:00', '2026-11-06 21:03:00', 65.00),
(17, 1, 1, '2026-11-06 22:15:00', '2026-11-07 00:13:00', 65.00),
(18, 4, 2, '2026-11-06 17:00:00', '2026-11-06 19:20:00', 75.00),
(19, 6, 2, '2026-11-06 19:45:00', '2026-11-06 22:00:00', 75.00),
(20, 4, 1, '2026-11-07 16:30:00', '2026-11-07 18:50:00', 55.00),
(21, 6, 1, '2026-11-07 19:30:00', '2026-11-07 21:45:00', 65.00),
(22, 2, 1, '2026-11-07 22:15:00', '2026-11-08 00:20:00', 65.00),
(23, 5, 2, '2026-11-07 17:00:00', '2026-11-07 18:33:00', 75.00),
(24, 1, 2, '2026-11-07 19:45:00', '2026-11-07 21:43:00', 75.00),
(25, 3, 3, '2026-11-07 18:00:00', '2026-11-07 19:48:00', 65.00),
(26, 4, 3, '2026-11-07 20:45:00', '2026-11-07 23:05:00', 65.00),
(27, 5, 1, '2026-11-08 16:30:00', '2026-11-08 18:03:00', 55.00),
(28, 1, 1, '2026-11-08 19:30:00', '2026-11-08 21:28:00', 65.00),
(29, 3, 1, '2026-11-08 22:15:00', '2026-11-09 00:03:00', 65.00),
(30, 6, 2, '2026-11-08 17:00:00', '2026-11-08 19:15:00', 75.00),
(31, 2, 2, '2026-11-08 19:45:00', '2026-11-08 21:50:00', 75.00),
(32, 4, 3, '2026-11-08 18:00:00', '2026-11-08 20:20:00', 65.00),
(33, 5, 3, '2026-11-08 20:45:00', '2026-11-08 22:18:00', 65.00),
(34, 6, 1, '2026-11-09 16:30:00', '2026-11-09 18:45:00', 55.00),
(35, 2, 1, '2026-11-09 19:30:00', '2026-11-09 21:35:00', 65.00),
(36, 4, 1, '2026-11-09 22:15:00', '2026-11-10 00:35:00', 65.00),
(37, 1, 2, '2026-11-09 17:00:00', '2026-11-09 18:58:00', 75.00),
(38, 3, 2, '2026-11-09 19:45:00', '2026-11-09 21:33:00', 75.00),
(39, 1, 1, '2026-11-10 16:30:00', '2026-11-10 18:28:00', 55.00),
(40, 3, 1, '2026-11-10 19:30:00', '2026-11-10 21:18:00', 65.00),
(41, 5, 1, '2026-11-10 22:15:00', '2026-11-10 23:48:00', 65.00),
(42, 2, 2, '2026-11-10 17:00:00', '2026-11-10 19:05:00', 75.00),
(43, 4, 2, '2026-11-10 19:45:00', '2026-11-10 22:05:00', 75.00),
(44, 6, 3, '2026-11-10 18:00:00', '2026-11-10 20:15:00', 65.00),
(45, 1, 3, '2026-11-10 20:45:00', '2026-11-10 22:43:00', 65.00),
(46, 1, 1, '2026-11-11 16:30:00', '2026-11-11 18:28:00', 55.00),
(47, 3, 1, '2026-11-11 19:30:00', '2026-11-11 21:18:00', 65.00),
(48, 5, 1, '2026-11-11 22:15:00', '2026-11-11 23:48:00', 65.00),
(49, 2, 2, '2026-11-11 17:00:00', '2026-11-11 19:05:00', 75.00),
(50, 4, 2, '2026-11-11 19:45:00', '2026-11-11 22:05:00', 75.00),
(51, 6, 3, '2026-11-11 18:00:00', '2026-11-11 20:15:00', 65.00),
(52, 1, 3, '2026-11-11 20:45:00', '2026-11-11 22:43:00', 65.00),
(53, 2, 1, '2026-11-12 16:30:00', '2026-11-12 18:35:00', 55.00),
(54, 4, 1, '2026-11-12 19:30:00', '2026-11-12 21:50:00', 65.00),
(55, 6, 1, '2026-11-12 22:15:00', '2026-11-13 00:30:00', 65.00),
(56, 3, 2, '2026-11-12 17:00:00', '2026-11-12 18:48:00', 75.00),
(57, 5, 2, '2026-11-12 19:45:00', '2026-11-12 21:18:00', 75.00),
(58, 1, 3, '2026-11-12 18:00:00', '2026-11-12 19:58:00', 65.00),
(59, 2, 3, '2026-11-12 20:45:00', '2026-11-12 22:50:00', 65.00),
(60, 3, 1, '2026-11-13 16:30:00', '2026-11-13 18:18:00', 55.00),
(61, 5, 1, '2026-11-13 19:30:00', '2026-11-13 21:03:00', 65.00),
(62, 1, 1, '2026-11-13 22:15:00', '2026-11-14 00:13:00', 65.00),
(63, 4, 2, '2026-11-13 17:00:00', '2026-11-13 19:20:00', 75.00),
(64, 6, 2, '2026-11-13 19:45:00', '2026-11-13 22:00:00', 75.00),
(65, 4, 1, '2026-11-14 16:30:00', '2026-11-14 18:50:00', 55.00),
(66, 6, 1, '2026-11-14 19:30:00', '2026-11-14 21:45:00', 65.00),
(67, 2, 1, '2026-11-14 22:15:00', '2026-11-15 00:20:00', 65.00),
(68, 5, 2, '2026-11-14 17:00:00', '2026-11-14 18:33:00', 75.00),
(69, 1, 2, '2026-11-14 19:45:00', '2026-11-14 21:43:00', 75.00),
(70, 3, 3, '2026-11-14 18:00:00', '2026-11-14 19:48:00', 65.00),
(71, 4, 3, '2026-11-14 20:45:00', '2026-11-14 23:05:00', 65.00),
(72, 5, 1, '2026-11-15 16:30:00', '2026-11-15 18:03:00', 55.00),
(73, 1, 1, '2026-11-15 19:30:00', '2026-11-15 21:28:00', 65.00),
(74, 3, 1, '2026-11-15 22:15:00', '2026-11-16 00:03:00', 65.00),
(75, 6, 2, '2026-11-15 17:00:00', '2026-11-15 19:15:00', 75.00),
(76, 2, 2, '2026-11-15 19:45:00', '2026-11-15 21:50:00', 75.00),
(77, 4, 3, '2026-11-15 18:00:00', '2026-11-15 20:20:00', 65.00),
(78, 5, 3, '2026-11-15 20:45:00', '2026-11-15 22:18:00', 65.00),
(79, 6, 1, '2026-11-16 16:30:00', '2026-11-16 18:45:00', 55.00),
(80, 2, 1, '2026-11-16 19:30:00', '2026-11-16 21:35:00', 65.00),
(81, 4, 1, '2026-11-16 22:15:00', '2026-11-17 00:35:00', 65.00),
(82, 1, 2, '2026-11-16 17:00:00', '2026-11-16 18:58:00', 75.00),
(83, 3, 2, '2026-11-16 19:45:00', '2026-11-16 21:33:00', 75.00),
(84, 1, 1, '2026-11-17 16:30:00', '2026-11-17 18:28:00', 55.00),
(85, 3, 1, '2026-11-17 19:30:00', '2026-11-17 21:18:00', 65.00),
(86, 5, 1, '2026-11-17 22:15:00', '2026-11-17 23:48:00', 65.00),
(87, 2, 2, '2026-11-17 17:00:00', '2026-11-17 19:05:00', 75.00),
(88, 4, 2, '2026-11-17 19:45:00', '2026-11-17 22:05:00', 75.00),
(89, 6, 3, '2026-11-17 18:00:00', '2026-11-17 20:15:00', 65.00),
(90, 1, 3, '2026-11-17 20:45:00', '2026-11-17 22:43:00', 65.00),
(91, 1, 1, '2026-11-20 16:30:00', '2026-11-20 18:28:00', 55.00),
(92, 3, 1, '2026-11-20 19:30:00', '2026-11-20 21:18:00', 65.00),
(93, 5, 1, '2026-11-20 22:15:00', '2026-11-20 23:48:00', 65.00),
(94, 2, 2, '2026-11-20 17:00:00', '2026-11-20 19:05:00', 75.00),
(95, 4, 2, '2026-11-20 19:45:00', '2026-11-20 22:05:00', 75.00),
(96, 6, 3, '2026-11-20 18:00:00', '2026-11-20 20:15:00', 65.00),
(97, 1, 3, '2026-11-20 20:45:00', '2026-11-20 22:43:00', 65.00),
(98, 2, 1, '2026-11-21 16:30:00', '2026-11-21 18:35:00', 55.00),
(99, 4, 1, '2026-11-21 19:30:00', '2026-11-21 21:50:00', 65.00),
(100, 6, 1, '2026-11-21 22:15:00', '2026-11-22 00:30:00', 65.00),
(101, 3, 2, '2026-11-21 17:00:00', '2026-11-21 18:48:00', 75.00),
(102, 5, 2, '2026-11-21 19:45:00', '2026-11-21 21:18:00', 75.00),
(103, 1, 3, '2026-11-21 18:00:00', '2026-11-21 19:58:00', 65.00),
(104, 2, 3, '2026-11-21 20:45:00', '2026-11-21 22:50:00', 65.00),
(105, 3, 1, '2026-11-22 16:30:00', '2026-11-22 18:18:00', 55.00),
(106, 5, 1, '2026-11-22 19:30:00', '2026-11-22 21:03:00', 65.00),
(107, 1, 1, '2026-11-22 22:15:00', '2026-11-23 00:13:00', 65.00),
(108, 4, 2, '2026-11-22 17:00:00', '2026-11-22 19:20:00', 75.00),
(109, 6, 2, '2026-11-22 19:45:00', '2026-11-22 22:00:00', 75.00),
(110, 4, 1, '2026-11-23 16:30:00', '2026-11-23 18:50:00', 55.00),
(111, 6, 1, '2026-11-23 19:30:00', '2026-11-23 21:45:00', 66.00),
(112, 2, 1, '2026-11-23 22:15:00', '2026-11-24 00:20:00', 65.00),
(113, 5, 2, '2026-11-23 17:00:00', '2026-11-23 18:33:00', 75.00),
(114, 1, 2, '2026-11-23 19:45:00', '2026-11-23 21:43:00', 75.00),
(115, 3, 3, '2026-11-23 18:00:00', '2026-11-23 19:48:00', 65.00),
(116, 4, 3, '2026-11-23 20:45:00', '2026-11-23 23:05:00', 65.00),
(117, 5, 1, '2026-11-24 16:30:00', '2026-11-24 18:03:00', 54.00),
(136, 9, 3, '2026-12-01 21:22:00', '2026-12-01 22:22:00', 66.00),
(119, 3, 1, '2026-11-24 22:15:00', '2026-11-25 00:03:00', 65.00),
(120, 6, 2, '2026-11-24 17:00:00', '2026-11-24 19:15:00', 75.00),
(121, 2, 2, '2026-11-24 19:45:00', '2026-11-24 21:50:00', 75.00),
(122, 4, 3, '2026-11-24 18:00:00', '2026-11-24 20:20:00', 65.00),
(123, 5, 3, '2026-11-24 20:45:00', '2026-11-24 22:18:00', 65.00),
(124, 6, 1, '2026-11-25 16:30:00', '2026-11-25 18:45:00', 55.00),
(125, 2, 1, '2026-11-25 19:30:00', '2026-11-25 21:35:00', 65.00),
(126, 4, 1, '2026-11-25 22:15:00', '2026-11-26 00:35:00', 65.00),
(127, 1, 2, '2026-11-25 17:00:00', '2026-11-25 18:58:00', 75.00),
(128, 3, 2, '2026-11-25 19:45:00', '2026-11-25 21:33:00', 75.00),
(129, 1, 1, '2026-11-26 16:30:00', '2026-11-26 18:28:00', 55.00),
(130, 3, 1, '2026-11-26 19:30:00', '2026-11-26 21:18:00', 65.00),
(131, 5, 1, '2026-11-26 22:15:00', '2026-11-26 23:48:00', 65.00),
(132, 2, 2, '2026-11-26 17:00:00', '2026-11-26 19:05:00', 75.00),
(133, 4, 2, '2026-11-26 19:45:00', '2026-11-26 22:05:00', 75.00),
(134, 6, 3, '2026-11-26 18:00:00', '2026-11-26 20:15:00', 65.00),
(135, 1, 3, '2026-11-26 20:45:00', '2026-11-26 22:43:00', 65.00),
(137, 3, 1, '2026-12-07 19:30:00', '2026-12-07 21:18:00', 65.00),
(138, 5, 1, '2026-12-07 22:15:00', '2026-12-07 23:48:00', 65.00),
(139, 2, 2, '2026-12-07 17:00:00', '2026-12-07 19:05:00', 75.00),
(140, 4, 2, '2026-12-07 19:45:00', '2026-12-07 22:05:00', 75.00),
(141, 6, 3, '2026-12-07 18:00:00', '2026-12-07 20:15:00', 65.00),
(142, 1, 3, '2026-12-07 20:45:00', '2026-12-07 22:43:00', 65.00),
(143, 2, 1, '2026-12-08 16:30:00', '2026-12-08 18:35:00', 55.00),
(144, 4, 1, '2026-12-08 19:30:00', '2026-12-08 21:50:00', 65.00),
(145, 6, 1, '2026-12-08 22:15:00', '2026-12-09 00:30:00', 65.00),
(146, 3, 2, '2026-12-08 17:00:00', '2026-12-08 18:48:00', 75.00),
(147, 5, 2, '2026-12-08 19:45:00', '2026-12-08 21:18:00', 75.00),
(148, 1, 3, '2026-12-08 18:00:00', '2026-12-08 19:58:00', 65.00),
(149, 2, 3, '2026-12-08 20:45:00', '2026-12-08 22:50:00', 65.00),
(150, 3, 1, '2026-12-09 16:30:00', '2026-12-09 18:18:00', 55.00),
(151, 5, 1, '2026-12-09 19:30:00', '2026-12-09 21:03:00', 65.00),
(152, 1, 1, '2026-12-09 22:15:00', '2026-12-10 00:13:00', 65.00),
(153, 4, 2, '2026-12-09 17:00:00', '2026-12-09 19:20:00', 75.00),
(154, 6, 2, '2026-12-09 19:45:00', '2026-12-09 22:00:00', 75.00),
(155, 4, 1, '2026-12-10 16:30:00', '2026-12-10 18:50:00', 55.00),
(156, 6, 1, '2026-12-10 19:30:00', '2026-12-10 21:45:00', 65.00),
(157, 2, 1, '2026-12-10 22:15:00', '2026-12-11 00:20:00', 65.00),
(158, 5, 2, '2026-12-10 17:00:00', '2026-12-10 18:33:00', 75.00),
(159, 1, 2, '2026-12-10 19:45:00', '2026-12-10 21:43:00', 75.00),
(160, 3, 3, '2026-12-10 18:00:00', '2026-12-10 19:48:00', 65.00),
(161, 4, 3, '2026-12-10 20:45:00', '2026-12-10 23:05:00', 65.00),
(162, 5, 1, '2026-12-11 16:30:00', '2026-12-11 18:03:00', 55.00),
(163, 1, 1, '2026-12-11 19:30:00', '2026-12-11 21:28:00', 65.00),
(164, 3, 1, '2026-12-11 22:15:00', '2026-12-12 00:03:00', 65.00),
(165, 6, 2, '2026-12-11 17:00:00', '2026-12-11 19:15:00', 75.00),
(166, 2, 2, '2026-12-11 19:45:00', '2026-12-11 21:50:00', 75.00),
(167, 4, 3, '2026-12-11 18:00:00', '2026-12-11 20:20:00', 65.00),
(168, 5, 3, '2026-12-11 20:45:00', '2026-12-11 22:18:00', 65.00),
(169, 6, 1, '2026-12-12 16:30:00', '2026-12-12 18:45:00', 55.00),
(170, 2, 1, '2026-12-12 19:30:00', '2026-12-12 21:35:00', 65.00),
(171, 4, 1, '2026-12-12 22:15:00', '2026-12-13 00:35:00', 65.00),
(172, 1, 2, '2026-12-12 17:00:00', '2026-12-12 18:58:00', 75.00),
(173, 3, 2, '2026-12-12 19:45:00', '2026-12-12 21:33:00', 75.00),
(174, 1, 1, '2026-12-13 16:30:00', '2026-12-13 18:28:00', 55.00),
(175, 3, 1, '2026-12-13 19:30:00', '2026-12-13 21:18:00', 65.00),
(176, 5, 1, '2026-12-13 22:15:00', '2026-12-13 23:48:00', 65.00),
(177, 2, 2, '2026-12-13 17:00:00', '2026-12-13 19:05:00', 75.00),
(178, 4, 2, '2026-12-13 19:45:00', '2026-12-13 22:05:00', 75.00),
(179, 6, 3, '2026-12-13 18:00:00', '2026-12-13 20:15:00', 65.00),
(180, 1, 3, '2026-12-13 20:45:00', '2026-12-13 22:43:00', 65.00);

--
-- Triggers `showing`
--
DROP TRIGGER IF EXISTS `trg_showing_before_insert`;
DELIMITER $$
CREATE TRIGGER `trg_showing_before_insert` BEFORE INSERT ON `showing` FOR EACH ROW BEGIN
  CALL `check_hall_free`(NEW.hall_id, NEW.starts_at, NEW.ends_at, NULL, NULL);
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_showing_before_update`;
DELIMITER $$
CREATE TRIGGER `trg_showing_before_update` BEFORE UPDATE ON `showing` FOR EACH ROW BEGIN
-- ignore event id
  CALL `check_hall_free`(NEW.hall_id, NEW.starts_at, NEW.ends_at, OLD.showing_id, NULL);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `showing_summary`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `showing_summary`;
CREATE TABLE IF NOT EXISTS `showing_summary` (
`confirmed_seats` bigint
,`free_seats` bigint
,`hall_name` varchar(30)
,`held_seats` bigint
,`revenue` decimal(32,0)
,`showing_id` int
,`starts_at` datetime
,`title` varchar(50)
,`total_seats` bigint
);

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

DROP TABLE IF EXISTS `ticket`;
CREATE TABLE IF NOT EXISTS `ticket` (
  `ticket_id` int NOT NULL AUTO_INCREMENT,
  `participant_id` int NOT NULL,
  `ticket_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'issued',
  PRIMARY KEY (`ticket_id`),
  UNIQUE KEY `participant_id` (`participant_id`),
  UNIQUE KEY `ticket_code` (`ticket_code`)
) ;

--
-- Dumping data for table `ticket`
--

INSERT INTO `ticket` (`ticket_id`, `participant_id`, `ticket_code`, `status`) VALUES
(1, 1, 'BSC-7XQ1-4M2A', 'refunded'),
(2, 2, 'BSC-9KD3-1P8C', 'refunded'),
(3, 3, 'BSC-2WT6-5N7B', 'refunded'),
(4, 5, 'BSC-4HF8-3R1D', 'issued'),
(5, 6, 'BSC-6JB2-8S4E', 'issued'),
(6, 7, 'BSC-1VC5-9T3F', 'issued'),
(7, 8, 'BSC-8ZL4-2U6G', 'issued'),
(8, 9, 'BSC-3QA7-7V5H', 'refunded'),
(9, 10, 'BSC-5MN9-6W2J', 'refunded'),
(10, 11, 'BSC-0PE1-4X8K', 'refunded');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `is_member` tinyint(1) NOT NULL DEFAULT '0',
  `points` int NOT NULL DEFAULT '0',
  `birthday` date DEFAULT NULL,
  `created_at` date NOT NULL,
  `user_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `name`, `email`, `password_hash`, `role`, `is_member`, `points`, `birthday`, `created_at`, `user_type`) VALUES
(1, 'Admin', 'admin@bscinema.dk', '$2y$10$y/KpRnYETspn9h3Q89Vygez8sdcplLbCcn/H2/kcdBmwi3n3gz4Km', 'admin', 0, 0, '1985-03-12', '2026-11-04', 'adult'),
(2, 'Benjamin Holm', 'benjamin@example.com', '$2y$10$g6SyFkC5RUGq6.3luUuGievmM8SunPpR/l1T0QCwwdkbhXi5Xegf2', 'user', 1, 240, '2006-05-14', '2026-08-06', 'youth'),
(3, 'Cecilie Nygaard', 'cecilie@example.com', '$2y$10$g6SyFkC5RUGq6.3luUuGievmM8SunPpR/l1T0QCwwdkbhXi5Xegf2', 'user', 0, 0, '2005-11-02', '2026-09-05', 'student'),
(4, 'Dennis Poulsen', 'dennis@example.com', '$2y$10$g6SyFkC5RUGq6.3luUuGievmM8SunPpR/l1T0QCwwdkbhXi5Xegf2', 'user', 0, 0, '2007-01-23', '2026-09-20', 'youth'),
(5, 'Sofie Madsen', 'sofie@example.com', '$2y$10$g6SyFkC5RUGq6.3luUuGievmM8SunPpR/l1T0QCwwdkbhXi5Xegf2', 'user', 1, 120, '2004-08-30', '2026-07-07', 'student'),
(6, 'Mads Kristensen', 'mads@example.com', '$2y$10$g6SyFkC5RUGq6.3luUuGievmM8SunPpR/l1T0QCwwdkbhXi5Xegf2', 'user', 0, 0, '2008-02-09', '2026-10-15', 'youth'),
(7, 'Benjamin Steckmetz', 'benjasteckmetz@gmail.com', '$2y$10$yfO71NKkwomHmIhcexlt4eg2JtyQN4jZL6G9.m4xWT0WpL1VZh2K2', 'user', 1, 0, '2001-02-02', '2026-11-09', 'student');

-- --------------------------------------------------------

--
-- Stand-in structure for view `user_bookings`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `user_bookings`;
CREATE TABLE IF NOT EXISTS `user_bookings` (
`deadline` datetime
,`hall_name` varchar(30)
,`has_paid` int
,`invite_code` varchar(20)
,`plan_id` int
,`plan_status` varchar(10)
,`role_in_plan` varchar(9)
,`starts_at` datetime
,`title` varchar(100)
,`user_id` int
);

-- --------------------------------------------------------

--
-- Table structure for table `user_offer`
--

DROP TABLE IF EXISTS `user_offer`;
CREATE TABLE IF NOT EXISTS `user_offer` (
  `user_id` int NOT NULL,
  `offer_id` int NOT NULL,
  `is_redeemed` tinyint(1) NOT NULL DEFAULT '0',
  `redeemed_at` datetime DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`user_id`,`offer_id`),
  KEY `offer_id` (`offer_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_offer`
--

INSERT INTO `user_offer` (`user_id`, `offer_id`, `is_redeemed`, `redeemed_at`, `expires_at`) VALUES
(2, 5, 0, NULL, '2026-11-18 23:43:55'),
(4, 5, 0, NULL, '2026-11-18 23:43:55'),
(6, 5, 1, '2026-11-01 23:43:55', '2026-11-15 23:43:55'),
(2, 7, 0, NULL, '2026-11-22 19:40:15'),
(7, 4, 0, NULL, '2027-11-04 23:43:37'),
(7, 1, 0, NULL, '2027-11-04 23:43:37');

-- --------------------------------------------------------

--
-- Structure for view `plan_details`
--
DROP TABLE IF EXISTS `plan_details`;

DROP VIEW IF EXISTS `plan_details`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `plan_details`  AS SELECT `p`.`plan_id` AS `plan_id`, `p`.`invite_code` AS `invite_code`, `p`.`status` AS `status`, `p`.`total_price` AS `total_price`, `p`.`deadline` AS `deadline`, `p`.`created_at` AS `created_at`, `p`.`organiser_id` AS `organiser_id`, `p`.`offer_id` AS `offer_id`, coalesce(`f`.`title`,`e`.`title`) AS `title`, coalesce(`s`.`starts_at`,`e`.`event_start`) AS `starts_at`, coalesce(`s`.`ends_at`,`e`.`event_end`) AS `ends_at`, coalesce(`h1`.`name`,`h2`.`name`) AS `hall_name`, (select count(0) from `plan_seat` `ps` where (`ps`.`plan_id` = `p`.`plan_id`)) AS `seat_count`, (select count(distinct `pay`.`paid_for_id`) from (`payment` `pay` join `participant` `pt` on((`pt`.`participant_id` = `pay`.`paid_for_id`))) where ((`pt`.`plan_id` = `p`.`plan_id`) and (`pay`.`status` = 'paid'))) AS `paid_count` FROM (((((`plan` `p` left join `showing` `s` on((`s`.`showing_id` = `p`.`showing_id`))) left join `film` `f` on((`f`.`film_id` = `s`.`film_id`))) left join `hall` `h1` on((`h1`.`hall_id` = `s`.`hall_id`))) left join `event` `e` on((`e`.`event_id` = `p`.`event_id`))) left join `hall` `h2` on((`h2`.`hall_id` = `e`.`hall_id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `plan_packages`
--
DROP TABLE IF EXISTS `plan_packages`;

DROP VIEW IF EXISTS `plan_packages`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `plan_packages`  AS SELECT `pp`.`plan_id` AS `plan_id`, `pkg`.`package_id` AS `package_id`, `pkg`.`title` AS `title`, `pkg`.`description` AS `description`, `pkg`.`address` AS `address`, `pkg`.`base_price` AS `base_price`, `pkg`.`includes_desc` AS `includes_desc` FROM (`plans_package` `pp` join `package` `pkg` on((`pkg`.`package_id` = `pp`.`package_id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `showing_summary`
--
DROP TABLE IF EXISTS `showing_summary`;

DROP VIEW IF EXISTS `showing_summary`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `showing_summary`  AS SELECT `s`.`showing_id` AS `showing_id`, `f`.`title` AS `title`, `h`.`name` AS `hall_name`, `s`.`starts_at` AS `starts_at`, (select count(0) from `seat` where (`seat`.`hall_id` = `s`.`hall_id`)) AS `total_seats`, (select count(0) from (`plan_seat` `ps` join `plan` `p` on((`p`.`plan_id` = `ps`.`plan_id`))) where ((`p`.`showing_id` = `s`.`showing_id`) and (`p`.`status` = 'confirmed'))) AS `confirmed_seats`, (select count(0) from (`plan_seat` `ps` join `plan` `p` on((`p`.`plan_id` = `ps`.`plan_id`))) where ((`p`.`showing_id` = `s`.`showing_id`) and (`p`.`status` = 'open'))) AS `held_seats`, ((select count(0) from `seat` where (`seat`.`hall_id` = `s`.`hall_id`)) - (select count(0) from (`plan_seat` `ps` join `plan` `p` on((`p`.`plan_id` = `ps`.`plan_id`))) where ((`p`.`showing_id` = `s`.`showing_id`) and (`p`.`status` in ('open','confirmed'))))) AS `free_seats`, (select coalesce(sum(`pay`.`amount`),0) from ((`payment` `pay` join `participant` `pt` on((`pt`.`participant_id` = `pay`.`paid_for_id`))) join `plan` `p` on((`p`.`plan_id` = `pt`.`plan_id`))) where ((`p`.`showing_id` = `s`.`showing_id`) and (`pay`.`status` = 'paid'))) AS `revenue` FROM ((`showing` `s` join `film` `f` on((`f`.`film_id` = `s`.`film_id`))) join `hall` `h` on((`h`.`hall_id` = `s`.`hall_id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `user_bookings`
--
DROP TABLE IF EXISTS `user_bookings`;

DROP VIEW IF EXISTS `user_bookings`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `user_bookings`  AS SELECT `u`.`user_id` AS `user_id`, `p`.`plan_id` AS `plan_id`, `p`.`status` AS `plan_status`, `p`.`invite_code` AS `invite_code`, coalesce(`f`.`title`,`e`.`title`) AS `title`, coalesce(`s`.`starts_at`,`e`.`event_start`) AS `starts_at`, coalesce(`h1`.`name`,`h2`.`name`) AS `hall_name`, (case when (`p`.`organiser_id` = `u`.`user_id`) then 'organiser' else 'invited' end) AS `role_in_plan`, exists(select 1 from `payment` `pay` where ((`pay`.`paid_for_id` = `pt`.`participant_id`) and (`pay`.`status` = 'paid'))) AS `has_paid`, `p`.`deadline` AS `deadline` FROM (((((((`user` `u` join `participant` `pt` on((`pt`.`user_id` = `u`.`user_id`))) join `plan` `p` on((`p`.`plan_id` = `pt`.`plan_id`))) left join `showing` `s` on((`s`.`showing_id` = `p`.`showing_id`))) left join `film` `f` on((`f`.`film_id` = `s`.`film_id`))) left join `hall` `h1` on((`h1`.`hall_id` = `s`.`hall_id`))) left join `event` `e` on((`e`.`event_id` = `p`.`event_id`))) left join `hall` `h2` on((`h2`.`hall_id` = `e`.`hall_id`))) ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
