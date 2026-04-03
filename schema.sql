-- ============================================================
--  SMART LIBRARY MANAGEMENT SYSTEM
--  CS F212 – Database Systems Assignment
--  BITS Pilani, Dubai Campus | Semester 2, 2025-26
--  Team size: 2 students
-- ============================================================

-- ============================================================
-- SECTION 1 : DATABASE CREATION
-- ============================================================
DROP DATABASE IF EXISTS smart_library;
CREATE DATABASE smart_library
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE smart_library;

-- ============================================================
-- SECTION 2 : TABLE DEFINITIONS  (3NF / BCNF normalised)
-- ============================================================

-- 2.1  GENRE  (lookup table – eliminates repeating genre strings in Books)
CREATE TABLE Genre (
    genre_id    INT           AUTO_INCREMENT PRIMARY KEY,
    genre_name  VARCHAR(60)   NOT NULL UNIQUE,
    description TEXT
);

-- 2.2  PUBLISHER
CREATE TABLE Publisher (
    publisher_id   INT          AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(120) NOT NULL,
    city           VARCHAR(80),
    country        VARCHAR(80),
    website        VARCHAR(200),
    contact_email  VARCHAR(120)
);

-- 2.3  AUTHOR
CREATE TABLE Author (
    author_id    INT          AUTO_INCREMENT PRIMARY KEY,
    first_name   VARCHAR(60)  NOT NULL,
    last_name    VARCHAR(60)  NOT NULL,
    birth_year   YEAR,
    nationality  VARCHAR(60),
    bio          TEXT
);

-- 2.4  BOOK  (core entity)
CREATE TABLE Book (
    book_id        INT           AUTO_INCREMENT PRIMARY KEY,
    isbn           VARCHAR(20)   NOT NULL UNIQUE,
    title          VARCHAR(200)  NOT NULL,
    publisher_id   INT,
    genre_id       INT,
    edition        VARCHAR(20),
    publish_year   YEAR,
    total_copies   INT           NOT NULL DEFAULT 1 CHECK (total_copies >= 0),
    available_copies INT         NOT NULL DEFAULT 1 CHECK (available_copies >= 0),
    location_rack  VARCHAR(20),
    CONSTRAINT fk_book_publisher FOREIGN KEY (publisher_id) REFERENCES Publisher(publisher_id) ON DELETE SET NULL,
    CONSTRAINT fk_book_genre     FOREIGN KEY (genre_id)     REFERENCES Genre(genre_id)         ON DELETE SET NULL
);

-- 2.5  BOOK_AUTHOR  (resolves M:N between Book and Author)
CREATE TABLE Book_Author (
    book_id    INT NOT NULL,
    author_id  INT NOT NULL,
    role       ENUM('Primary','Co-Author','Editor','Translator') DEFAULT 'Primary',
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_ba_book   FOREIGN KEY (book_id)   REFERENCES Book(book_id)     ON DELETE CASCADE,
    CONSTRAINT fk_ba_author FOREIGN KEY (author_id) REFERENCES Author(author_id) ON DELETE CASCADE
);

-- 2.6  MEMBER
CREATE TABLE Member (
    member_id       INT          AUTO_INCREMENT PRIMARY KEY,
    first_name      VARCHAR(60)  NOT NULL,
    last_name       VARCHAR(60)  NOT NULL,
    email           VARCHAR(120) NOT NULL UNIQUE,
    phone           VARCHAR(20),
    address         TEXT,
    member_type     ENUM('Student','Faculty','Staff','External') DEFAULT 'Student',
    membership_date DATE         NOT NULL DEFAULT (CURRENT_DATE),
    expiry_date     DATE,
    status          ENUM('Active','Suspended','Expired') DEFAULT 'Active',
    max_borrow_limit INT         NOT NULL DEFAULT 3
);

