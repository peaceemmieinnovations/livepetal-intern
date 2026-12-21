<?php

namespace Database\Seeders\Courses;

class MySqlCourse
{
    public static function definition(): array
    {
        return [
            'title' => 'MySQL and database design',
            'summary' => 'Design tables that protect your data, then query, join, index and transact with confidence.',
            'description' => 'A practical MySQL course built around one running example: students, courses and enrolments at a small training centre. You will design the schema with keys and constraints, normalise it so facts live in exactly one place, answer real questions with SELECT, WHERE, GROUP BY and HAVING, combine tables with joins, make slow queries fast with indexes and EXPLAIN, and protect multi-step changes with transactions. Every lesson includes runnable SQL, expected output, an exercise and a project checkpoint, so by the end you own a small database you designed, queried and defended yourself.',
            'level' => 'intermediate',
            'skill' => 'MySQL',
            'modules' => [
                [
                    'title' => 'Tables, keys and relationships',
                    'minutes' => 50,
                    'body' => <<<'TEXT'
OBJECTIVE
[diagram:/images/lessons/mysql-erd.svg|Students and courses linked many-to-many through enrolments]

Design three related tables for students, courses and enrolments, choose sensible types, and use primary keys, unique constraints and foreign keys so the database itself rejects broken data.

WHY THIS MATTERS
Applications change and imports go wrong, but the database is the last line of defence. If an enrolment can point at a student who does not exist, every report built on it is suspect. Good design makes whole categories of bugs impossible instead of hoping every script remembers every rule.

LEARN
A table stores one kind of thing: students one row per student, courses one row per course, enrolments one row per student joining one course. Each row needs a primary key, a stable unique identifier; use auto-incrementing BIGINT for internal identity and keep human codes such as WEB101 in their own unique column. Match types to data: VARCHAR for short text, DATE for a calendar day, DECIMAL for exact money. Mark columns NOT NULL when a missing value makes the row meaningless. A foreign key declares that a value must exist in another table; ON DELETE RESTRICT is the safe choice for enrolments, so a student with history cannot be deleted. A unique constraint on the pair (student_id, course_id) stops double enrolment, which no single-column key can express. Name things clearly.

WORKED EXAMPLE
Run this in MySQL 8; it builds the schema used throughout the course.

CREATE DATABASE training_centre;
USE training_centre;

CREATE TABLE students (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    joined_on DATE NOT NULL,
    UNIQUE KEY uq_email (email)
) ENGINE = InnoDB;

CREATE TABLE courses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL,
    title VARCHAR(160) NOT NULL,
    credits TINYINT UNSIGNED NOT NULL,
    UNIQUE KEY uq_code (code)
) ENGINE = InnoDB;

CREATE TABLE enrolments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT UNSIGNED NOT NULL,
    course_id BIGINT UNSIGNED NOT NULL,
    enrolled_on DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    grade DECIMAL(5,2) NULL,
    UNIQUE KEY uq_student_course (student_id, course_id),
    CONSTRAINT fk_student
        FOREIGN KEY (student_id) REFERENCES students (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_course
        FOREIGN KEY (course_id) REFERENCES courses (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT chk_status
        CHECK (status IN ('active', 'completed', 'withdrawn')),
    CONSTRAINT chk_grade
        CHECK (grade IS NULL OR (grade >= 0 AND grade <= 100))
) ENGINE = InnoDB;

INSERT INTO students (full_name, email, joined_on) VALUES
    ('Adaeze Okafor', 'adaeze@example.com', '2026-01-05'),
    ('Tunde Bello', 'tunde@example.com', '2026-01-06'),
    ('Maryam Yusuf', 'maryam@example.com', '2026-01-12'),
    ('Chinedu Eze', 'chinedu@example.com', '2026-02-02');

INSERT INTO courses (code, title, credits) VALUES
    ('WEB101', 'Introduction to the Web', 3),
    ('DB201', 'MySQL and Database Design', 4),
    ('PY150', 'Python Foundations', 3);

INSERT INTO enrolments (student_id, course_id, enrolled_on, status, grade) VALUES
    (1, 1, '2026-01-10', 'completed', 88.00),
    (1, 2, '2026-02-01', 'active', NULL),
    (2, 2, '2026-02-01', 'active', NULL),
    (3, 2, '2026-02-03', 'active', NULL),
    (3, 3, '2026-02-03', 'completed', 76.50),
    (4, 1, '2026-02-05', 'withdrawn', NULL);

Now try to break it on purpose:

INSERT INTO enrolments (student_id, course_id, enrolled_on)
VALUES (99, 2, '2026-02-10');

Expected output: ERROR 1452 (23000): Cannot add or update a child row: a foreign key constraint fails. That error is success: the database refused an enrolment for a nonexistent student, as it will from every application, forever.

STEP BY STEP
1. Give each kind of thing its own table.
2. Decide each primary key and which columns must never be empty.
3. Add unique constraints for natural identifiers: email, course code.
4. Connect tables with foreign keys; choose delete behaviour deliberately.
5. Insert sample rows, then run deliberately bad inserts and read the errors.

EXERCISE
Add a lecturers table (id, full_name, unique email) and a lecturer_id foreign key on courses restricting deletion. Assign DB201 to a lecturer, prove deleting them fails, and explain the error in one sentence.

PROJECT CHECKPOINT
Save your CREATE TABLE statements as schema.sql; every later lesson builds on this schema, so treat it as the rebuildable source of truth.

COMMON MISTAKES
Storing comma-separated course codes in one column makes searching and constraints nearly impossible. Using email as primary key couples identity to something people change. Forgetting NOT NULL admits half-finished rows. Casual ON DELETE CASCADE can erase years of history. Testing only with good data proves nothing: always try the bad insert.

RESOURCES
MySQL CREATE TABLE reference: https://dev.mysql.com/doc/refman/8.4/en/create-table.html
InnoDB foreign key constraints: https://dev.mysql.com/doc/refman/8.4/en/innodb-foreign-key-constraints.html
MySQL data types: https://dev.mysql.com/doc/refman/8.4/en/data-types.html

DELIVERABLE
schema.sql with your tables, sample inserts, and a note listing each constraint and the bad data it prevents.

CHECK YOURSELF
Why is (student_id, course_id) unique as a pair rather than each column alone? What does ON DELETE RESTRICT protect? Which columns are NOT NULL, and what would NULL mean in each nullable one?
TEXT,
                ],
                [
                    'title' => 'Normalisation without tears',
                    'minutes' => 55,
                    'body' => <<<'TEXT'
OBJECTIVE
By the end of this lesson you can spot repeated facts in a table, explain first, second and third normal form in plain language, and refactor a messy spreadsheet-style table into clean related tables without losing information.

WHY THIS MATTERS
Duplicated facts eventually disagree. If a student's email is copied onto every enrolment row, updating nine copies and missing the tenth creates two truths. Normalisation stores each fact once, in the table it belongs to, so updates happen in one place and contradictions cannot sneak in.

LEARN
Imagine one wide table: student_name, student_email, course_code, course_title, enrolled_on, grade. It looks convenient and is quietly dangerous. First normal form (1NF): every cell holds one atomic value, no comma lists, no course_1 and course_2 columns. Second normal form (2NF): with a composite key such as (student_id, course_id), every non-key column must depend on the whole key. course_title depends only on course_id, so it belongs in courses. Third normal form (3NF): non-key columns must depend on the key and nothing else; lecturer_name beside lecturer_id in courses breaks it, because the name depends on the lecturer. The practical test: if this fact changes, how many rows must I update? More than one means it probably lives in the wrong table. Facts about the pairing itself, enrolled_on, status and grade, correctly stay in enrolments. Denormalising later for a measured performance reason is legitimate; starting messy because joins feel hard is not.

WORKED EXAMPLE
Here is the messy version, then the refactor you already built in lesson one, then proof that no information was lost.

CREATE TABLE enrolments_messy (
    student_name VARCHAR(120),
    student_email VARCHAR(190),
    course_code VARCHAR(20),
    course_title VARCHAR(160),
    enrolled_on DATE,
    grade DECIMAL(5,2)
);

INSERT INTO enrolments_messy VALUES
    ('Adaeze Okafor', 'adaeze@example.com', 'WEB101', 'Introduction to the Web', '2026-01-10', 88.00),
    ('Adaeze Okafor', 'adaeze@example.com', 'DB201', 'MySQL and Database Design', '2026-02-01', NULL),
    ('Tunde Bello', 'tunde@example.com', 'DB201', 'MySQL and Database Design', '2026-02-01', NULL),
    ('Maryam Yusuf', 'maryam@example.com', 'DB201', 'MySQL and Database Design', '2026-02-03', NULL);

Notice Adaeze's email twice and the DB201 title three times. Rename the course and you must find every row. In the normalised schema the title lives once in courses, so the rename is one statement:

UPDATE courses
SET title = 'MySQL and Database Design (2026 edition)'
WHERE code = 'DB201';

Expected output: Query OK, 1 row affected. One row, because the fact lives in one place. To prove the normalised tables can rebuild the original view, join them back together:

SELECT s.full_name, s.email, c.code, c.title, e.enrolled_on, e.grade
FROM enrolments AS e
JOIN students AS s ON s.id = e.student_id
JOIN courses AS c ON c.id = e.course_id
ORDER BY e.id;

Expected output begins:
Adaeze Okafor | adaeze@example.com | WEB101 | Introduction to the Web | 2026-01-10 | 88.00
Adaeze Okafor | adaeze@example.com | DB201 | MySQL and Database Design (2026 edition) | 2026-02-01 | NULL
Every fact from the messy table is still reachable, but each is stored exactly once.

STEP BY STEP
1. For each column ask: is this fact about a student, a course, or the pairing?
2. Check 1NF: one value per cell, no lists or repeating groups.
3. Check 2NF: move columns depending on only part of a composite key.
4. Check 3NF: move columns depending on another non-key column.
5. Rebuild the original view with joins to prove nothing was lost.

EXERCISE
Record each student's city and its region, plus each course's department and department head. Decide where these facts belong, create departments, add foreign keys, and explain why region on students breaks 3NF.

PROJECT CHECKPOINT
Add a short design note to schema.sql explaining, for each table, what one row means and which facts it owns. If you cannot state what one row means in a single sentence, the table is probably doing two jobs.

COMMON MISTAKES
Splitting so aggressively that every query needs six joins is over-engineering; 3NF is the usual target. Keeping a convenient copy 'just for display' goes stale. Normalisation is not a performance enemy: fewer repeated bytes often means smaller, faster tables. Reporting tables may denormalise deliberately, but know the trade-off.

RESOURCES
MySQL JOIN syntax: https://dev.mysql.com/doc/refman/8.4/en/join.html
InnoDB table design notes: https://dev.mysql.com/doc/refman/8.4/en/innodb-storage-engine.html
CREATE TABLE reference: https://dev.mysql.com/doc/refman/8.4/en/create-table.html

DELIVERABLE
Your departments table and foreign keys, plus the design note in schema.sql stating what one row of each table means.

CHECK YOURSELF
In the messy table, which columns violate 2NF and which idea does 3NF add? If a student's email changes, how many rows update in each design? Which enrolment columns correctly stay in enrolments, and why?
TEXT,
                ],
                [
                    'title' => 'Queries that answer real questions',
                    'minutes' => 60,
                    'body' => <<<'TEXT'
OBJECTIVE
By the end of this lesson you can answer real questions from the training centre data using SELECT with WHERE, ORDER BY, LIMIT, aggregate functions, GROUP BY and HAVING, and you can explain the difference between filtering rows and filtering groups.

WHY THIS MATTERS
Data you cannot question is just storage. The manager will ask: who is actively enrolled, which courses are filling up, what is the average grade per course? Each maps to a pattern: filter rows, group them, summarise each group, filter the summaries, sort. Master those moves and most reporting questions need no spreadsheet export.

LEARN
MySQL conceptually processes FROM, then WHERE, GROUP BY, HAVING, SELECT, ORDER BY, LIMIT, whatever order you write them in. That explains surprises: WHERE cannot see SELECT aliases, and HAVING exists because WHERE runs before groups exist. WHERE filters rows with AND, OR, IN, BETWEEN, LIKE and IS NULL; remember NULL means unknown, so grade = NULL never matches, write grade IS NULL. Aggregates collapse rows: COUNT(*) counts rows, COUNT(column) counts non-NULL values, SUM and AVG ignore NULLs, MIN and MAX find extremes. GROUP BY buckets rows, for example per course, so aggregates compute per bucket. Every selected column should be grouped or aggregated; ONLY_FULL_GROUP_BY, on by default, refuses otherwise, protecting you from arbitrary values. ORDER BY plus LIMIT answers 'top three' questions. Alias outputs with AS so they read like answers.

WORKED EXAMPLE
Question one: which students joined in January 2026, earliest first?

SELECT id, full_name, email, joined_on
FROM students
WHERE joined_on >= '2026-01-01' AND joined_on < '2026-02-01'
ORDER BY joined_on, full_name;

Expected output:
1 | Adaeze Okafor | adaeze@example.com | 2026-01-05
2 | Tunde Bello | tunde@example.com | 2026-01-06
3 | Maryam Yusuf | maryam@example.com | 2026-01-12
Writing the range as >= start AND < next month is safer than BETWEEN with dates, because it still works if the column later gains a time component.

Question two: how many enrolments does each status have, and what is the average grade where grades exist?

SELECT status,
       COUNT(*) AS enrolments,
       COUNT(grade) AS graded,
       ROUND(AVG(grade), 2) AS average_grade
FROM enrolments
GROUP BY status
ORDER BY status;

Expected output:
active | 3 | 0 | NULL
completed | 2 | 2 | 82.25
withdrawn | 1 | 0 | NULL
COUNT(*) counts every row in the group, COUNT(grade) skips NULL grades, and AVG over no values is NULL rather than zero, which honestly says "no data yet".

Question three: which courses have at least two active enrolments? The condition is about a group total, so it belongs in HAVING:

SELECT course_id, COUNT(*) AS active_enrolments
FROM enrolments
WHERE status = 'active'
GROUP BY course_id
HAVING COUNT(*) >= 2
ORDER BY active_enrolments DESC;

Expected output: one row, course_id 2 with 3 active enrolments. WHERE first kept only active rows, GROUP BY bucketed them by course, and HAVING discarded buckets that were too small.

STEP BY STEP
1. Restate the question and name the table that holds the answer.
2. Decide row filters and put them in WHERE.
3. Decide the grouping: one output row per what? That is your GROUP BY.
4. Choose aggregates and alias them clearly.
5. Add HAVING only for conditions on group results, then ORDER BY and LIMIT.

EXERCISE
Write three queries: students whose email contains example.com sorted by name; the highest and lowest grade among completed enrolments; and courses (by course_id) whose average completed grade is at least 80. Run each, record the output, and note which clause did the filtering in the third query.

PROJECT CHECKPOINT
Save your working queries in a file called reports.sql with a comment above each one stating the business question it answers. A query without its question is hard to trust or maintain later.

COMMON MISTAKES
= NULL instead of IS NULL silently returns nothing. Aggregate conditions in WHERE error, because groups do not exist yet. Bare ungrouped columns mislead. LIMIT without ORDER BY makes 'top three' arbitrary. Recording ungraded work as 0 instead of NULL drags averages down.

RESOURCES
SELECT statement reference: https://dev.mysql.com/doc/refman/8.4/en/select.html
Aggregate functions: https://dev.mysql.com/doc/refman/8.4/en/group-by-functions.html
Date and time functions: https://dev.mysql.com/doc/refman/8.4/en/date-and-time-functions.html

DELIVERABLE
reports.sql containing at least six commented queries, including the three from the exercise, each with its expected output noted in a comment.

CHECK YOURSELF
Why does the active-enrolments question need both WHERE and HAVING? What is the difference between COUNT(*) and COUNT(grade) in the status report? Why is a half-open date range safer than BETWEEN?
TEXT,
                ],
                [
                    'title' => 'Joins explained with data',
                    'minutes' => 55,
                    'body' => <<<'TEXT'
OBJECTIVE
By the end of this lesson you can combine students, courses and enrolments with INNER JOIN and LEFT JOIN, predict how many rows a join will return before running it, and find records that have no match on the other side.

WHY THIS MATTERS
Normalisation scattered facts across tables; joins put the story back together. Almost every class list, invoice and report is a join in friendly clothing. The wrong join type quietly drops people, which is how a student with no enrolments vanishes from a report unnoticed.

LEARN
A join pairs rows using a condition, usually foreign key equals primary key. INNER JOIN keeps only matches on both sides: a student with no enrolments disappears. LEFT JOIN keeps every left-table row, filling the right side with NULLs, right for 'all students, with enrolments if any'. RIGHT JOIN mirrors it and is rarely needed; swap tables and use LEFT JOIN instead. Qualify columns with aliases such as s.full_name, because id exists everywhere. Join conditions belong in ON, row filters in WHERE, and with outer joins that distinction matters: filtering the right table in WHERE can discard the NULL-filled rows and silently turn LEFT JOIN into INNER JOIN. To find unmatched rows, LEFT JOIN then test WHERE right.id IS NULL. Row counts multiply across one-to-many joins: students joined to enrolments gives one row per enrolment, so use COUNT(DISTINCT s.id) when counting students after such a join.

WORKED EXAMPLE
The class list for DB201, showing names instead of ids:

SELECT s.full_name, s.email, e.enrolled_on, e.status
FROM enrolments AS e
JOIN students AS s ON s.id = e.student_id
JOIN courses AS c ON c.id = e.course_id
WHERE c.code = 'DB201'
ORDER BY s.full_name;

Expected output:
Adaeze Okafor | adaeze@example.com | 2026-02-01 | active
Maryam Yusuf | maryam@example.com | 2026-02-03 | active
Tunde Bello | tunde@example.com | 2026-02-01 | active
Three rows, one per enrolment, exactly as predicted from the sample data.

Now every student with their enrolment count, including anyone with none. First add a fifth student with no enrolments:

INSERT INTO students (full_name, email, joined_on)
VALUES ('Fatima Bello', 'fatima@example.com', '2026-02-08');

SELECT s.full_name, COUNT(e.id) AS enrolment_count
FROM students AS s
LEFT JOIN enrolments AS e ON e.student_id = s.id
GROUP BY s.id, s.full_name
ORDER BY s.full_name;

Expected output:
Adaeze Okafor | 2
Chinedu Eze | 1
Fatima Bello | 0
Maryam Yusuf | 2
Tunde Bello | 1
COUNT(e.id) is essential here: COUNT(*) would count Fatima's NULL-filled row as 1, while COUNT(e.id) counts only real enrolments and correctly returns 0.

Finally, find students who have never enrolled, the classic anti-join:

SELECT s.full_name, s.email
FROM students AS s
LEFT JOIN enrolments AS e ON e.student_id = s.id
WHERE e.id IS NULL;

Expected output: one row, Fatima Bello. The same pattern finds courses nobody has taken or products never ordered.

STEP BY STEP
1. Name the tables and connecting keys before writing SQL.
2. Must unmatched rows survive? If yes, LEFT JOIN from the complete table.
3. Write ON as foreign key equals primary key, aliases everywhere.
4. Predict the row count from sample data; run and compare.
5. Add WHERE filters last; check they do not destroy outer-join rows.

EXERCISE
List every course with its active enrolment count, including zero, ordered by count descending. Then list courses with no enrolments at all. Predict both outputs before running them.

PROJECT CHECKPOINT
Add the class-list, per-student count and per-course count queries to reports.sql with comments. Your report file now answers questions that span all three tables, which is the whole point of the normalised design.

COMMON MISTAKES
Forgetting ON creates a Cartesian product pairing every row with every other. INNER JOIN for an 'everyone' report drops unmatched people. Filtering the right table in WHERE removes the rows LEFT JOIN kept. COUNT(*) after an outer join turns zeros into ones. Joining two one-to-many tables at once multiplies rows and corrupts SUM without DISTINCT or subqueries.

RESOURCES
JOIN clause reference: https://dev.mysql.com/doc/refman/8.4/en/join.html
SELECT statement reference: https://dev.mysql.com/doc/refman/8.4/en/select.html
Aggregate functions: https://dev.mysql.com/doc/refman/8.4/en/group-by-functions.html

DELIVERABLE
The two exercise queries added to reports.sql, each with your predicted output, the actual output, and one sentence explaining any difference.

CHECK YOURSELF
Why does Fatima appear in the LEFT JOIN count but not in an INNER JOIN class list? What does WHERE e.id IS NULL select, and why does it work? When would you reach for COUNT(DISTINCT ...)?
TEXT,
                ],
                [
                    'title' => 'Indexes and slow queries',
                    'minutes' => 65,
                    'body' => <<<'TEXT'
OBJECTIVE
Explain what an index does, read EXPLAIN well enough to spot a full table scan, and add a composite index matching a real query pattern without indexing everything.

WHY THIS MATTERS
A query instant on six enrolments can take minutes on six million. Indexes keep lookups fast as tables grow, but each costs disk and slows inserts and updates. Professional work means measuring first, indexing for queries you actually run, and proving the improvement.

LEARN
An index is a sorted B-tree structure letting MySQL find rows by value without reading the whole table, like a book index. Primary keys, unique constraints and foreign key columns already have indexes. Without a useful index MySQL does a full table scan. EXPLAIN shows the chosen plan: type ALL means full scan, ref or range means an index is used; key names the index, rows estimates rows examined, Extra flags Using filesort or Using temporary. Estimates are not exact, but compare plans well. A composite index serves leftmost prefixes: (course_id, status, enrolled_on) helps filtering by course, by course and status, or all three, but not status alone. Order columns equality first, range or sorting column last; matching ORDER BY avoids a separate sort. Functions defeat indexes: WHERE YEAR(enrolled_on) = 2026 cannot use one, the equivalent range can. If half the table matches, scanning may genuinely be cheaper and MySQL may ignore your index, correctly.

WORKED EXAMPLE
The sample is tiny, so insert 20,000 students with a recursive common table expression:

WITH RECURSIVE seq (n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM seq WHERE n < 20000
)
INSERT INTO students (full_name, email, joined_on)
SELECT CONCAT('Student ', n),
       CONCAT('student', n, '@example.com'),
       DATE_ADD('2025-01-01', INTERVAL (n MOD 365) DAY)
FROM seq;

You may first need SET SESSION cte_max_recursion_depth = 25000; (default limit 1000). Now compare two lookups:

EXPLAIN SELECT * FROM students WHERE email = 'student15000@example.com';
EXPLAIN SELECT * FROM students WHERE full_name = 'Student 15000';

Expected output: the email query shows type const or ref with key uq_email and rows 1, because the unique constraint built an index. The full_name query shows type ALL, key NULL and rows around 20000, a full scan, because no index covers full_name. Add one and re-check:

CREATE INDEX idx_full_name ON students (full_name);
EXPLAIN SELECT * FROM students WHERE full_name = 'Student 15000';

Expected output: type ref, key idx_full_name, rows 1. Same result set, a fraction of the work.

Now a composite index for the class-list pattern, active enrolments for one course in date order:

CREATE INDEX idx_course_status_date
    ON enrolments (course_id, status, enrolled_on);

EXPLAIN SELECT student_id, enrolled_on
FROM enrolments
WHERE course_id = 2 AND status = 'active'
ORDER BY enrolled_on;

Expected output: key idx_course_status_date, type ref, no Using filesort, because the index stores rows in enrolled_on order within course and status. Afterwards clean up: DELETE FROM students WHERE email LIKE 'student%@example.com';

STEP BY STEP
1. Reproduce the slow query and time it first.
2. EXPLAIN it: look for type ALL, large rows, filesorts.
3. SHOW INDEX FROM table_name; before adding anything.
4. Equality columns first, range or sort column last.
5. Re-run EXPLAIN and the query; confirm both improved.

EXERCISE
EXPLAIN enrolment filters by status alone, then course_id alone; explain which indexes apply and why. Rewrite WHERE YEAR(joined_on) = 2026 as a range and compare plans.

PROJECT CHECKPOINT
Comment in reports.sql each index and the query pattern it serves. An index without a named query is a removal candidate.

COMMON MISTAKES
Indexing every column slows writes and bloats storage. Duplicate indexes on columns already covered by a unique constraint or composite prefix waste space. Functions on indexed columns, or comparing text to numbers, defeat index use. EXPLAIN rows are estimates, not exact counts. Optimise the query that runs every second before the monthly one.

RESOURCES
How MySQL uses indexes: https://dev.mysql.com/doc/refman/8.4/en/mysql-indexes.html
EXPLAIN output format: https://dev.mysql.com/doc/refman/8.4/en/explain-output.html
CREATE INDEX reference: https://dev.mysql.com/doc/refman/8.4/en/create-index.html

DELIVERABLE
Before-and-after EXPLAIN output for one query you improved, saved in reports.sql with a comment naming the index you added and the pattern it serves.

CHECK YOURSELF
What does type ALL mean, and when is it still right? Why can (course_id, status) not help a status-only filter? Why does the range rewrite use an index when the function version cannot?
TEXT,
                ],
                [
                    'title' => 'Transactions and data safety',
                    'minutes' => 50,
                    'body' => <<<'TEXT'
OBJECTIVE
By the end of this lesson you can wrap multi-step changes in a transaction, commit or roll back deliberately, explain the ACID properties in plain language, and use row locking to stop two processes from corrupting the same record.

WHY THIS MATTERS
Real operations are rarely one statement. Enrolling might insert an enrolment, decrement seats and record payment. A crash halfway must not leave payment without enrolment, or a seat taken by nobody. Transactions make statements succeed or fail as one unit: the difference between a database you trust and one you apologise for.

LEARN
START TRANSACTION begins; COMMIT makes changes permanent, ROLLBACK undoes everything since the start. InnoDB supports transactions, MyISAM does not, so always specify ENGINE = InnoDB. ACID summarises the guarantees. Atomicity: all statements happen or none. Consistency: constraints still hold at commit. Isolation: concurrent transactions do not see half-finished work; MySQL's default REPEATABLE READ gives a consistent snapshot of rows read. Durability: once COMMIT succeeds, changes survive a crash via the redo log. SELECT ... FOR UPDATE locks rows read, so you can check a seat count and write it back without a race. Keep transactions short and never wait for user input inside one; open transactions hold locks and block cleanup. DDL such as CREATE TABLE causes an implicit commit and does not roll back. Transactions do not replace tested backups or least-privilege accounts.

WORKED EXAMPLE
Suppose DB201 has limited seats. Add a seats column, then enrol a student only if a seat remains, all inside one transaction:

ALTER TABLE courses ADD COLUMN seats_available INT NOT NULL DEFAULT 30;
UPDATE courses SET seats_available = 1 WHERE code = 'DB201';

START TRANSACTION;

SELECT id, seats_available
FROM courses
WHERE code = 'DB201'
FOR UPDATE;

Expected output: id 2, seats_available 1, and that row is now locked until you commit or roll back. Because a seat exists, proceed:

INSERT INTO enrolments (student_id, course_id, enrolled_on, status)
VALUES (5, 2, '2026-02-09', 'active');

UPDATE courses
SET seats_available = seats_available - 1
WHERE id = 2 AND seats_available > 0;

COMMIT;

Expected output: each statement reports Query OK, 1 row affected, and after COMMIT both changes are permanent together. The extra seats_available > 0 guard means the update itself refuses to drive seats negative even if your earlier check raced. Verify with SELECT code, seats_available FROM courses WHERE code = 'DB201'; which now shows 0.

Now prove rollback works. Start again, change something, and abandon it:

START TRANSACTION;
UPDATE courses SET seats_available = 99 WHERE code = 'DB201';
SELECT seats_available FROM courses WHERE code = 'DB201';
ROLLBACK;
SELECT seats_available FROM courses WHERE code = 'DB201';

Expected output: the first SELECT inside the transaction shows 99, because you see your own uncommitted work. After ROLLBACK, the second SELECT shows 0 again. Nothing was saved, exactly as if the update never happened. If Fatima, student 5, had already been enrolled in DB201, the INSERT would fail on the unique constraint, and the correct response is ROLLBACK so the seat count is not decremented for an enrolment that does not exist.

STEP BY STEP
1. Identify statements that must succeed or fail together.
2. START TRANSACTION; lock decision rows with SELECT ... FOR UPDATE.
3. Make changes, checking affected-row counts.
4. COMMIT only if all succeeded; ROLLBACK on any error.
5. Verify final state with a fresh SELECT.

EXERCISE
Transfer Maryam from PY150 to WEB101 in one transaction: withdraw the old enrolment, insert the new, commit. Repeat with a deliberate double enrolment and show rollback leaves her enrolments untouched.

PROJECT CHECKPOINT
Add your enrol-with-seat-check transaction to reports.sql as the centre's official enrolment procedure, with comments explaining each step. Your project now covers design, querying, performance and safe writes.

COMMON MISTAKES
Autocommit is on by default, so without START TRANSACTION each statement commits immediately and nothing can roll back. Holding a transaction open while waiting for a person blocks everyone. Updating rows in inconsistent orders invites deadlocks; MySQL kills one transaction, so retry it. Assuming DDL rolls back surprises. Catching an error but committing anyway makes atomicity a suggestion.

RESOURCES
InnoDB transaction model: https://dev.mysql.com/doc/refman/8.4/en/innodb-transaction-model.html
COMMIT and ROLLBACK reference: https://dev.mysql.com/doc/refman/8.4/en/commit.html
SELECT ... FOR UPDATE locking reads: https://dev.mysql.com/doc/refman/8.4/en/innodb-locking-reads.html

DELIVERABLE
The enrolment transaction and the transfer exercise in reports.sql, with outputs showing one commit and one rollback, plus two sentences on what each ACID property protected.

CHECK YOURSELF
What happens to the seat count if the enrolment INSERT fails and you roll back? Why does SELECT ... FOR UPDATE matter when two people enrol for the last seat at the same moment? Which of your statements would cause an implicit commit?
TEXT,
                ],
                [
                    'title' => 'Capstone: design and defend a production schema',
                    'minutes' => 110,
                    'body' => <<<'TEXT'
OBJECTIVE
Design, build and defend a production schema for the growing training centre: payments, waitlist, attendance and audit trail. Justify every table, key, constraint and index, then prove it survives bad data and concurrent use.

WHY THIS MATTERS
A schema that works for a class demo can fail quietly in production. Double-recorded money, oversold seats, deleted history and full-table reports all begin as design choices. Defending a schema means showing rerunnable evidence before those failures happen.

LEARN
Start from questions, not tables. Keep payments separate from enrolments because one enrolment may have several payments, refunds and retries; store amount as DECIMAL, currency explicitly, and a unique provider reference so a retried webhook cannot double-record money. Waitlist is enrolment status plus queued_at, not a duplicate table. Attendance is unique on (session_id, student_id). Audit rows are append-only: who, what, when, before/after. Prefer RESTRICT over CASCADE for financial and historical records. Add indexes from measured queries with EXPLAIN, not guesses. Migrate as expand, backfill, contract so old and new code coexist. Use least-privilege accounts, timed backup restores, and a rollback note per migration.

WORKED EXAMPLE
A payment that cannot be recorded twice:
CREATE TABLE payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    enrolment_id BIGINT UNSIGNED NOT NULL,
    provider VARCHAR(40) NOT NULL,
    provider_ref VARCHAR(120) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    UNIQUE KEY uq_provider_ref (provider, provider_ref),
    CONSTRAINT fk_payment_enrolment FOREIGN KEY (enrolment_id)
        REFERENCES enrolments (id) ON DELETE RESTRICT,
    CONSTRAINT chk_pay_status CHECK (status IN ('pending','paid','failed','refunded'))
) ENGINE = InnoDB;
Insert the same provider_ref twice: the second fails with error 1062, proving idempotency. Then race two seat transactions for the last seat; one commits, the other waitlists. Keep both outputs as evidence.

STEP BY STEP
1. Rank the operations and reports needed; sketch entities, relationships and cardinality.
2. Normalise to third normal form; justify any exception.
3. Add keys, unique constraints, checks and foreign keys with chosen delete behaviour.
4. Seed realistic volume; index only what EXPLAIN proves slow.
5. Test bad inserts, duplicate payments and concurrent seat claims.
6. Write migrations with rollback, restore a backup to a scratch database, then defend three decisions under questioning.

EXERCISE
A partner wants comma-separated courses, withdrawn students deleted, and refunds updated in place. Write a one-page rebuttal: the failure each shortcut causes, the test exposing it, and the design you would ship.

PROJECT CHECKPOINT
schema.sql rebuilds the database from empty, reports.sql answers the ranked questions, and a design note records each decision, alternative and evidence, reproducible without asking you anything.

COMMON MISTAKES
Designing tables before questions stores reports nobody needs. Indexing everything slows writes. CASCADE feels tidy until finance asks where last term went. Money in FLOAT invites rounding disputes. Backups never restored are hopes. Defending with opinion instead of a failing insert, an EXPLAIN plan or a concurrency test convinces nobody.

RESOURCES
MySQL optimisation and indexes: https://dev.mysql.com/doc/refman/8.4/en/optimization-indexes.html
InnoDB locking reads: https://dev.mysql.com/doc/refman/8.4/en/innodb-locking-reads.html
Backup and recovery: https://dev.mysql.com/doc/refman/8.4/en/backup-and-recovery.html
Online DDL: https://dev.mysql.com/doc/refman/8.4/en/innodb-online-ddl-operations.html

DELIVERABLE
schema.sql, seed data, reports.sql, migration and rollback notes, backup-restore evidence, and a design defence covering payments, waitlist, attendance, audit, indexing and deletion policy, each tied to a test result.

CHECK YOURSELF
Why is provider_ref unique with provider rather than alone? Which records must never cascade-delete, and why? Which index did EXPLAIN justify, and what did it cost writes? How would you add an enrolment status without downtime?
TEXT,
                ],
            ],
            'quiz' => [
                [
                    'question' => 'Why make (student_id, course_id) a unique pair on enrolments instead of making each column unique on its own?',
                    'options' => [
                        'Unique pairs are faster than single-column unique keys',
                        'A student may take many courses and a course may have many students, but the same pairing should happen only once',
                        'MySQL requires every foreign key to be unique',
                        'It prevents students from ever withdrawing',
                    ],
                    'correctIndex' => 1,
                    'explanation' => 'Each column alone repeats legitimately: Adaeze takes two courses and DB201 has three students. The combination is what must not repeat, so the unique constraint belongs on the pair.',
                ],
                [
                    'question' => 'An enrolment insert with student_id 99 fails with a foreign key error. What does that tell you?',
                    'options' => [
                        'The students table is full',
                        'Student 99 exists but is inactive',
                        'No student with id 99 exists, so the database refused an orphan enrolment',
                        'The enrolments table needs an index',
                    ],
                    'correctIndex' => 2,
                    'explanation' => 'The foreign key guarantees every enrolment points at a real student. Error 1452 is the constraint doing its job, protecting every future report from a dangling reference.',
                ],
                [
                    'question' => 'A table keyed by (student_id, course_id) also stores course_title. Which normal form does this break, and why?',
                    'options' => [
                        'First normal form, because titles contain spaces',
                        'Second normal form, because course_title depends only on course_id, part of the key',
                        'Third normal form, because titles can change',
                        'None, as long as the title is short',
                    ],
                    'correctIndex' => 1,
                    'explanation' => '2NF requires non-key columns to depend on the whole key. The title is a fact about the course alone, so it belongs in courses, stored once, not repeated on every enrolment row.',
                ],
                [
                    'question' => 'Courses stores lecturer_id and also lecturer_name copied from the lecturers table. What is the problem?',
                    'options' => [
                        'Names are too long for an index',
                        'It breaks third normal form: the name depends on the lecturer, not on the course key, so the copies can disagree',
                        'Foreign keys cannot sit beside text columns',
                        'It makes SELECT statements invalid',
                    ],
                    'correctIndex' => 1,
                    'explanation' => '3NF says non-key columns must depend on the key and nothing else. If a lecturer changes their name, every copied row must be found and updated, and any missed copy becomes a second, wrong truth.',
                ],
                [
                    'question' => 'You need courses with at least two active enrolments. Where does the "at least two" condition belong?',
                    'options' => [
                        'In WHERE, as COUNT(*) >= 2',
                        'In HAVING, because it filters groups after GROUP BY has formed them',
                        'In ORDER BY',
                        'In LIMIT',
                    ],
                    'correctIndex' => 1,
                    'explanation' => 'WHERE filters individual rows before grouping, so aggregates do not exist yet. HAVING runs after GROUP BY and filters the group totals, while WHERE still handles the row-level status = active filter.',
                ],
                [
                    'question' => 'In the status report, COUNT(*) returned 3 for active enrolments but COUNT(grade) returned 0. Why?',
                    'options' => [
                        'COUNT(grade) only counts grades above zero',
                        'COUNT(*) counts every row, while COUNT(grade) counts only non-NULL grades, and active enrolments are ungraded',
                        'The query grouped incorrectly',
                        'Grades are stored as text',
                    ],
                    'correctIndex' => 1,
                    'explanation' => 'COUNT(column) skips NULLs by design. Active enrolments have NULL grades, so the honest answer is three enrolments, none graded yet, and an average of NULL rather than a misleading zero.',
                ],
                [
                    'question' => 'Fatima has no enrolments. Which query still lists her with a count of 0?',
                    'options' => [
                        'INNER JOIN enrolments with COUNT(*)',
                        'LEFT JOIN enrolments with COUNT(e.id)',
                        'LEFT JOIN enrolments with COUNT(*)',
                        'INNER JOIN enrolments with COUNT(e.id)',
                    ],
                    'correctIndex' => 1,
                    'explanation' => 'LEFT JOIN keeps Fatima with NULLs on the enrolment side, and COUNT(e.id) counts only real enrolment ids, giving 0. COUNT(*) would count her NULL-filled row as 1, and INNER JOIN would drop her entirely.',
                ],
                [
                    'question' => 'EXPLAIN shows type ALL and key NULL for a lookup by full_name on a 20,000-row students table. What is happening?',
                    'options' => [
                        'MySQL is using the primary key',
                        'The query returns all columns, which is always slow',
                        'No index covers full_name, so MySQL scans the whole table testing every row',
                        'The table needs to be normalised further',
                    ],
                    'correctIndex' => 2,
                    'explanation' => 'Type ALL means a full table scan. The email lookup was fast because the unique constraint built an index; adding an index on full_name turned the scan into a direct ref lookup examining one row.',
                ],
                [
                    'question' => 'An index exists on enrolments (course_id, status, enrolled_on). Which filter can it serve well?',
                    'options' => [
                        'status alone',
                        'enrolled_on alone',
                        'course_id and status, ordered by enrolled_on',
                        'status and enrolled_on without course_id',
                    ],
                    'correctIndex' => 2,
                    'explanation' => 'Composite indexes work on a leftmost prefix: course, then course and status, then all three. Skipping the first column breaks the sorted order the index relies on, so status-only filters cannot use it effectively.',
                ],
                [
                    'question' => 'During enrolment, the seat decrement succeeds but the enrolment INSERT fails on the unique constraint. What should happen, and which ACID property is it?',
                    'options' => [
                        'Commit anyway; consistency',
                        'Roll back so the seat is restored; atomicity, all statements succeed or none do',
                        'Retry the insert with a new student; isolation',
                        'Nothing, seats fix themselves; durability',
                    ],
                    'correctIndex' => 1,
                    'explanation' => 'Atomicity means the transaction is one unit. Rolling back undoes the seat decrement, so the centre never loses a seat to an enrolment that does not exist. Committing anyway would leave the data permanently inconsistent.',
                ],
            ],
        ];
    }
}
