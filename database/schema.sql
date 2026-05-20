-- Mini CRM Schema (SQLite)

CREATE TABLE IF NOT EXISTS users (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    username      TEXT    NOT NULL UNIQUE,
    full_name     TEXT    NOT NULL,
    password_hash TEXT    NOT NULL,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS leads (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name         TEXT    NOT NULL,
    phone             TEXT,
    email             TEXT,
    source            TEXT,
    interested_course TEXT,
    status            TEXT    NOT NULL DEFAULT 'New',
    note              TEXT,
    created_at        DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name     TEXT    NOT NULL,
    phone         TEXT,
    email         TEXT,
    date_of_birth DATE,
    course_name   TEXT,
    level         TEXT,
    status        TEXT    NOT NULL DEFAULT 'Studying',
    note          TEXT,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Appointments support both leads and students via related_type/related_id
CREATE TABLE IF NOT EXISTS appointments (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    related_type     TEXT    NOT NULL DEFAULT 'lead',
    related_id       INTEGER NOT NULL,
    appointment_date DATE    NOT NULL,
    appointment_time TEXT,
    type             TEXT,
    status           TEXT    NOT NULL DEFAULT 'Scheduled',
    note             TEXT,
    created_at       DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tasks (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    related_type TEXT    NOT NULL,
    related_id   INTEGER NOT NULL,
    title        TEXT    NOT NULL,
    description  TEXT,
    due_date     DATE,
    status       TEXT    NOT NULL DEFAULT 'Pending',
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS notes (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    related_type TEXT    NOT NULL,
    related_id   INTEGER NOT NULL,
    content      TEXT    NOT NULL,
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
);