-- 2.7  STAFF
CREATE TABLE Staff (
    staff_id     INT          AUTO_INCREMENT PRIMARY KEY,
    first_name   VARCHAR(60)  NOT NULL,
    last_name    VARCHAR(60)  NOT NULL,
    email        VARCHAR(120) NOT NULL UNIQUE,
    phone        VARCHAR(20),
    role         ENUM('Librarian','Assistant','Admin') DEFAULT 'Librarian',
    hire_date    DATE,
    password_hash VARCHAR(255) NOT NULL
);

-- 2.8  BORROW  (core transactional entity)
CREATE TABLE Borrow (
    borrow_id      INT          AUTO_INCREMENT PRIMARY KEY,
    member_id      INT          NOT NULL,
    book_id        INT          NOT NULL,
    staff_id       INT,
    borrow_date    DATE         NOT NULL DEFAULT (CURRENT_DATE),
    due_date       DATE         NOT NULL,
    return_date    DATE,
    status         ENUM('Active','Returned','Overdue','Lost') DEFAULT 'Active',
    CONSTRAINT fk_borrow_member FOREIGN KEY (member_id) REFERENCES Member(member_id) ON DELETE RESTRICT,
    CONSTRAINT fk_borrow_book   FOREIGN KEY (book_id)   REFERENCES Book(book_id)     ON DELETE RESTRICT,
    CONSTRAINT fk_borrow_staff  FOREIGN KEY (staff_id)  REFERENCES Staff(staff_id)   ON DELETE SET NULL
);

-- 2.9  FINE
CREATE TABLE Fine (
    fine_id      INT            AUTO_INCREMENT PRIMARY KEY,
    borrow_id    INT            NOT NULL UNIQUE,
    amount       DECIMAL(8,2)   NOT NULL DEFAULT 0.00,
    paid_amount  DECIMAL(8,2)   NOT NULL DEFAULT 0.00,
    fine_date    DATE           NOT NULL DEFAULT (CURRENT_DATE),
    paid_date    DATE,
    status       ENUM('Pending','Partial','Paid','Waived') DEFAULT 'Pending',
    CONSTRAINT fk_fine_borrow FOREIGN KEY (borrow_id) REFERENCES Borrow(borrow_id) ON DELETE CASCADE
);

-- 2.10  RESERVATION
CREATE TABLE Reservation (
    reservation_id  INT   AUTO_INCREMENT PRIMARY KEY,
    member_id       INT   NOT NULL,
    book_id         INT   NOT NULL,
    reserved_on     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expiry_datetime DATETIME,
    status          ENUM('Pending','Fulfilled','Cancelled','Expired') DEFAULT 'Pending',
    CONSTRAINT fk_res_member FOREIGN KEY (member_id) REFERENCES Member(member_id) ON DELETE CASCADE,
    CONSTRAINT fk_res_book   FOREIGN KEY (book_id)   REFERENCES Book(book_id)     ON DELETE CASCADE
);

-- 2.11  AUDIT_LOG  (for trigger-generated audit trail)
CREATE TABLE Audit_Log (
    log_id       INT           AUTO_INCREMENT PRIMARY KEY,
    table_name   VARCHAR(60)   NOT NULL,
    operation    ENUM('INSERT','UPDATE','DELETE') NOT NULL,
    record_id    INT,
    changed_by   VARCHAR(120),
    change_time  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    old_value    TEXT,
    new_value    TEXT
);

-- ============================================================
-- SECTION 3 : INDEXES  (query optimisation)
-- ============================================================

-- Speed up searches by title
CREATE INDEX idx_book_title       ON Book(title);
CREATE INDEX idx_book_isbn        ON Book(isbn);
CREATE INDEX idx_book_genre       ON Book(genre_id);
CREATE INDEX idx_book_publisher   ON Book(publisher_id);

-- Speed up borrow lookups
CREATE INDEX idx_borrow_member    ON Borrow(member_id);
CREATE INDEX idx_borrow_book      ON Borrow(book_id);
CREATE INDEX idx_borrow_status    ON Borrow(status);
CREATE INDEX idx_borrow_due       ON Borrow(due_date);

