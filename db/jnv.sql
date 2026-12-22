-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2026 at 02:13 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jnv`
--

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `book_id` int(11) NOT NULL,
  `book_title` varchar(150) NOT NULL,
  `category_id` int(11) NOT NULL,
  `author` varchar(150) NOT NULL,
  `book_copies` int(11) NOT NULL DEFAULT 0,
  `book_pub` varchar(150) NOT NULL,
  `publisher_name` varchar(150) NOT NULL,
  `isbn` varchar(50) NOT NULL,
  `copyright_year` smallint(6) NOT NULL,
  `date_receive` date DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(30) NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`book_id`, `book_title`, `category_id`, `author`, `book_copies`, `book_pub`, `publisher_name`, `isbn`, `copyright_year`, `date_receive`, `date_added`, `status`) VALUES
(15, 'Natural Resources', 8, 'Robin Kerrod', 15, 'Marshall Cavendish Corporation', 'Marshall', '1-85435-628-3', 1997, NULL, '2013-12-11 06:34:27', 'Lost'),
(16, 'Encyclopedia Americana', 5, 'Grolier', 20, 'Connecticut', 'Grolier Incorporation', '0-7172-0119-8', 1988, NULL, '2013-12-11 06:36:23', 'Archive'),
(17, 'Algebra 1', 3, 'Carolyn Bradshaw, Michael Seals', 35, 'Pearson Education, Inc', 'Prentice Hall, New Jersey', '0-13-125087-6', 2004, NULL, '2013-12-11 06:39:17', 'Damage'),
(18, 'The Philippine Daily Inquirer', 7, '..', 3, 'Pasay City', '..', '..', 2013, NULL, '2013-12-11 06:41:53', 'New'),
(19, 'Science in our World', 4, 'Brian Knapp', 25, 'Regency Publishing Group', 'Prentice Hall, Inc', '0-13-050841-1', 1996, NULL, '2013-12-11 06:44:44', 'Subject for Replacement'),
(20, 'Literature', 9, 'Greg Glowka', 20, 'Regency Publishing Group', 'Prentice Hall, Inc', '0-13-050841-1', 2001, NULL, '2013-12-11 06:47:44', 'Old'),
(21, 'Lexicon Universal Encyclopedia', 5, 'Lexicon', 10, 'Lexicon Publication', 'Pulication Inc., Lexicon', '0-7172-2043-5', 1993, NULL, '2013-12-11 06:49:53', 'Old'),
(22, 'Science and Invention Encyclopedia', 5, 'Clarke Donald, Dartford Mark', 16, 'H.S. Stuttman inc. Publishing', 'Publisher , Westport Connecticut', '0-87475-450-x', 1992, NULL, '2013-12-11 06:52:58', 'New'),
(23, 'Integrated Science Textbook', 4, 'Merde C. Tan', 15, 'Vibal Publishing House Inc.', '12536. Araneta Avenue Corner Ma. Clara St., Quezon City', '971-570-124-8', 2009, NULL, '2013-12-11 06:55:27', 'New'),
(24, 'Algebra 2', 3, 'Glencoe McGraw Hill', 15, 'The McGrawHill Companies Inc.', 'McGrawhill', '978-0-07-873830-2', 2008, NULL, '2013-12-11 06:57:35', 'New'),
(25, 'Wiki at Panitikan', 7, 'Lorenza P. Avera', 28, 'JGM & S Corporation', 'JGM & S Corporation', '971-07-1574-7', 2000, NULL, '2013-12-11 06:59:24', 'Damage'),
(26, 'English Expressways TextBook for 4th year', 9, 'Virginia Bermudez Ed. O. et al', 23, 'SD Publications, Inc.', 'Gregorio Araneta Avenue, Quezon City', '978-971-0315-33-8', 2007, NULL, '2013-12-11 07:01:25', 'New'),
(27, 'Asya Pag-usbong Ng Kabihasnan', 8, 'Ricardo T. Jose, Ph.D.', 21, 'Vibal Publishing House Inc.', 'Araneta Avenue. Cor. Maria Clara St., Quezon City', '971-07-2324-3', 2008, NULL, '2013-12-11 07:02:56', 'New'),
(28, 'Literature (the readers choice)', 9, 'Glencoe McGraw Hill', 20, '..', 'the McGrawHill Companies Inc', '0-02-817934-x', 2001, NULL, '2013-12-11 07:05:25', 'Damage'),
(29, 'Beloved a Novel', 9, 'Toni Morrison', 13, '..', 'Alfred A. Knoff, Inc', '0-394-53597-9', 1987, NULL, '2013-12-11 07:07:02', 'Old'),
(30, 'Silver Burdett Engish', 2, 'Judy Brim', 12, 'Silver Burdett Company', 'Silver', '0-382-03575-5', 1985, NULL, '2013-12-11 09:22:50', 'Old'),
(31, 'The Corporate Warriors (Six Classic Cases in American Business)', 8, 'Douglas K. Ramsey', 8, 'Houghton Miffin Company', '..', '0-395-35487-0', 1987, NULL, '2013-12-11 09:25:32', 'Old'),
(32, 'Introduction to Information System', 9, 'Cristine Redoblo', 10, 'CHMSC', 'Brian INC', '123-132', 2013, NULL, '2014-01-17 19:00:10', 'New'),
(33, 'Database System Concepts', 10, 'Abraham Silberschatz, Henry F. Korth, S. Sudarshan', 8, 'International Edition', 'McGraw-Hill', '9780078022159', 2019, '2026-01-10', '2026-09-07 20:33:28', 'New'),
(34, 'Fundamentals of Database Systems', 10, 'Ramez Elmasri, Shamkant B. Navathe', 6, 'Seventh Edition', 'Pearson', '9780133970777', 2016, '2026-01-10', '2026-09-07 20:33:28', 'New'),
(35, 'Database Management Systems', 10, 'Raghu Ramakrishnan, Johannes Gehrke', 5, 'Third Edition', 'McGraw-Hill', '9780072465631', 2003, '2026-01-11', '2026-09-07 20:33:28', 'New'),
(36, 'Learning SQL', 10, 'Alan Beaulieu', 5, 'Third Edition', 'O\'Reilly Media', '9781492057611', 2020, '2026-01-11', '2026-09-07 20:33:28', 'New'),
(37, 'The C Programming Language', 11, 'Brian W. Kernighan, Dennis M. Ritchie', 7, 'Second Edition', 'Prentice Hall', '9780131103627', 1988, '2026-01-12', '2026-09-07 20:33:28', 'New'),
(38, 'C Programming: A Modern Approach', 11, 'K. N. King', 5, 'Second Edition', 'W. W. Norton', '9780393979503', 2008, '2026-01-12', '2026-09-07 20:33:28', 'New'),
(39, 'C++ Primer', 11, 'Stanley B. Lippman, Josée Lajoie, Barbara E. Moo', 5, 'Fifth Edition', 'Addison-Wesley', '9780321714114', 2012, '2026-01-12', '2026-09-07 20:33:28', 'New'),
(40, 'Effective Java', 11, 'Joshua Bloch', 5, 'Third Edition', 'Addison-Wesley', '9780134685991', 2018, '2026-01-13', '2026-09-07 20:33:28', 'New'),
(41, 'Introduction to Algorithms', 13, 'Thomas H. Cormen, Charles E. Leiserson, Ronald L. Rivest, Clifford Stein', 8, 'Fourth Edition', 'MIT Press', '9780262046305', 2022, '2026-01-14', '2026-09-07 20:33:28', 'New'),
(42, 'Data Structures and Algorithm Analysis in C++', 12, 'Mark Allen Weiss', 5, 'Fourth Edition', 'Pearson', '9780132847377', 2013, '2026-01-14', '2026-09-07 20:33:28', 'New'),
(43, 'Operating System Concepts', 14, 'Abraham Silberschatz, Peter B. Galvin, Greg Gagne', 6, 'Tenth Edition', 'Wiley', '9781119456339', 2018, '2026-01-15', '2026-09-07 20:33:40', 'New'),
(44, 'Modern Operating Systems', 14, 'Andrew S. Tanenbaum, Herbert Bos', 5, 'Fourth Edition', 'Pearson', '9780133591620', 2014, '2026-01-16', '2026-09-07 20:33:40', 'New'),
(45, 'Computer Networking: A Top-Down Approach', 15, 'James F. Kurose, Keith W. Ross', 7, 'Eighth Edition', 'Pearson', '9780136681557', 2021, '2026-01-16', '2026-09-07 20:33:40', 'New'),
(46, 'Computer Networks', 15, 'Andrew S. Tanenbaum, David J. Wetherall', 5, 'Fifth Edition', 'Pearson', '9780132126953', 2011, '2026-01-16', '2026-09-07 20:33:40', 'New'),
(47, 'Data Communications and Networking', 15, 'Behrouz A. Forouzan', 5, 'Fifth Edition', 'McGraw-Hill', '9780073376226', 2012, '2026-01-17', '2026-09-07 20:33:40', 'New'),
(48, 'Software Engineering', 16, 'Ian Sommerville', 6, 'Tenth Edition', 'Pearson', '9780133943030', 2016, '2026-01-17', '2026-09-07 20:33:40', 'New'),
(49, 'Clean Code', 16, 'Robert C. Martin', 6, 'First Edition', 'Prentice Hall', '9780132350884', 2008, '2026-01-18', '2026-09-07 20:33:40', 'New'),
(50, 'HTML and CSS: Design and Build Websites', 17, 'Jon Duckett', 5, 'First Edition', 'Wiley', '9781118008188', 2011, '2026-01-18', '2026-09-07 20:33:40', 'New'),
(51, 'Learning PHP, MySQL & JavaScript', 17, 'Robin Nixon', 5, 'Sixth Edition', 'O\'Reilly Media', '9781492093824', 2021, '2026-01-19', '2026-09-07 20:33:40', 'New'),
(52, 'Artificial Intelligence: A Modern Approach', 18, 'Stuart Russell, Peter Norvig', 6, 'Fourth Edition', 'Pearson', '9780134610993', 2021, '2026-01-20', '2026-09-07 20:33:40', 'New'),
(53, 'Deep Learning', 19, 'Ian Goodfellow, Yoshua Bengio, Aaron Courville', 4, 'First Edition', 'MIT Press', '9780262035613', 2016, '2026-01-20', '2026-09-07 20:33:51', 'New'),
(54, 'Hands-On Machine Learning with Scikit-Learn, Keras & TensorFlow', 19, 'Aurelien Geron', 5, 'Third Edition', 'O\'Reilly Media', '9781098125974', 2022, '2026-01-20', '2026-09-07 20:33:51', 'New'),
(55, 'Computer Security: Principles and Practice', 20, 'William Stallings, Lawrie Brown', 5, 'Fourth Edition', 'Pearson', '9780134794105', 2018, '2026-01-21', '2026-09-07 20:33:51', 'New'),
(56, 'Security Engineering', 20, 'Ross Anderson', 3, 'Third Edition', 'Wiley', '9781119642787', 2020, '2026-01-21', '2026-09-07 20:33:51', 'New'),
(57, 'Computer Organization and Design', 21, 'David A. Patterson, John L. Hennessy', 5, 'RISC-V Edition', 'Morgan Kaufmann', '9780128203316', 2021, '2026-01-22', '2026-09-07 20:33:51', 'New'),
(58, 'Computer Architecture: A Quantitative Approach', 21, 'John L. Hennessy, David A. Patterson', 4, 'Sixth Edition', 'Morgan Kaufmann', '9780128119051', 2019, '2026-01-22', '2026-09-07 20:33:51', 'New'),
(59, 'Digital Design', 22, 'M. Morris Mano, Michael D. Ciletti', 5, 'Sixth Edition', 'Pearson', '9780134549897', 2017, '2026-01-23', '2026-09-07 20:33:51', 'New'),
(60, 'Discrete Mathematics and Its Applications', 23, 'Kenneth H. Rosen', 6, 'Eighth Edition', 'McGraw-Hill', '9781259676512', 2019, '2026-01-24', '2026-09-07 20:33:51', 'New'),
(61, 'Python Crash Course', 11, 'Eric Matthes', 5, 'Third Edition', 'No Starch Press', '9781718502703', 2023, '2026-01-25', '2026-09-07 20:33:51', 'New'),
(62, 'Clean Architecture', 16, 'Robert C. Martin', 4, 'First Edition', 'Prentice Hall', '9780134494166', 2017, '2026-01-25', '2026-09-07 20:33:51', 'New'),
(63, 'Marketing Management', 25, 'Philip Kotler', 5, 'Pearson', 'Pearson Education', '9780133856460', 2016, NULL, '2026-09-16 00:00:00', 'New'),
(64, 'Principles of Marketing', 25, 'Philip Kotler', 5, 'Pearson', 'Pearson Education', '9781292220178', 2017, NULL, '2026-09-16 00:00:00', 'Available'),
(65, 'Human Resource Management', 25, 'Gary Dessler', 5, 'Pearson', 'Pearson Education', '9780134235455', 2017, NULL, '2026-09-16 00:00:00', 'Available'),
(66, 'Financial Management', 25, 'Eugene F. Brigham', 5, 'Cengage', 'Cengage Learning', '9780357517356', 2022, NULL, '2026-09-16 00:00:00', 'Available'),
(67, 'Business Statistics', 25, 'J. K. Sharma', 5, 'Pearson', 'Pearson Education', '9788131772810', 2014, NULL, '2026-09-16 00:00:00', 'Available'),
(68, 'Organizational Behavior', 25, 'Stephen P. Robbins', 5, 'Pearson', 'Pearson Education', '9780134103983', 2016, NULL, '2026-09-16 00:00:00', 'Available'),
(69, 'Operations Management', 25, 'Jay Heizer', 5, 'Pearson', 'Pearson Education', '9780135205594', 2020, NULL, '2026-09-16 00:00:00', 'Available'),
(70, 'Business Communication', 25, 'Mary Guffey', 5, 'Cengage', 'Cengage Learning', '9780357025142', 2021, NULL, '2026-09-16 00:00:00', 'Available'),
(71, 'Principles of Economics', 26, 'N. Gregory Mankiw', 5, 'Cengage', 'Cengage Learning', '9780357722718', 2021, NULL, '2026-09-16 00:00:00', 'Available'),
(72, 'Microeconomics', 26, 'Robert S. Pindyck', 5, 'Pearson', 'Pearson Education', '9780134184241', 2018, NULL, '2026-09-16 00:00:00', 'Available'),
(73, 'Macroeconomics', 26, 'N. Gregory Mankiw', 5, 'Worth Publishers', 'Macmillan Learning', '9781319243586', 2021, NULL, '2026-09-16 00:00:00', 'Available'),
(74, 'International Economics', 26, 'Paul Krugman', 5, 'Pearson', 'Pearson Education', '9780134519550', 2018, NULL, '2026-09-16 00:00:00', 'Available'),
(75, 'Development Economics', 26, 'Debraj Ray', 5, 'Princeton University Press', 'Princeton University Press', '9780691165391', 2019, NULL, '2026-09-16 00:00:00', 'Available'),
(76, 'Econometrics', 26, 'Damodar N. Gujarati', 5, 'McGraw-Hill', 'McGraw-Hill Education', '9780071076812', 2012, NULL, '2026-09-16 00:00:00', 'Available'),
(77, 'Economic Development', 26, 'Michael P. Todaro', 5, 'Pearson', 'Pearson Education', '9780134641371', 2015, NULL, '2026-09-16 00:00:00', 'Available'),
(78, 'Managerial Economics', 26, 'Hirschey', 5, 'Cengage', 'Cengage Learning', '9781111823587', 2012, NULL, '2026-09-16 00:00:00', 'Available'),
(79, 'Introduction to Industrial Engineering', 27, 'Avraham Shtub', 5, 'CRC Press', 'CRC Press', '9781138077408', 2017, NULL, '2026-09-16 00:00:00', 'Available'),
(80, 'Operations Management', 27, 'William J. Stevenson', 5, 'McGraw-Hill', 'McGraw-Hill Education', '9781260042910', 2021, NULL, '2026-09-16 00:00:00', 'Available'),
(81, 'Engineering Economy', 27, 'Leland Blank', 5, 'McGraw-Hill', 'McGraw-Hill Education', '9780073376301', 2012, NULL, '2026-09-16 00:00:00', 'Available'),
(82, 'Supply Chain Management', 27, 'Sunil Chopra', 5, 'Pearson', 'Pearson Education', '9780133800203', 2019, NULL, '2026-09-16 00:00:00', 'Available'),
(83, 'Production Planning and Control', 27, 'Stephen N. Chapman', 5, 'Pearson', 'Pearson Education', '9780135138065', 2017, NULL, '2026-09-16 00:00:00', 'Available'),
(84, 'Quality Control and Industrial Statistics', 27, 'Acheson J. Duncan', 5, 'McGraw-Hill', 'McGraw-Hill Education', '9780070176859', 1986, NULL, '2026-09-16 00:00:00', 'Available'),
(85, 'Facility Planning', 27, 'James A. Tompkins', 5, 'Wiley', 'John Wiley & Sons', '9780470444047', 2010, NULL, '2026-09-16 00:00:00', 'Available'),
(86, 'Work Systems and the Methods, Measurement and Management of Work', 27, 'Mikell P. Groover', 5, 'Pearson', 'Pearson Education', '9780135001991', 2014, NULL, '2026-09-16 00:00:00', 'Available'),
(87, 'The Story of Art', 28, 'E. H. Gombrich', 5, 'Phaidon', 'Phaidon Press', '9780714832470', 1995, NULL, '2026-09-16 00:00:00', 'Available'),
(88, 'A History of Western Art', 28, 'Laurie Schneider Adams', 5, 'McGraw-Hill', 'McGraw-Hill Education', '9780073379203', 2011, NULL, '2026-09-16 00:00:00', 'Available'),
(89, 'The Norton Anthology of English Literature', 28, 'Stephen Greenblatt', 5, 'W. W. Norton', 'W. W. Norton & Company', '9780393934991', 2012, NULL, '2026-09-16 00:00:00', 'Available'),
(90, 'World History', 28, 'William J. Duiker', 5, 'Cengage', 'Cengage Learning', '9781305091500', 2015, NULL, '2026-09-16 00:00:00', 'Available'),
(91, 'The Republic', 28, 'Plato', 5, 'Penguin Classics', 'Penguin Books', '9780140455113', 2012, NULL, '2026-09-16 00:00:00', 'Available'),
(92, 'The Story of Civilization', 28, 'Will Durant', 5, 'Simon & Schuster', 'Simon & Schuster', '9781439144716', 2011, NULL, '2026-09-16 00:00:00', 'Available'),
(93, 'Ways of Seeing', 28, 'John Berger', 5, 'Penguin Books', 'Penguin', '9780140135152', 1972, NULL, '2026-09-16 00:00:00', 'Available'),
(94, 'Culture and Society', 28, 'Raymond Williams', 5, 'Columbia University Press', 'Columbia University Press', '9780231023173', 1983, NULL, '2026-09-16 00:00:00', 'Available'),
(95, 'The Market for Lemons: Quality Uncertainty and the Market Mechanism', 29, 'George A. Akerlof', 3, 'The Quarterly Journal of Economics', 'Oxford University Press', '10.2307/1879431', 1970, '2026-09-16', '2026-09-16 17:47:17', 'New'),
(96, 'The Nature of the Firm', 29, 'Ronald H. Coase', 3, 'Economica', 'Wiley', '10.2307/2626876', 1937, '2026-09-16', '2026-09-16 17:47:17', 'New'),
(97, 'The Use of Knowledge in Society', 29, 'F. A. Hayek', 3, 'The American Economic Review', 'American Economic Association', '10.2307/1809376', 1945, '2026-09-16', '2026-09-16 17:47:17', 'New'),
(98, 'The Tragedy of the Commons', 29, 'Garrett Hardin', 3, 'Science', 'American Association for the Advancement of Science', '10.1126/science.162.3859.1243', 1968, '2026-09-16', '2026-09-16 17:47:17', 'New'),
(99, 'The Strength of Weak Ties', 29, 'Mark S. Granovetter', 3, 'American Journal of Sociology', 'University of Chicago Press', '10.1086/225469', 1973, '2026-09-16', '2026-09-16 17:47:17', 'New'),
(100, 'A Mathematical Theory of Communication', 29, 'Claude E. Shannon', 3, 'Bell System Technical Journal', 'Bell Telephone Laboratories', '10.1002/j.1538-7305.1948.tb01338.x', 1948, '2026-09-16', '2026-09-16 17:47:17', 'New'),
(101, 'Computing Machinery and Intelligence', 29, 'Alan M. Turing', 3, 'Mind', 'Oxford University Press', '10.1093/mind/LIX.236.433', 1950, '2026-09-16', '2026-09-16 17:47:17', 'New'),
(102, 'The Five Competitive Forces That Shape Strategy', 29, 'Michael E. Porter', 3, 'Harvard Business Review', 'Harvard Business Publishing', '10.2307/41165727', 2008, '2026-09-16', '2026-09-16 17:47:17', 'New'),
(103, 'Computing Machinery and Intelligence', 30, 'Alan M. Turing', 2, 'Mind', 'Oxford University Press', '10.1093/mind/LIX.236.433', 1950, '2026-09-16', '2026-09-16 17:49:54', 'New'),
(104, 'A Mathematical Theory of Communication', 30, 'Claude E. Shannon', 2, 'Bell System Technical Journal', 'Bell Telephone Laboratories', '10.1002/j.1538-7305.1948.tb01338.x', 1948, '2026-09-16', '2026-09-16 17:49:54', 'New'),
(105, 'The Market for Lemons: Quality Uncertainty and the Market Mechanism', 30, 'George A. Akerlof', 2, 'The Quarterly Journal of Economics', 'Oxford University Press', '10.2307/1879431', 1970, '2026-09-16', '2026-09-16 17:49:54', 'New'),
(106, 'The Nature of the Firm', 30, 'Ronald H. Coase', 2, 'Economica', 'Wiley', '10.2307/2626876', 1937, '2026-09-16', '2026-09-16 17:49:54', 'New'),
(107, 'The Strength of Weak Ties', 30, 'Mark S. Granovetter', 2, 'American Journal of Sociology', 'University of Chicago Press', '10.1086/225469', 1973, '2026-09-16', '2026-09-16 17:49:54', 'New'),
(108, 'Improving Supply Chain Responsiveness for RMG Sector of Bangladesh Through Drivers of Industry 5.0', 30, 'Pronoy Chandra Chanda', 2, 'Department of Industrial & Production Engineering', 'BUET', 'THESIS-IPE-001', 2024, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(109, 'Unraveling the Challenges of Waste-to-Energy Transition in Bangladesh', 30, 'Md. Ruhul Ferdoush', 2, 'Department of Industrial & Production Engineering', 'BUET', 'THESIS-IPE-002', 2024, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(110, 'Comprehensive Analysis of Accident Severity Determinants in Bangladesh Using Machine Learning', 30, 'Ahnaf Tahmid', 2, 'Department of Industrial & Production Engineering', 'BUET', 'THESIS-IPE-003', 2024, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(111, 'Exploring the Barriers to Implement Industrial Symbiosis in the Apparel Manufacturing Industry', 30, 'Mosaddeque Hossain', 2, 'Department of Industrial & Production Engineering', 'BUET', 'THESIS-IPE-004', 2024, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(112, 'Application of Pareto Analysis and Cause-Effect Diagram to Reduce Defects in Footwear Industry', 30, 'Md. Salimuzzaman', 2, 'Department of Industrial & Production Engineering', 'BUET', 'THESIS-IPE-005', 2025, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(113, 'Value Stream Mapping of Yarn and Sewing Thread Manufacturing Process: A Case Study', 30, 'Industrial Engineering Research Student', 2, 'Department of Industrial & Production Engineering', 'MIST', 'THESIS-IPE-006', 2019, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(114, 'Application of Machine Learning Techniques for the Prediction of Heart Disease', 30, 'Afsana Mimi', 2, 'Department of Industrial & Production Engineering', 'MIST', 'THESIS-IPE-007', 2019, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(115, 'Design and Fabrication of an Embedded System with Machine Vision Process Automation and Quality Inspection', 30, 'Engineering Research Student', 2, 'Department of Industrial & Production Engineering', 'MIST', 'THESIS-IPE-008', 2019, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(116, 'Optimization of Inbound Logistics of FMCG and Automobile Industry Using FlexSim', 30, 'Industrial Engineering Research Student', 2, 'Department of Industrial & Production Engineering', 'MIST', 'THESIS-IPE-009', 2019, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(117, 'An Approach to Optimize the Blood Supply Chain Network', 30, 'Industrial Engineering Research Student', 2, 'Department of Industrial & Production Engineering', 'MIST', 'THESIS-IPE-010', 2019, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(118, 'Reverse Logistics Network Design for Semiconductor Supply Chain: An Optimization Approach', 30, 'Industrial Engineering Research Student', 2, 'Department of Industrial & Production Engineering', 'MIST', 'THESIS-IPE-011', 2020, '2026-09-16', '2026-09-16 17:50:47', 'New'),
(119, 'Enhancing Supply Chain Efficiency Through Predictive Inventory Optimization Using Artificial Intelligence', 30, 'Abdullah Al Muntakim', 2, 'Department of Industrial & Production Engineering', 'MIST', 'THESIS-IPE-012', 2024, '2026-09-16', '2026-09-16 17:50:47', 'New');

-- --------------------------------------------------------

--
-- Table structure for table `book_requisition`
--

CREATE TABLE `book_requisition` (
  `requisition_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `book_title` varchar(150) NOT NULL,
  `author` varchar(100) NOT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `publisher_name` varchar(150) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `request_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `librarian_note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_requisition`
--

INSERT INTO `book_requisition` (`requisition_id`, `member_id`, `book_title`, `author`, `isbn`, `publisher_name`, `reason`, `request_date`, `status`, `librarian_note`) VALUES
(1, 96, 'Artificial Intelligence: A Modern Approach', 'Stuart Russell, Peter Norvig', '9780134610993', 'Pearson', 'Student Borrow Request', '2026-09-08 01:31:23', 'Approved', 'Approved. Book is now borrowed. Due date: 2026-09-21'),
(2, 96, 'Algebra 1', 'Carolyn Bradshaw, Michael Seals', '0-13-125087-6', 'Prentice Hall, New Jersey', 'Student Borrow Request', '2026-09-08 01:37:49', 'Approved', 'Approved. Book is now borrowed. Due date: 2026-09-21'),
(3, 96, 'Algebra 2', 'Glencoe McGraw Hill', '978-0-07-873830-2', 'McGrawhill', 'Student Borrow Request', '2026-09-08 01:38:16', 'Approved', 'Approved. Book is now borrowed. Due date: 2026-09-21');

-- --------------------------------------------------------

--
-- Table structure for table `borrow`
--

CREATE TABLE `borrow` (
  `borrow_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `date_borrow` datetime NOT NULL DEFAULT current_timestamp(),
  `due_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow`
