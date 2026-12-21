CREATE TABLE CATEGORY (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL UNIQUE CHECK (CHAR_LENGTH(TRIM(category_name)) > 0),
    color VARCHAR(7) NULL CHECK (color REGEXP '^#[0-9A-Fa-f]{6}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE PRIORITY (
    priority_id INT AUTO_INCREMENT PRIMARY KEY,
    priority_name VARCHAR(50) NOT NULL UNIQUE CHECK (CHAR_LENGTH(TRIM(priority_name)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE STATUS (
    status_id INT AUTO_INCREMENT PRIMARY KEY,
    status_name VARCHAR(50) NOT NULL UNIQUE CHECK (CHAR_LENGTH(TRIM(status_name)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE DIFFICULTY (
    difficulty_id INT AUTO_INCREMENT PRIMARY KEY,
    difficulty_name VARCHAR(50) NOT NULL UNIQUE CHECK (CHAR_LENGTH(TRIM(difficulty_name)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE TAG (
    tag_id INT AUTO_INCREMENT PRIMARY KEY,
    tag_name VARCHAR(50) NOT NULL UNIQUE CHECK (CHAR_LENGTH(TRIM(tag_name)) > 0),
    color VARCHAR(7) NULL CHECK (color REGEXP '^#[0-9A-Fa-f]{6}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE TASK (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    task_title VARCHAR(100) NOT NULL CHECK (CHAR_LENGTH(TRIM(task_title)) > 0),
    task_desc TEXT NULL,
    task_begin_date DATE NOT NULL,
    due_date DATE NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    archived_at DATETIME NULL,
    category_id INT NOT NULL,
    priority_id INT NOT NULL,
    status_id INT NOT NULL,
    difficulty_id INT NOT NULL,
    INDEX idx_calendar (archived_at, due_date),
    CHECK (due_date IS NULL OR due_date >= task_begin_date),
    -- Fixed STATUS seed key 3 means Completed.
    CHECK ((status_id = 3) = (completed_at IS NOT NULL)),
    CHECK (completed_at IS NULL OR completed_at >= created_at),
    FOREIGN KEY (category_id) REFERENCES CATEGORY(category_id) ON DELETE RESTRICT,
    FOREIGN KEY (priority_id) REFERENCES PRIORITY(priority_id) ON DELETE RESTRICT,
    FOREIGN KEY (status_id) REFERENCES STATUS(status_id) ON DELETE RESTRICT,
    FOREIGN KEY (difficulty_id) REFERENCES DIFFICULTY(difficulty_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE TASK_TAG (
    task_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (task_id, tag_id),
    FOREIGN KEY (task_id) REFERENCES TASK(task_id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES TAG(tag_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE SUBTASK (
    subtask_id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    title VARCHAR(100) NOT NULL CHECK (CHAR_LENGTH(TRIM(title)) > 0),
    is_completed BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    CHECK (is_completed IN (0,1) AND is_completed = (completed_at IS NOT NULL)),
    CHECK (completed_at IS NULL OR completed_at >= created_at),
    FOREIGN KEY (task_id) REFERENCES TASK(task_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE TASK_STATUS_HISTORY (
    history_id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    previous_status_id INT NULL,
    new_status_id INT NOT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_timeline (task_id, changed_at, history_id),
    CHECK (previous_status_id IS NULL OR previous_status_id <> new_status_id),
    FOREIGN KEY (task_id) REFERENCES TASK(task_id) ON DELETE CASCADE,
    FOREIGN KEY (previous_status_id) REFERENCES STATUS(status_id) ON DELETE RESTRICT,
    FOREIGN KEY (new_status_id) REFERENCES STATUS(status_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