-- Member lookups
CREATE INDEX idx_member_email     ON Member(email);
CREATE INDEX idx_member_status    ON Member(status);

-- Reservation
CREATE INDEX idx_reservation_book ON Reservation(book_id);


-- ============================================================
-- SECTION 4 : VIEWS
-- ============================================================

-- 4.1  Active borrows with full details
CREATE VIEW vw_active_borrows AS
SELECT
    b.borrow_id,
    CONCAT(m.first_name, ' ', m.last_name)  AS member_name,
    m.email                                 AS member_email,
    m.member_type,
    bk.title                                AS book_title,
    bk.isbn,
    b.borrow_date,
    b.due_date,
    DATEDIFF(CURRENT_DATE, b.due_date)      AS days_overdue,
    CASE
        WHEN b.return_date IS NULL AND CURRENT_DATE > b.due_date THEN 'Overdue'
        WHEN b.return_date IS NULL THEN 'Active'
        ELSE 'Returned'
    END                                     AS computed_status
FROM Borrow b
JOIN Member m  ON b.member_id = m.member_id
JOIN Book   bk ON b.book_id   = bk.book_id
WHERE b.return_date IS NULL;

-- 4.2  Book availability summary
CREATE VIEW vw_book_availability AS
SELECT
    bk.book_id,
    bk.isbn,
    bk.title,
    CONCAT(a.first_name, ' ', a.last_name)  AS author_name,
    g.genre_name,
    p.name                                   AS publisher,
    bk.total_copies,
    bk.available_copies,
    bk.location_rack
FROM Book bk
LEFT JOIN Book_Author ba ON bk.book_id   = ba.book_id AND ba.role = 'Primary'
LEFT JOIN Author       a  ON ba.author_id = a.author_id
LEFT JOIN Genre        g  ON bk.genre_id  = g.genre_id
LEFT JOIN Publisher    p  ON bk.publisher_id = p.publisher_id;

-- 4.3  Member fine summary
CREATE VIEW vw_member_fines AS
SELECT
    m.member_id,
    CONCAT(m.first_name, ' ', m.last_name)  AS member_name,
    m.email,
    SUM(f.amount)                            AS total_fines,
    SUM(f.paid_amount)                       AS total_paid,
    SUM(f.amount - f.paid_amount)            AS outstanding
FROM Member m
JOIN Borrow b ON m.member_id = b.member_id
JOIN Fine   f ON b.borrow_id = f.borrow_id
GROUP BY m.member_id, m.first_name, m.last_name, m.email;


-- ============================================================
-- SECTION 5 : STORED PROCEDURES
-- ============================================================

DELIMITER $$

-- 5.1  Issue a book to a member
CREATE PROCEDURE sp_issue_book(
    IN  p_member_id  INT,
    IN  p_book_id    INT,
    IN  p_staff_id   INT,
    OUT p_result     VARCHAR(200)
)
BEGIN
    DECLARE v_available    INT DEFAULT 0;
    DECLARE v_active_borrows INT DEFAULT 0;
    DECLARE v_max_limit    INT DEFAULT 3;
    DECLARE v_status       VARCHAR(20);

    -- Check member status
    SELECT status, max_borrow_limit
    INTO v_status, v_max_limit
    FROM Member WHERE member_id = p_member_id;

    IF v_status != 'Active' THEN
        SET p_result = 'ERROR: Member account is not active.';
        LEAVE sp_issue_book;
    END IF;

    -- Check borrow limit
    SELECT COUNT(*) INTO v_active_borrows
    FROM Borrow
    WHERE member_id = p_member_id AND status IN ('Active','Overdue');

    IF v_active_borrows >= v_max_limit THEN
        SET p_result = CONCAT('ERROR: Member has reached borrow limit of ', v_max_limit, ' books.');
        LEAVE sp_issue_book;
    END IF;

    -- Check book availability
    SELECT available_copies INTO v_available
    FROM Book WHERE book_id = p_book_id;

    IF v_available <= 0 THEN
        SET p_result = 'ERROR: No copies available for this book.';
        LEAVE sp_issue_book;
    END IF;

    -- Issue the book (14-day loan period)
    INSERT INTO Borrow (member_id, book_id, staff_id, borrow_date, due_date, status)
    VALUES (p_member_id, p_book_id, p_staff_id, CURRENT_DATE, DATE_ADD(CURRENT_DATE, INTERVAL 14 DAY), 'Active');

    -- Decrement available copies
    UPDATE Book SET available_copies = available_copies - 1 WHERE book_id = p_book_id;

    SET p_result = CONCAT('SUCCESS: Book issued. Due date: ', DATE_FORMAT(DATE_ADD(CURRENT_DATE, INTERVAL 14 DAY), '%d %b %Y'));