--

INSERT INTO `borrow` (`borrow_id`, `member_id`, `date_borrow`, `due_date`) VALUES
(482, 52, '2014-03-20 23:38:22', '2014-03-01'),
(483, 55, '2014-03-20 23:49:34', '2014-03-21'),
(484, 55, '2014-03-20 23:50:27', '2014-03-21'),
(485, 66, '2026-08-25 10:15:00', '2026-09-08'),
(486, 67, '2026-08-28 11:30:00', '2026-09-11'),
(487, 68, '2026-08-20 09:45:00', '2026-08-27'),
(488, 69, '2026-09-01 14:20:00', '2026-09-15'),
(489, 70, '2026-08-15 12:10:00', '2026-08-22'),
(490, 96, '2026-09-07 21:38:50', '2026-09-21'),
(491, 96, '2026-09-07 21:38:59', '2026-09-21'),
(492, 96, '2026-09-07 21:39:09', '2026-09-21');

-- --------------------------------------------------------

--
-- Table structure for table `borrowdetails`
--

CREATE TABLE `borrowdetails` (
  `borrow_details_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `borrow_id` int(11) NOT NULL,
  `borrow_status` varchar(50) NOT NULL DEFAULT 'pending',
  `date_return` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowdetails`
--

INSERT INTO `borrowdetails` (`borrow_details_id`, `book_id`, `borrow_id`, `borrow_status`, `date_return`) VALUES
(162, 15, 482, 'pending', NULL),
(163, 15, 483, 'returned', '2014-03-21 00:30:51'),
(164, 16, 484, 'pending', NULL),
(165, 33, 485, 'pending', NULL),
(166, 37, 486, 'pending', NULL),
(167, 41, 487, 'pending', NULL),
(168, 45, 488, 'pending', NULL),
(169, 49, 489, 'pending', NULL),
(170, 17, 490, 'borrowed', NULL),
(171, 24, 491, 'borrowed', NULL),
(172, 52, 492, 'returned', '2026-09-08 01:40:17');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `classname` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `classname`) VALUES
(13, 'Algorithms'),
(18, 'Artificial Intelligence'),
(28, 'Arts'),
(25, 'BBA'),
(21, 'Computer Architecture'),
(15, 'Computer Networks'),
(20, 'Cyber Security'),
(12, 'Data Structures'),
(10, 'Database Systems'),
(22, 'Digital Logic'),
(23, 'Discrete Mathematics'),
(26, 'Economics'),
(5, 'Encyclopedia'),
(2, 'English'),
(8, 'General'),
(24, 'Information Technology'),
(27, 'IPE'),
(19, 'Machine Learning'),
(3, 'Math'),
(7, 'Newspaper'),
(14, 'Operating Systems'),
(1, 'Periodical'),
(11, 'Programming'),
(9, 'References'),
(29, 'Research Papers'),
(4, 'Science'),
(16, 'Software Engineering'),
(30, 'Thesis'),
(17, 'Web Development');

