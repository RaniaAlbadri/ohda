-- Ohda reporting queries
-- Compatible with the current MariaDB 10.4 schema.
-- These queries do not insert, update, or delete application records.

USE ohda;

-- Use Baghdad's current date independently of the database server timezone.
-- This variable exists only in the current database session.
SET @report_date = DATE(
    CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '+03:00')
);


-- =========================================================
-- 1. Most frequently borrowed equipment
-- =========================================================
-- Count actual pickup records, not pending or merely approved requests.
-- Items without any recorded pickup are omitted.

SELECT
    i.id AS item_id,
    i.name AS item_name,
    COUNT(h.id) AS borrowing_count
FROM items AS i
LEFT JOIN borrow_requests AS br
    ON br.item_id = i.id
LEFT JOIN handover_records AS h
    ON h.borrow_request_id = br.id
    AND h.type = 'pickup'
GROUP BY
    i.id,
    i.name
HAVING COUNT(h.id) > 0
ORDER BY
    borrowing_count DESC,
    i.id ASC
LIMIT 10;


-- =========================================================
-- 2. Currently overdue borrowings
-- =========================================================
-- The return date is inclusive.
-- A request becomes overdue on the following day.
-- Completed requests are excluded.

SELECT
    br.id AS request_id,
    i.name AS item_name,
    borrower.name AS borrower_name,
    owner.name AS owner_name,
    br.start_date,
    br.end_date,
    DATEDIFF(@report_date, br.end_date) AS days_overdue
FROM borrow_requests AS br
JOIN items AS i
    ON i.id = br.item_id
JOIN users AS borrower
    ON borrower.id = br.borrower_id
JOIN users AS owner
    ON owner.id = i.owner_id
WHERE br.status = 'active'
  AND br.end_date < @report_date
ORDER BY
    days_overdue DESC,
    br.id ASC;


-- =========================================================
-- 3. Request counts by status
-- =========================================================
-- Only statuses currently present in the data are returned.
-- Percentage denominator: all borrowing requests.

SELECT
    br.status,
    COUNT(*) AS request_count,
    ROUND(
        100.0 * COUNT(*) /
        NULLIF((SELECT COUNT(*) FROM borrow_requests), 0),
        2
    ) AS percentage_of_requests
FROM borrow_requests AS br
GROUP BY br.status
ORDER BY
    request_count DESC,
    br.status ASC;


-- =========================================================
-- 4. Average rating for each item
-- =========================================================
-- Items with no reviews are included.
-- Their review_count is 0 and average_rating is NULL, not zero.

SELECT
    i.id AS item_id,
    i.name AS item_name,
    COUNT(r.id) AS review_count,
    ROUND(AVG(r.rating), 2) AS average_rating
FROM items AS i
LEFT JOIN borrow_requests AS br
    ON br.item_id = i.id
LEFT JOIN reviews AS r
    ON r.borrow_request_id = br.id
GROUP BY
    i.id,
    i.name
ORDER BY
    average_rating IS NULL,
    average_rating DESC,
    review_count DESC,
    i.id ASC;
