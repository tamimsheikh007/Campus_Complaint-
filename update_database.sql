-- Age theke database import kora thakle, shudhu eta phpMyAdmin e run korbe
-- (column / table age theke thakle skip kore dibe, error dibe na)
USE complaint_db;

ALTER TABLE complaints
    ADD COLUMN IF NOT EXISTS admin_reply TEXT NULL,
    ADD COLUMN IF NOT EXISTS reply_at DATETIME NULL,
    ADD COLUMN IF NOT EXISTS deadline DATE NULL,
    ADD COLUMN IF NOT EXISTS reminder_sent TINYINT DEFAULT 0,
    ADD COLUMN IF NOT EXISTS overdue_sent TINYINT DEFAULT 0,
    ADD COLUMN IF NOT EXISTS is_late TINYINT DEFAULT 0;

CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    deadline DATE NOT NULL,
    after_deadline VARCHAR(10) DEFAULT 'late',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Status name change (notun status: Pending, Under Review, Resolved, Rejected)
UPDATE complaints SET status = 'Under Review' WHERE status IN ('Processing', 'Reviewed');
UPDATE complaints SET status = 'Resolved' WHERE status IN ('Solved', 'Replied');
