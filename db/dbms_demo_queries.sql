-- LibraryHub DBMS Viva / Demonstration Queries
USE jnv;

-- 1. INNER JOIN: books with categories
SELECT b.book_id, b.book_title, c.classname AS category
FROM book b
INNER JOIN category c ON c.category_id = b.category_id
ORDER BY b.book_title;

-- 2. LEFT JOIN: all categories, including categories with zero books
SELECT c.classname, COUNT(b.book_id) AS total_books
FROM category c
LEFT JOIN book b ON b.category_id = c.category_id
GROUP BY c.category_id, c.classname
ORDER BY total_books DESC;

-- 3. GROUP BY + COUNT: most borrowed books
SELECT b.book_title, COUNT(*) AS borrow_count
FROM borrowdetails bd
INNER JOIN book b ON b.book_id = bd.book_id
GROUP BY b.book_id, b.book_title
ORDER BY borrow_count DESC;

-- 4. GROUP BY + SUM: inventory by category
SELECT c.classname, SUM(b.book_copies) AS total_copies
FROM category c
LEFT JOIN book b ON b.category_id = c.category_id
GROUP BY c.category_id, c.classname;

-- 5. Multi-table JOIN: active borrowing records
SELECT m.member_id, CONCAT(m.firstname,' ',m.lastname) AS member_name,
       b.book_title, bo.date_borrow, bo.due_date
FROM borrowdetails bd
JOIN borrow bo ON bo.borrow_id = bd.borrow_id
JOIN member m ON m.member_id = bo.member_id
JOIN book b ON b.book_id = bd.book_id
WHERE bd.borrow_status IN ('pending','borrowed','return_requested');

-- 6. DATEDIFF: overdue days
SELECT m.member_id, CONCAT(m.firstname,' ',m.lastname) AS member_name,
       b.book_title, DATEDIFF(CURDATE(), bo.due_date) AS overdue_days
FROM borrowdetails bd
JOIN borrow bo ON bo.borrow_id = bd.borrow_id
JOIN member m ON m.member_id = bo.member_id
JOIN book b ON b.book_id = bd.book_id
WHERE bo.due_date < CURDATE()
  AND bd.borrow_status IN ('pending','borrowed','return_requested');

-- 7. CASE + SUM: paid vs unpaid fines
SELECT
  SUM(CASE WHEN payment_status='Paid' THEN total_fine ELSE 0 END) AS paid_amount,
  SUM(CASE WHEN payment_status<>'Paid' THEN total_fine ELSE 0 END) AS unpaid_amount
FROM fines;

-- 8. HAVING: members with more than one borrowing record
SELECT m.member_id, CONCAT(m.firstname,' ',m.lastname) AS member_name,
       COUNT(bd.borrow_details_id) AS total_borrowed
FROM member m
JOIN borrow bo ON bo.member_id = m.member_id
JOIN borrowdetails bd ON bd.borrow_id = bo.borrow_id
GROUP BY m.member_id, member_name
HAVING COUNT(bd.borrow_details_id) > 1
ORDER BY total_borrowed DESC;

-- 9. Subquery: books above average inventory
SELECT book_id, book_title, book_copies
FROM book
WHERE book_copies > (SELECT AVG(book_copies) FROM book)
ORDER BY book_copies DESC;

-- 10. View: availability
SELECT * FROM vw_book_availability
ORDER BY available_copies DESC, book_title;

-- 11. View: active borrowings
SELECT * FROM vw_active_borrowings
ORDER BY due_date;

-- 12. Fine report by member
SELECT m.member_id, CONCAT(m.firstname,' ',m.lastname) AS member_name,
       COUNT(f.fine_id) AS fine_records,
       COALESCE(SUM(f.total_fine),0) AS total_fine
FROM member m
LEFT JOIN fines f ON f.member_id = m.member_id
GROUP BY m.member_id, member_name
ORDER BY total_fine DESC;
