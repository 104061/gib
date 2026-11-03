PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

CREATE TABLE users
(
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    email             TEXT COLLATE NOCASE NOT NULL UNIQUE,
    display_name      TEXT NOT NULL,
    password_hash     TEXT NOT NULL,
    email_verified_at INTEGER,
    created_at        INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    updated_at        INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    avatar_path       TEXT,
    CHECK (email = trim(email) AND length(email) BETWEEN 3 AND 254),
    CHECK (length(trim(display_name)) BETWEEN 1 AND 100)
);

CREATE TABLE agenda_events
(
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id           INTEGER NOT NULL REFERENCES users ON DELETE CASCADE,
    title             TEXT NOT NULL,
    description       TEXT,
    location          TEXT,
    event_type        TEXT DEFAULT 'other' NOT NULL,
    starts_at         INTEGER NOT NULL,
    ends_at            INTEGER,
    status            TEXT DEFAULT 'planned' NOT NULL,
    reminder_at       INTEGER,
    reminder_sent_at  INTEGER,
    created_at        INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    updated_at        INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    UNIQUE (user_id, id),
    CHECK (ends_at IS NULL OR ends_at >= starts_at),
    CHECK (event_type IN ('workout', 'meal', 'appointment', 'other')),
    CHECK (length(trim(title)) BETWEEN 1 AND 200),
    CHECK (reminder_at IS NULL OR reminder_at <= starts_at),
    CHECK (status IN ('planned', 'completed', 'cancelled'))
);

CREATE INDEX idx_agenda_pending_reminders
    ON agenda_events (reminder_at)
    WHERE reminder_at IS NOT NULL
        AND reminder_sent_at IS NULL
        AND status = 'planned';

CREATE INDEX idx_agenda_user_start
    ON agenda_events (user_id, starts_at);

CREATE TABLE email_verification_tokens
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users ON DELETE CASCADE,
    email      TEXT COLLATE NOCASE NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    created_at INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    expires_at INTEGER NOT NULL,
    used_at    INTEGER,
    CHECK (expires_at > created_at),
    CHECK (used_at IS NULL OR used_at BETWEEN created_at AND expires_at)
);

CREATE INDEX idx_email_verification_expiry
    ON email_verification_tokens (expires_at);

CREATE INDEX idx_email_verification_user
    ON email_verification_tokens (user_id);

CREATE TABLE food_entries
(
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id             INTEGER NOT NULL REFERENCES users ON DELETE CASCADE,
    entry_date          TEXT NOT NULL,
    meal_type           TEXT DEFAULT 'snack' NOT NULL,
    food_name           TEXT NOT NULL,
    serving_description TEXT,
    calories            REAL NOT NULL,
    protein_g           REAL,
    carbs_g             REAL,
    fat_g               REAL,
    created_at          INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    CHECK (calories >= 0),
    CHECK (carbs_g >= 0),
    CHECK (
        entry_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'
            AND date(entry_date) = entry_date
        ),
    CHECK (fat_g >= 0),
    CHECK (length(trim(food_name)) BETWEEN 1 AND 200),
    CHECK (meal_type IN ('breakfast', 'lunch', 'dinner', 'snack')),
    CHECK (protein_g >= 0)
);

CREATE INDEX idx_food_user_date
    ON food_entries (user_id, entry_date);

CREATE TABLE images
(
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id           INTEGER NOT NULL REFERENCES users ON DELETE CASCADE,
    storage_key       TEXT NOT NULL UNIQUE,
    original_filename TEXT,
    mime_type         TEXT NOT NULL,
    size_bytes        INTEGER NOT NULL,
    purpose           TEXT DEFAULT 'other' NOT NULL,
    caption           TEXT,
    taken_at          INTEGER,
    created_at        INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    CHECK (mime_type IN ('image/jpeg', 'image/png', 'image/webp')),
    CHECK (purpose IN ('avatar', 'progress', 'other')),
    CHECK (size_bytes > 0)
);

CREATE INDEX idx_images_user
    ON images (user_id);

CREATE UNIQUE INDEX idx_one_avatar_per_user
    ON images (user_id)
    WHERE purpose = 'avatar';