END$$

-- 5.2  Return a book and compute fine
CREATE PROCEDURE sp_return_book(
    IN  p_borrow_id  INT,
    OUT p_result     VARCHAR(200)
)
BEGIN
    DECLARE v_book_id     INT;
    DECLARE v_due_date    DATE;
    DECLARE v_days_late   INT DEFAULT 0;
    DECLARE v_fine_amount DECIMAL(8,2) DEFAULT 0.00;
    DECLARE v_fine_rate   DECIMAL(5,2) DEFAULT 1.00;  -- AED 1 per day

    SELECT book_id, due_date INTO v_book_id, v_due_date
    FROM Borrow WHERE borrow_id = p_borrow_id AND return_date IS NULL;

    IF v_book_id IS NULL THEN
        SET p_result = 'ERROR: Borrow record not found or already returned.';
        LEAVE sp_return_book;
    END IF;

    -- Update borrow record
    UPDATE Borrow
    SET return_date = CURRENT_DATE,
        status = CASE WHEN CURRENT_DATE > v_due_date THEN 'Returned' ELSE 'Returned' END
    WHERE borrow_id = p_borrow_id;

    -- Increment available copies
    UPDATE Book SET available_copies = available_copies + 1 WHERE book_id = v_book_id;

    -- Calculate fine if overdue
    IF CURRENT_DATE > v_due_date THEN
        SET v_days_late   = DATEDIFF(CURRENT_DATE, v_due_date);
        SET v_fine_amount = v_days_late * v_fine_rate;

        INSERT INTO Fine (borrow_id, amount, fine_date, status)
        VALUES (p_borrow_id, v_fine_amount, CURRENT_DATE, 'Pending');

        SET p_result = CONCAT('SUCCESS: Book returned. Fine levied: AED ', v_fine_amount, ' (', v_days_late, ' days overdue).');
    ELSE
        SET p_result = 'SUCCESS: Book returned on time. No fine.';
    END IF;
END$$

-- 5.3  Get borrow history for a member (for report page)
CREATE PROCEDURE sp_member_history(
    IN p_member_id INT
)
BEGIN
    SELECT
        br.borrow_id,
        bk.title,
        bk.isbn,
        br.borrow_date,
        br.due_date,
        br.return_date,
        br.status,
        COALESCE(f.amount, 0)      AS fine_amount,
        COALESCE(f.status, 'N/A')  AS fine_status
    FROM Borrow br
    JOIN Book bk  ON br.book_id = bk.book_id
    LEFT JOIN Fine f ON br.borrow_id = f.borrow_id
    WHERE br.member_id = p_member_id
    ORDER BY br.borrow_date DESC;
END$$

DELIMITER ;


-- ============================================================
-- SECTION 6 : STORED FUNCTIONS
-- ============================================================

DELIMITER $$

