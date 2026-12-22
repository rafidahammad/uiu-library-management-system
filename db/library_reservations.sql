-- =====================================================================
-- LibraryHub — Reservation / Waitlist Queue feature
--
-- This is an ADDITIVE migration. It does not alter or touch any table
-- from db/jnv.sql — it only adds one new table and one new view.
--
-- HOW TO APPLY
--   1. Import db/jnv.sql first, as usual (it stays the base schema).
--   2. Then import this file the same way (phpMyAdmin -> Import, or
--      `mysql -u root jnv < "db/library_reservations.sql"`).
--   3. If you ever re-import db/jnv.sql from scratch, re-run this file
--      afterwards too, since jnv.sql does not know about it.
-- =====================================================================

USE `jnv`;

-- ---------------------------------------------------------------------
-- Table: library_reservations
--
-- One row per "join the waitlist" action for one student on one book.
-- FIFO order comes from `reservation_id` (an AUTO_INCREMENT surrogate
-- key) together with `requested_at` — position is always *derived* at
-- query time (see vw_reservation_queue below), never stored as a
-- column, so leaving the queue never requires renumbering every other
-- row behind it.
-- ---------------------------------------------------------------------

DROP TABLE IF EXISTS `library_reservations`;

CREATE TABLE `library_reservations` (
  `reservation_id` int(11) NOT NULL AUTO_INCREMENT,
  `book_id`        int(11) NOT NULL,
  `member_id`      int(11) NOT NULL,
  `status`         enum('waiting','ready','fulfilled','cancelled','expired')
                     NOT NULL DEFAULT 'waiting',
  `requested_at`   datetime NOT NULL DEFAULT current_timestamp(),
  `notified_at`    datetime DEFAULT NULL,
  `expires_at`     datetime DEFAULT NULL,
  `fulfilled_at`   datetime DEFAULT NULL,
  PRIMARY KEY (`reservation_id`),
  KEY `idx_reservation_book_status` (`book_id`,`status`),
  KEY `idx_reservation_member` (`member_id`),
  CONSTRAINT `fk_reservation_book`
      FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`)
      ON DELETE CASCADE,
  CONSTRAINT `fk_reservation_member`
      FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`)
      ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- View: vw_reservation_queue
--
-- Every currently-active reservation (waiting or ready), ranked into a
-- FIFO queue_position per book with a window function — ordered by
-- requested_at, tied broken by reservation_id. This is the same
-- ROW_NUMBER() OVER (PARTITION BY ... ORDER BY ...) pattern used for
-- the "top book per category" style report, applied here to rank a
-- live queue instead of a leaderboard.
-- ---------------------------------------------------------------------

DROP VIEW IF EXISTS `vw_reservation_queue`;

CREATE ALGORITHM=UNDEFINED DEFINER=CURRENT_USER SQL SECURITY DEFINER
VIEW `vw_reservation_queue` AS
SELECT
    r.reservation_id,
    r.book_id,
    b.book_title,
    r.member_id,
    CONCAT(m.firstname, ' ', m.lastname) AS member_name,
    r.status,
    r.requested_at,
    r.notified_at,
    r.expires_at,
    ROW_NUMBER() OVER (
        PARTITION BY r.book_id
        ORDER BY r.requested_at ASC, r.reservation_id ASC
    ) AS queue_position
FROM library_reservations r
JOIN book   b ON b.book_id   = r.book_id
JOIN member m ON m.member_id = r.member_id
WHERE r.status IN ('waiting','ready');