-- --------------------------------------------------------

--
-- Table structure for table `fines`
--

CREATE TABLE `fines` (
  `fine_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `borrow_details_id` int(11) NOT NULL,
  `overdue_days` int(11) NOT NULL DEFAULT 0,
  `fine_per_day` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_fine` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(20) NOT NULL DEFAULT 'Unpaid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fines`
--

INSERT INTO `fines` (`fine_id`, `member_id`, `borrow_details_id`, `overdue_days`, `fine_per_day`, `total_fine`, `payment_status`) VALUES

(11, 68, 167, 11, 5.00, 55.00, 'Paid'),
(12, 70, 169, 17, 5.00, 85.00, 'Unpaid');

-- --------------------------------------------------------

--
-- Table structure for table `library_favorites`
--

CREATE TABLE `library_favorites` (
  `favorite_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `library_notifications`
--

CREATE TABLE `library_notifications` (
  `notification_id` int(11) NOT NULL,
  `recipient_type` enum('student','librarian') NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` varchar(500) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `library_notifications`
--

INSERT INTO `library_notifications` (`notification_id`, `recipient_type`, `recipient_id`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 'librarian', 2, 'New Book Borrow Request', 'A student has requested to borrow: Artificial Intelligence: A Modern Approach.', 'book_requests.php', 1, '2026-09-08 01:31:23'),
(2, 'librarian', 2, 'New Book Borrow Request', 'A student has requested to borrow: Algebra 1.', 'book_requests.php', 1, '2026-09-08 01:37:49'),
(3, 'librarian', 2, 'New Book Borrow Request', 'A student has requested to borrow: Algebra 2.', 'book_requests.php', 1, '2026-09-08 01:38:16'),
(4, 'student', 96, 'Book Request Approved', 'Your request for \"Algebra 1\" has been approved and the book is now in My Borrowed Books. Due date: 2026-09-21.', 'my_books.php', 1, '2026-09-08 01:38:50'),
(5, 'student', 96, 'Book Request Approved', 'Your request for \"Algebra 2\" has been approved and the book is now in My Borrowed Books. Due date: 2026-09-21.', 'my_books.php', 1, '2026-09-08 01:38:59'),
(6, 'student', 96, 'Book Request Approved', 'Your request for \"Artificial Intelligence: A Modern Approach\" has been approved and the book is now in My Borrowed Books. Due date: 2026-09-21.', 'my_books.php', 1, '2026-09-08 01:39:09'),
(7, 'librarian', 2, 'Book Returned by Student', 'A student returned \"Artificial Intelligence: A Modern Approach\" and submitted a rating/review.', 'view_return.php', 1, '2026-09-08 01:40:17');

-- --------------------------------------------------------

--
-- Table structure for table `library_reviews`
--

CREATE TABLE `library_reviews` (
  `review_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `borrow_details_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `review` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `library_reviews`
--

INSERT INTO `library_reviews` (`review_id`, `member_id`, `book_id`, `borrow_details_id`, `rating`, `review`, `created_at`, `updated_at`) VALUES
(1, 96, 52, 172, 5, 'asd', '2026-09-08 01:40:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lost_book`
--

CREATE TABLE `lost_book` (
  `Book_ID` int(11) NOT NULL,
  `ISBN` varchar(50) NOT NULL,
  `Member_No` varchar(50) NOT NULL,
  `Date_Lost` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `member_id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `address` varchar(150) NOT NULL,
  `contact` varchar(30) NOT NULL,
  `type_id` int(11) NOT NULL,
  `year_level` varchar(100) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`member_id`, `firstname`, `lastname`, `gender`, `address`, `contact`, `type_id`, `year_level`, `status`) VALUES
(52, 'Mark', 'Sanchez', 'Male', 'Talisay', '212010', 2, 'Faculty', 'Active'),
(53, 'April Joy', 'Aguilar', 'Female', 'E.B. Magalona', '00', 22, 'Second Year', 'Banned'),
(54, 'Alfonso', 'Pancho', 'Male', 'E.B. Magalona', '009', 22, 'First Year', 'Active'),
(55, 'Jonathan', 'Antanilla', 'Male', 'E.B. Magalona', '0032', 22, 'Fourth Year', 'Active'),
(56, 'Renzo Bryan', 'Pedroso', 'Male', 'Silay City', '03030', 22, 'Third Year', 'Active'),
(57, 'Eleazar', 'Duterte', 'Male', 'E.B. Magalona', '90902', 22, 'Second Year', 'Active'),
(58, 'Ellen Mae', 'Espino', 'Female', 'E.B. Magalona', '123', 22, 'First Year', 'Active'),
(59, 'Ruth', 'Magbanua', 'Female', 'E.B. Magalona', '9340', 22, 'Second Year', 'Active'),
(60, 'Shaina Marie', 'Gabino', 'Female', 'Silay City', '132134', 22, 'Second Year', 'Active'),
(62, 'Chairty Joy', 'Punzalan', 'Female', 'E.B. Magalona', '12423', 2, 'Faculty', 'Active'),
(63, 'Kristine May', 'Dela Rosa', 'Female', 'Silay City', '1321', 22, 'Second Year', 'Active'),
(64, 'Chinie Marie', 'Laborosa', 'Female', 'E.B. Magalona', '902101', 22, 'Second Year', 'Active'),
(65, 'Ruby', 'Morante', 'Female', 'E.B. Magalona', '', 2, 'Faculty', 'Active'),
(66, 'Tahmid', 'Rahman', 'Male', 'Uttara, Dhaka', '01711000001', 22, '4th Year', 'Active'),
(67, 'Nusrat', 'Jahan', 'Female', 'Dhanmondi, Dhaka', '01711000002', 22, '3rd Year', 'Active'),
(68, 'Sakib', 'Hasan', 'Male', 'Mirpur, Dhaka', '01711000003', 22, '2nd Year', 'Active'),
(69, 'Mehedi', 'Hasan', 'Male', 'Mohammadpur, Dhaka', '01711000004', 22, '4th Year', 'Active'),
(70, 'Farhan', 'Ahmed', 'Male', 'Bashundhara, Dhaka', '01711000005', 22, '3rd Year', 'Active'),
(71, 'Tasnim', 'Akter', 'Female', 'Badda, Dhaka', '01711000006', 22, '2nd Year', 'Active'),
(72, 'Arif', 'Hossain', 'Male', 'Khilgaon, Dhaka', '01711000007', 22, '4th Year', 'Active'),
(73, 'Sadia', 'Islam', 'Female', 'Banani, Dhaka', '01711000008', 22, '3rd Year', 'Active'),
(74, 'Mahin', 'Chowdhury', 'Male', 'Wari, Dhaka', '01711000009', 22, '2nd Year', 'Active'),
(75, 'Jannatul', 'Ferdous', 'Female', 'Uttara, Dhaka', '01711000010', 22, '1st Year', 'Active'),
(76, 'Arafat', 'Kabir', 'Male', 'Rampura, Dhaka', '01711000011', 22, '3rd Year', 'Active'),
(77, 'Sumaiya', 'Sultana', 'Female', 'Tejgaon, Dhaka', '01711000012', 22, '2nd Year', 'Active'),
(78, 'Shahriar', 'Alam', 'Male', 'Motijheel, Dhaka', '01711000013', 22, '4th Year', 'Active'),
(79, 'Maliha', 'Rahman', 'Female', 'Farmgate, Dhaka', '01711000014', 22, '1st Year', 'Active'),
(80, 'Raihan', 'Ahmed', 'Male', 'Kallyanpur, Dhaka', '01711000015', 22, '3rd Year', 'Active'),
(81, 'Nabila', 'Islam', 'Female', 'Lalmatia, Dhaka', '01711000016', 22, '4th Year', 'Active'),
(82, 'Adnan', 'Hossain', 'Male', 'Khilkhet, Dhaka', '01711000017', 22, '2nd Year', 'Active'),
(83, 'Mim', 'Akter', 'Female', 'Jatrabari, Dhaka', '01711000018', 22, '1st Year', 'Active'),
(84, 'Siam', 'Mahmud', 'Male', 'Shyamoli, Dhaka', '01711000019', 22, '3rd Year', 'Active'),
(85, 'Fahim', 'Karim', 'Male', 'Gulshan, Dhaka', '01711000020', 22, '4th Year', 'Active'),
(86, 'Arafat', 'Kabir', 'Male', 'Rampura, Dhaka', '01711000011', 22, '3rd Year', 'Active'),
(87, 'Sumaiya', 'Sultana', 'Female', 'Tejgaon, Dhaka', '01711000012', 22, '2nd Year', 'Active'),
(88, 'Shahriar', 'Alam', 'Male', 'Motijheel, Dhaka', '01711000013', 22, '4th Year', 'Active'),
(89, 'Maliha', 'Rahman', 'Female', 'Farmgate, Dhaka', '01711000014', 22, '1st Year', 'Active'),
(90, 'Raihan', 'Ahmed', 'Male', 'Kallyanpur, Dhaka', '01711000015', 22, '3rd Year', 'Active'),
(91, 'Nabila', 'Islam', 'Female', 'Lalmatia, Dhaka', '01711000016', 22, '4th Year', 'Active'),
(92, 'Adnan', 'Hossain', 'Male', 'Khilkhet, Dhaka', '01711000017', 22, '2nd Year', 'Active'),
(93, 'Mim', 'Akter', 'Female', 'Jatrabari, Dhaka', '01711000018', 22, '1st Year', 'Active'),
(94, 'Siam', 'Mahmud', 'Male', 'Shyamoli, Dhaka', '01711000019', 22, '3rd Year', 'Active'),
(95, 'Fahim', 'Karim', 'Male', 'Gulshan, Dhaka', '01711000020', 22, '4th Year', 'Active'),
(96, 'Masud', 'Bhalo Hoia Jao', 'Male', 'Gazipur', '15478523689', 22, '3rd Year', 'active'),
(99, 'Kashem', 'Hossain', 'Male', 'Dhaka', '01756327232', 22, '4th Year', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `student_no` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'unactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_accounts`
--

CREATE TABLE `student_accounts` (
  `student_account_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_accounts`
--

INSERT INTO `student_accounts` (`student_account_id`, `member_id`, `username`, `password`) VALUES
(1, 66, 'tahmid.rahman', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(2, 67, 'nusrat.jahan', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(3, 68, 'sakib.hasan', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(4, 69, 'mehedi.hasan', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(5, 70, 'farhan.ahmed', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(6, 71, 'tasnim.akter', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(7, 72, 'arif.hossain', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(8, 73, 'sadia.islam', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(9, 74, 'mahin.chowdhury', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(10, 75, 'jannatul.ferdous', '$2y$12$p7k1cCSvxAnrZb91g80j9eLlSB4GN7Cb16aCstrVoAOrGcdL91Dbm'),
(11, 96, 'Rafid', '$2y$10$AjEtVKoSCfOdfZ0mO/5m4O4tDb001qXfnZD8WxIHVZEVSia3OBSu6'),
(14, 99, 'student', '$2y$10$7sK7PpXiQ0Zyn7KXqDddyuA6PrUYM6LFJcI6/iG9TQUszH9WuUebi');

-- --------------------------------------------------------

--
-- Table structure for table `type`
--

CREATE TABLE `type` (
  `id` int(11) NOT NULL,
  `borrowertype` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type`
--

INSERT INTO `type` (`id`, `borrowertype`) VALUES
(32, 'Construction'),
(20, 'Employee'),
(21, 'Non-Teaching'),
(22, 'Student'),
(2, 'Teacher');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `firstname`, `lastname`) VALUES
(2, 'admin', '$2y$12$Ed7gApmq7x53g25RxaG2lOLNeo1bDy1tfkuE40yT9ZOXOh13ZIswm', 'Rafid', 'Ahammad');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_active_borrowings`
-- (See below for the actual view)
--
CREATE TABLE `vw_active_borrowings` (
`borrow_details_id` int(11)
,`borrow_id` int(11)
,`member_id` int(11)
,`member_name` varchar(201)
,`book_id` int(11)
,`book_title` varchar(150)
,`author` varchar(150)
,`date_borrow` datetime
,`due_date` date
,`borrow_status` varchar(50)
,`date_return` datetime
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_book_availability`
-- (See below for the actual view)
--
CREATE TABLE `vw_book_availability` (
`book_id` int(11)
,`book_title` varchar(150)
,`author` varchar(150)
,`category` varchar(50)
,`book_copies` int(11)
,`active_loans` decimal(22,0)
,`available_copies` decimal(23,0)
);

-- --------------------------------------------------------

--
-- Structure for view `vw_active_borrowings`
--
DROP TABLE IF EXISTS `vw_active_borrowings`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_active_borrowings`  AS SELECT `bd`.`borrow_details_id` AS `borrow_details_id`, `bo`.`borrow_id` AS `borrow_id`, `bo`.`member_id` AS `member_id`, concat(`m`.`firstname`,' ',`m`.`lastname`) AS `member_name`, `b`.`book_id` AS `book_id`, `b`.`book_title` AS `book_title`, `b`.`author` AS `author`, `bo`.`date_borrow` AS `date_borrow`, `bo`.`due_date` AS `due_date`, `bd`.`borrow_status` AS `borrow_status`, `bd`.`date_return` AS `date_return` FROM (((`borrowdetails` `bd` join `borrow` `bo` on(`bo`.`borrow_id` = `bd`.`borrow_id`)) join `member` `m` on(`m`.`member_id` = `bo`.`member_id`)) join `book` `b` on(`b`.`book_id` = `bd`.`book_id`)) WHERE lcase(trim(`bd`.`borrow_status`)) in ('pending','borrowed','return_requested') ;

-- --------------------------------------------------------

--
-- Structure for view `vw_book_availability`
--
DROP TABLE IF EXISTS `vw_book_availability`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_book_availability`  AS SELECT `b`.`book_id` AS `book_id`, `b`.`book_title` AS `book_title`, `b`.`author` AS `author`, `c`.`classname` AS `category`, `b`.`book_copies` AS `book_copies`, coalesce(sum(case when lcase(trim(`bd`.`borrow_status`)) in ('pending','borrowed','return_requested') then 1 else 0 end),0) AS `active_loans`, greatest(`b`.`book_copies` - coalesce(sum(case when lcase(trim(`bd`.`borrow_status`)) in ('pending','borrowed','return_requested') then 1 else 0 end),0),0) AS `available_copies` FROM ((`book` `b` join `category` `c` on(`c`.`category_id` = `b`.`category_id`)) left join `borrowdetails` `bd` on(`bd`.`book_id` = `b`.`book_id`)) GROUP BY `b`.`book_id`, `b`.`book_title`, `b`.`author`, `c`.`classname`, `b`.`book_copies` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `idx_book_category` (`category_id`),
  ADD KEY `idx_book_title` (`book_title`),
  ADD KEY `idx_book_isbn` (`isbn`);

--
-- Indexes for table `book_requisition`
--
ALTER TABLE `book_requisition`
  ADD PRIMARY KEY (`requisition_id`),
  ADD KEY `idx_requisition_member` (`member_id`),
  ADD KEY `idx_requisition_status` (`status`);

--
-- Indexes for table `borrow`
--
ALTER TABLE `borrow`
  ADD PRIMARY KEY (`borrow_id`),
  ADD KEY `idx_borrow_member` (`member_id`),
  ADD KEY `idx_borrow_due_date` (`due_date`);

--
-- Indexes for table `borrowdetails`
--
ALTER TABLE `borrowdetails`
  ADD PRIMARY KEY (`borrow_details_id`),
  ADD KEY `idx_borrowdetails_book` (`book_id`),
  ADD KEY `idx_borrowdetails_borrow` (`borrow_id`),
  ADD KEY `idx_borrowdetails_status` (`borrow_status`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `uq_category_name` (`classname`);

--
-- Indexes for table `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`fine_id`),
  ADD UNIQUE KEY `uq_fine_borrow_detail` (`borrow_details_id`),
  ADD KEY `idx_fines_member` (`member_id`);

--
-- Indexes for table `library_favorites`
--
ALTER TABLE `library_favorites`
  ADD PRIMARY KEY (`favorite_id`),
  ADD UNIQUE KEY `uq_favorite_member_book` (`member_id`,`book_id`),
  ADD KEY `fk_favorites_book` (`book_id`);

--
-- Indexes for table `library_notifications`
--
ALTER TABLE `library_notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notification_recipient` (`recipient_type`,`recipient_id`,`is_read`),
  ADD KEY `idx_notification_date` (`created_at`);

--
-- Indexes for table `library_reviews`
--
ALTER TABLE `library_reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `uq_review_borrow_detail` (`borrow_details_id`),
  ADD KEY `idx_review_book` (`book_id`),
  ADD KEY `idx_review_member` (`member_id`);

--
-- Indexes for table `lost_book`
--
ALTER TABLE `lost_book`
  ADD PRIMARY KEY (`Book_ID`),
  ADD KEY `idx_lost_isbn` (`ISBN`),
  ADD KEY `idx_lost_member` (`Member_No`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`member_id`),
  ADD KEY `idx_member_type` (`type_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `uq_legacy_student_no` (`student_no`);

--
-- Indexes for table `student_accounts`
--
ALTER TABLE `student_accounts`
  ADD PRIMARY KEY (`student_account_id`),
  ADD UNIQUE KEY `uq_student_username` (`username`),
  ADD UNIQUE KEY `uq_student_member` (`member_id`);

--
-- Indexes for table `type`
--
ALTER TABLE `type`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_borrower_type` (`borrowertype`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `book_requisition`
--
ALTER TABLE `book_requisition`
  MODIFY `requisition_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `borrow`
--
ALTER TABLE `borrow`
  MODIFY `borrow_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=493;

--
-- AUTO_INCREMENT for table `borrowdetails`
--
ALTER TABLE `borrowdetails`
  MODIFY `borrow_details_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `fines`
--
ALTER TABLE `fines`
  MODIFY `fine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `library_favorites`
--
ALTER TABLE `library_favorites`
  MODIFY `favorite_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `library_notifications`
--
ALTER TABLE `library_notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `library_reviews`
--
ALTER TABLE `library_reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lost_book`
--
ALTER TABLE `lost_book`
  MODIFY `Book_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_accounts`
--
ALTER TABLE `student_accounts`
  MODIFY `student_account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `type`
--
ALTER TABLE `type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `book`
--
ALTER TABLE `book`
  ADD CONSTRAINT `fk_book_category` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON UPDATE CASCADE;

--
-- Constraints for table `book_requisition`
--
ALTER TABLE `book_requisition`
  ADD CONSTRAINT `fk_book_requisition_member` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `borrow`
--
ALTER TABLE `borrow`
  ADD CONSTRAINT `fk_borrow_member` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`) ON UPDATE CASCADE;

--
-- Constraints for table `borrowdetails`
--
ALTER TABLE `borrowdetails`
  ADD CONSTRAINT `fk_borrowdetails_book` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrowdetails_borrow` FOREIGN KEY (`borrow_id`) REFERENCES `borrow` (`borrow_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `fines`
--
ALTER TABLE `fines`
  ADD CONSTRAINT `fk_fines_borrowdetails` FOREIGN KEY (`borrow_details_id`) REFERENCES `borrowdetails` (`borrow_details_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_fines_member` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `library_favorites`
--
ALTER TABLE `library_favorites`
  ADD CONSTRAINT `fk_favorites_book` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_favorites_member` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `library_reviews`
--
ALTER TABLE `library_reviews`
  ADD CONSTRAINT `fk_reviews_book` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_borrowdetails` FOREIGN KEY (`borrow_details_id`) REFERENCES `borrowdetails` (`borrow_details_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_member` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `fk_member_type` FOREIGN KEY (`type_id`) REFERENCES `type` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `student_accounts`
--
ALTER TABLE `student_accounts`
  ADD CONSTRAINT `fk_student_accounts_member` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