CREATE TABLE password_reset_tokens
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users ON DELETE CASCADE,
    token_hash TEXT NOT NULL UNIQUE,
    created_at INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    expires_at INTEGER NOT NULL,
    used_at    INTEGER,
    CHECK (expires_at > created_at),
    CHECK (used_at IS NULL OR used_at BETWEEN created_at AND expires_at)
);

CREATE INDEX idx_password_reset_expiry
    ON password_reset_tokens (expires_at);

CREATE INDEX idx_password_reset_user
    ON password_reset_tokens (user_id);

CREATE TABLE sessions
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users ON DELETE CASCADE,
    token_hash TEXT NOT NULL UNIQUE,
    created_at INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    expires_at INTEGER NOT NULL,
    revoked_at INTEGER,
    CHECK (expires_at > created_at),
    CHECK (revoked_at IS NULL OR revoked_at >= created_at)
);

CREATE INDEX idx_sessions_expiry
    ON sessions (expires_at);

CREATE INDEX idx_sessions_user
    ON sessions (user_id);

CREATE TABLE user_settings
(
    user_id                 INTEGER PRIMARY KEY REFERENCES users ON DELETE CASCADE,
    timezone                TEXT DEFAULT 'UTC' NOT NULL,
    unit_system             TEXT DEFAULT 'metric' NOT NULL,
    theme                   TEXT DEFAULT 'system' NOT NULL,
    daily_calorie_goal      INTEGER,
    weekly_workout_goal     INTEGER,
    email_reminders_enabled INTEGER DEFAULT 0 NOT NULL,
    weight                  REAL,
    animations_enabled      INTEGER DEFAULT 1 NOT NULL,
    rainbow_buttons_enabled INTEGER DEFAULT 0 NOT NULL,
    CHECK (daily_calorie_goal > 0),
    CHECK (email_reminders_enabled IN (0, 1)),
    CHECK (rainbow_buttons_enabled IN (0, 1)),
    CHECK (theme IN ('light', 'dark', 'system')),
    CHECK (unit_system IN ('metric', 'imperial')),
    CHECK (weekly_workout_goal BETWEEN 0 AND 100)
);

CREATE TRIGGER create_default_user_settings
    AFTER INSERT ON users
BEGIN
    INSERT INTO user_settings (user_id) VALUES (NEW.id);
END;

CREATE TABLE weight_entries
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users ON DELETE CASCADE,
    entry_date TEXT NOT NULL,
    weight_kg  REAL NOT NULL,
    notes      TEXT,
    created_at INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    UNIQUE (user_id, entry_date),
    CHECK (
        entry_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'
            AND date(entry_date) = entry_date
        ),
    CHECK (weight_kg > 0)
);

CREATE TABLE workouts
(
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id          INTEGER NOT NULL REFERENCES users ON DELETE CASCADE,
    agenda_event_id  INTEGER UNIQUE,
    activity         TEXT NOT NULL,
    performed_at     INTEGER NOT NULL,
    duration_seconds INTEGER NOT NULL,
    distance_meters  REAL,
    calories_burned  INTEGER,
    notes            TEXT,
    created_at       INTEGER DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)) NOT NULL,
    FOREIGN KEY (user_id, agenda_event_id)
        REFERENCES agenda_events (user_id, id),
    CHECK (calories_burned >= 0),
    CHECK (distance_meters >= 0),
    CHECK (duration_seconds > 0),
    CHECK (length(trim(activity)) BETWEEN 1 AND 100)
);
INSERT INTO users (
    id,
    email,
    display_name,
    password_hash,
    email_verified_at,
    created_at,
    updated_at,
    avatar_path
)
VALUES (
           1,
           'admin@glr.nl',
           'admin',
           '$2y$12$v/BeSuF1cIJydIjqoddCXuNDuCN8S28Aw00DBnvbd1RFMJeNdRVmi',
           NULL,
           1793703784,
           1793703784,
           NULL
       );


CREATE INDEX idx_workouts_user_date
    ON workouts (user_id, performed_at);

COMMIT;