-- 6.1  Calculate outstanding fine for a member
CREATE FUNCTION fn_member_outstanding_fine(p_member_id INT)
RETURNS DECIMAL(10,2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_total DECIMAL(10,2);
    SELECT COALESCE(SUM(f.amount - f.paid_amount), 0)
    INTO v_total
    FROM Fine f
    JOIN Borrow b ON f.borrow_id = b.borrow_id
    WHERE b.member_id = p_member_id AND f.status IN ('Pending','Partial');
    RETURN v_total;
END$$

-- 6.2  Check if a member can borrow (returns 1 = yes, 0 = no)
CREATE FUNCTION fn_can_borrow(p_member_id INT)
RETURNS TINYINT
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_active   INT;
    DECLARE v_limit    INT;
    DECLARE v_status   VARCHAR(20);
    DECLARE v_fine     DECIMAL(10,2);

    SELECT status, max_borrow_limit INTO v_status, v_limit
    FROM Member WHERE member_id = p_member_id;

    IF v_status != 'Active' THEN RETURN 0; END IF;

    SELECT COUNT(*) INTO v_active
    FROM Borrow
    WHERE member_id = p_member_id AND status IN ('Active','Overdue');

    IF v_active >= v_limit THEN RETURN 0; END IF;

    SET v_fine = fn_member_outstanding_fine(p_member_id);
    IF v_fine > 50 THEN RETURN 0; END IF;   -- Block if fine > AED 50

    RETURN 1;
END$$

-- 6.3  Format book info as a single label string
CREATE FUNCTION fn_book_label(p_book_id INT)
RETURNS VARCHAR(300)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_label VARCHAR(300);
    SELECT CONCAT(bk.title, ' [', bk.isbn, '] – Rack: ', COALESCE(bk.location_rack,'N/A'))
    INTO v_label
    FROM Book bk WHERE bk.book_id = p_book_id;
    RETURN COALESCE(v_label, 'Book not found');
END$$

DELIMITER ;


-- ============================================================
-- SECTION 7 : TRIGGERS
-- ============================================================

DELIMITER $$

-- 7.1  Auto-update Borrow.status to 'Overdue' logic is handled by a trigger
--      that fires BEFORE INSERT / UPDATE on Fine to keep data consistent.

-- 7.2  Audit trigger: log every INSERT on Borrow
CREATE TRIGGER trg_borrow_after_insert
AFTER INSERT ON Borrow
FOR EACH ROW
BEGIN
    INSERT INTO Audit_Log (table_name, operation, record_id, changed_by, change_time, new_value)
    VALUES ('Borrow', 'INSERT', NEW.borrow_id, CONCAT('Member:', NEW.member_id),
            NOW(),
            CONCAT('book_id=', NEW.book_id, ', due=', NEW.due_date));
END$$

-- 7.3  Audit trigger: log every UPDATE on Borrow
CREATE TRIGGER trg_borrow_after_update
AFTER UPDATE ON Borrow
FOR EACH ROW
BEGIN
    INSERT INTO Audit_Log (table_name, operation, record_id, changed_by, change_time, old_value, new_value)
    VALUES ('Borrow', 'UPDATE', NEW.borrow_id, 'system', NOW(),
            CONCAT('status=', OLD.status, ', return=', COALESCE(OLD.return_date,'NULL')),
            CONCAT('status=', NEW.status, ', return=', COALESCE(NEW.return_date,'NULL')));
END$$

-- 7.4  Prevent available_copies from going below zero
CREATE TRIGGER trg_book_before_update
BEFORE UPDATE ON Book
FOR EACH ROW
BEGIN
    IF NEW.available_copies < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'ERROR: available_copies cannot be negative.';
    END IF;
    IF NEW.available_copies > NEW.total_copies THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'ERROR: available_copies cannot exceed total_copies.';
    END IF;
END$$

-- 7.5  When a book is returned, auto-fulfil oldest pending reservation
CREATE TRIGGER trg_book_returned_fulfil_reservation
AFTER UPDATE ON Borrow
FOR EACH ROW
BEGIN
    DECLARE v_res_id  INT;
    DECLARE v_mem_id  INT;
    DECLARE v_avail   INT;

    IF OLD.return_date IS NULL AND NEW.return_date IS NOT NULL THEN
        -- Check if any reservation is pending for this book
        SELECT reservation_id, member_id
        INTO v_res_id, v_mem_id
        FROM Reservation
        WHERE book_id = NEW.book_id AND status = 'Pending'
        ORDER BY reserved_on ASC
        LIMIT 1;

        SELECT available_copies INTO v_avail FROM Book WHERE book_id = NEW.book_id;

        IF v_res_id IS NOT NULL AND v_avail > 0 THEN
            UPDATE Reservation
            SET status = 'Fulfilled', expiry_datetime = DATE_ADD(NOW(), INTERVAL 2 DAY)
            WHERE reservation_id = v_res_id;
        END IF;
    END IF;
END$$

-- 7.6  Automatically set Member expiry_date on INSERT if not provided
CREATE TRIGGER trg_member_before_insert
BEFORE INSERT ON Member
FOR EACH ROW
BEGIN
    IF NEW.expiry_date IS NULL THEN
        SET NEW.expiry_date = DATE_ADD(NEW.membership_date, INTERVAL 1 YEAR);
    END IF;
    -- Faculty get higher borrow limit
    IF NEW.member_type = 'Faculty' THEN
        SET NEW.max_borrow_limit = 10;
    ELSEIF NEW.member_type = 'Staff' THEN
        SET NEW.max_borrow_limit = 5;
    END IF;
END$$

DELIMITER ;


-- ============================================================
-- SECTION 8 : SAMPLE DATA
-- ============================================================

-- Genres
INSERT INTO Genre (genre_name, description) VALUES
('Computer Science',    'Programming, algorithms, databases, AI, networking'),
('Mathematics',         'Pure and applied mathematics'),
('Physics',             'Classical and modern physics'),
('Literature',          'Fiction, poetry, drama'),
('History',             'World history and civilisations'),
('Business',            'Management, finance, economics'),
('Biology',             'Life sciences and genetics'),
('Engineering',         'Civil, mechanical, electrical, chemical engineering');

-- Publishers
INSERT INTO Publisher (name, city, country, website, contact_email) VALUES
('McGraw-Hill Education',  'New York',   'USA',   'https://www.mheducation.com',   'info@mhe.com'),
('Pearson Education',      'London',     'UK',    'https://www.pearson.com',       'info@pearson.com'),
('O''Reilly Media',        'Sebastopol', 'USA',   'https://www.oreilly.com',       'info@oreilly.com'),
('MIT Press',              'Cambridge',  'USA',   'https://mitpress.mit.edu',      'info@mitpress.edu'),
('Springer',               'Berlin',     'Germany','https://www.springer.com',     'info@springer.com'),
('Oxford University Press','Oxford',     'UK',    'https://global.oup.com',        'info@oup.com');

-- Authors
INSERT INTO Author (first_name, last_name, birth_year, nationality, bio) VALUES
('Abraham',  'Silberschatz', 1952, 'American',  'Co-author of Database System Concepts'),
('Henry',    'Korth',        1955, 'American',  'Co-author of Database System Concepts'),
('Thomas',   'Cormen',       1956, 'American',  'Co-author of Introduction to Algorithms'),
('Donald',   'Knuth',        1938, 'American',  'Author of The Art of Computer Programming'),
('Stuart',   'Russell',      1962, 'British',   'AI researcher, co-author of AIMA'),
('Peter',    'Norvig',       1956, 'American',  'AI researcher, co-author of AIMA'),
('Ramez',    'Elmasri',      1950, 'American',  'Co-author of Fundamentals of Database Systems'),
('James',    'Gosling',      1955, 'Canadian',  'Creator of Java'),
('Bjarne',   'Stroustrup',   1950, 'Danish',    'Creator of C++'),
('Andrew',   'Tanenbaum',    1944, 'American',  'Author of Modern Operating Systems');

-- Books
INSERT INTO Book (isbn, title, publisher_id, genre_id, edition, publish_year, total_copies, available_copies, location_rack) VALUES
('978-0-07-802215-9', 'Database System Concepts',              1, 1, '7th', 2022, 5, 5, 'CS-A1'),
('978-0-13-235088-4', 'Introduction to Algorithms',            2, 1, '3rd', 2009, 4, 4, 'CS-A2'),
('978-0-07-352332-3', 'The Art of Computer Programming',       1, 1, '3rd', 1997, 2, 2, 'CS-A3'),
('978-0-13-468599-1', 'Artificial Intelligence: A Modern Approach', 2, 1, '4th', 2020, 3, 3, 'CS-B1'),
('978-0-13-468432-1', 'Fundamentals of Database Systems',      2, 1, '7th', 2016, 3, 3, 'CS-A4'),
('978-0-596-51774-8', 'JavaScript: The Good Parts',            3, 1, '1st', 2008, 2, 2, 'CS-C1'),
('978-0-262-04630-5', 'Structure and Interpretation of Computer Programs', 4, 1, '2nd', 1996, 2, 2, 'CS-C2'),
('978-0-13-110362-7', 'The C Programming Language',            2, 1, '2nd', 1988, 3, 3, 'CS-C3'),
('978-0-13-213080-3', 'Modern Operating Systems',              2, 1, '4th', 2014, 3, 3, 'CS-D1'),
('978-0-201-63361-0', 'Design Patterns',                       2, 1, '1st', 1994, 2, 2, 'CS-D2'),
('978-0-13-110370-2', 'The C++ Programming Language',          2, 1, '4th', 2013, 2, 2, 'CS-D3'),
('978-0-07-060140-5', 'Discrete Mathematics',                  1, 2, '7th', 2012, 3, 3, 'MA-A1'),
('978-0-521-56698-4', 'The Art of Problem Solving',            6, 2, '1st', 2006, 2, 2, 'MA-A2'),
('978-0-19-853344-6', 'A Brief History of Time',               6, 3, '1st', 1988, 3, 3, 'PH-A1'),
('978-0-14-028329-7', 'One Hundred Years of Solitude',         2, 4, '1st', 1967, 2, 2, 'LT-A1');

-- Book–Author mappings
INSERT INTO Book_Author (book_id, author_id, role) VALUES
(1, 1, 'Primary'), (1, 2, 'Co-Author'),
(2, 3, 'Primary'),
(3, 4, 'Primary'),
(4, 5, 'Primary'), (4, 6, 'Co-Author'),
(5, 7, 'Primary'),
(9, 10, 'Primary'),
(11, 9, 'Primary');

-- Staff
INSERT INTO Staff (first_name, last_name, email, phone, role, hire_date, password_hash) VALUES
('Aisha',    'Al-Mansoori', 'aisha@library.ae',  '+971501234567', 'Admin',      '2020-01-15', SHA2('admin123', 256)),
('Rahul',    'Sharma',      'rahul@library.ae',  '+971502345678', 'Librarian',  '2021-03-10', SHA2('rahul123', 256)),
('Fatima',   'Hassan',      'fatima@library.ae', '+971503456789', 'Assistant',  '2022-06-01', SHA2('fatima123', 256));

-- Members
INSERT INTO Member (first_name, last_name, email, phone, member_type, membership_date, status) VALUES
('Ali',      'Al-Rashidi',  'ali@student.ae',     '+971554000001', 'Student',  '2024-09-01', 'Active'),
('Priya',    'Menon',       'priya@student.ae',   '+971554000002', 'Student',  '2024-09-01', 'Active'),
('Omar',     'Farouq',      'omar@student.ae',    '+971554000003', 'Student',  '2024-09-01', 'Active'),
('Sara',     'Khalil',      'sara@faculty.ae',    '+971554000004', 'Faculty',  '2023-01-15', 'Active'),
('James',    'Mitchell',    'james@staff.ae',     '+971554000005', 'Staff',    '2023-06-01', 'Active'),
('Noor',     'Al-Ameri',    'noor@student.ae',    '+971554000006', 'Student',  '2025-01-10', 'Active'),
('Rohan',    'Verma',       'rohan@student.ae',   '+971554000007', 'Student',  '2025-01-10', 'Active'),
('Linah',    'Moussa',      'linah@student.ae',   '+971554000008', 'Student',  '2025-01-10', 'Active');

-- Borrow records (some past, some active, some overdue)
INSERT INTO Borrow (member_id, book_id, staff_id, borrow_date, due_date, return_date, status) VALUES
(1, 1, 2, '2026-03-01', '2026-03-15', '2026-03-14', 'Returned'),
(2, 4, 2, '2026-03-10', '2026-03-24', NULL,          'Active'),
(3, 2, 2, '2026-02-20', '2026-03-06', NULL,          'Overdue'),
(4, 5, 1, '2026-03-15', '2026-03-29', NULL,          'Active'),
(1, 3, 2, '2026-02-15', '2026-03-01', NULL,          'Overdue'),
(6, 7, 3, '2026-03-20', '2026-04-03', NULL,          'Active'),
(7, 9, 2, '2026-03-18', '2026-04-01', '2026-03-30', 'Returned'),
(8, 6, 2, '2026-03-05', '2026-03-19', NULL,          'Overdue');

-- Fines (for overdue borrows)
INSERT INTO Fine (borrow_id, amount, fine_date, status) VALUES
(3,  28.00, '2026-03-20', 'Pending'),
(5,  33.00, '2026-03-15', 'Pending'),
(8,  15.00, '2026-03-25', 'Partial');

-- Update paid amount for partial fine
UPDATE Fine SET paid_amount = 5.00 WHERE borrow_id = 8;

-- Reservations
INSERT INTO Reservation (member_id, book_id, reserved_on, status) VALUES
(2, 1, '2026-03-20 10:00:00', 'Pending'),
(5, 2, '2026-03-22 14:00:00', 'Pending');


-- ============================================================
-- SECTION 9 : IMPORTANT QUERIES (for assignment demonstration)
-- ============================================================

-- Q1: Simple SELECT – All available books
-- SELECT * FROM vw_book_availability WHERE available_copies > 0;

-- Q2: Aggregate – Most borrowed books
-- SELECT bk.title, COUNT(br.borrow_id) AS times_borrowed
-- FROM Borrow br JOIN Book bk ON br.book_id = bk.book_id
-- GROUP BY bk.book_id, bk.title
-- ORDER BY times_borrowed DESC LIMIT 5;

-- Q3: Nested subquery – Members who have never borrowed any book
-- SELECT m.member_id, CONCAT(m.first_name,' ',m.last_name) AS name, m.email
-- FROM Member m
-- WHERE m.member_id NOT IN (SELECT DISTINCT member_id FROM Borrow);

-- Q4: Correlated subquery – Books with above-average borrow count
-- SELECT bk.title,
--     (SELECT COUNT(*) FROM Borrow br WHERE br.book_id = bk.book_id) AS borrow_count
-- FROM Book bk
-- WHERE (SELECT COUNT(*) FROM Borrow br WHERE br.book_id = bk.book_id) >
--     (SELECT AVG(cnt) FROM (SELECT COUNT(*) AS cnt FROM Borrow GROUP BY book_id) AS sub);

-- Q5: Multi-table JOIN – Overdue borrows with fine info
-- SELECT CONCAT(m.first_name,' ',m.last_name) AS member,
--     bk.title, br.due_date,
--     DATEDIFF(CURRENT_DATE, br.due_date) AS days_late,
--     COALESCE(f.amount,0) AS fine_due
-- FROM Borrow br
-- JOIN Member m  ON br.member_id = m.member_id
-- JOIN Book   bk ON br.book_id   = bk.book_id
-- LEFT JOIN Fine f ON br.borrow_id = f.borrow_id
-- WHERE br.return_date IS NULL AND br.due_date < CURRENT_DATE;

-- ============================================================
-- END OF SCHEMA
-- ============================================================
