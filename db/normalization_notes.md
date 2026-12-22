# LibraryHub Normalization Notes

## 1NF
- Each attribute contains a single logical value.
- Borrowed books are represented as multiple `borrowdetails` rows rather than repeating columns in `borrow`.

## 2NF
- Operational relations use surrogate primary keys.
- Attributes depend on the full row identifier.
- Student/book favourites use a separate relation with `UNIQUE(member_id, book_id)`.

## 3NF
- Borrower types are stored once in `type`; `member.type_id` is a foreign key.
- Book categories are stored once in `category`; `book.category_id` is a foreign key.
- Student authentication is separated into `student_accounts`.
- Borrow header data is separated from individual book-line data in `borrow` and `borrowdetails`.

## Important implementation corrections
- `borrow.date_borrow` is `DATETIME`.
- `borrow.due_date` is `DATE`.
- `borrowdetails.date_return` is nullable `DATETIME`.
- Foreign keys are enforced using InnoDB.
- Duplicate usernames and duplicate student-member accounts are prevented with UNIQUE constraints.
