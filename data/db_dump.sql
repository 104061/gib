-- keep this always on guys :)
PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

CREATE TABLE users (
    id INTEGER PRIMARY KEY,
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    display_name TEXT NOT NULL
        CHECK (length(trim(display_name)) BETWEEN 1 AND 100),
    password_hash TEXT NOT NULL,
    email_verified_at INTEGER,
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    updated_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    CHECK (email = trim(email) AND length(email) BETWEEN 3 AND 254)
);

CREATE TABLE user_settings (
    user_id INTEGER PRIMARY KEY
        REFERENCES users(id) ON DELETE CASCADE,
    timezone TEXT NOT NULL DEFAULT 'UTC',
    unit_system TEXT NOT NULL DEFAULT 'metric'
        CHECK (unit_system IN ('metric', 'imperial')),
    theme TEXT NOT NULL DEFAULT 'system'
        CHECK (theme IN ('light', 'dark', 'system')),
    daily_calorie_goal INTEGER CHECK (daily_calorie_goal > 0),
    weekly_workout_goal INTEGER CHECK (weekly_workout_goal BETWEEN 0 AND 100),
    email_reminders_enabled INTEGER NOT NULL DEFAULT 0
        CHECK (email_reminders_enabled IN (0, 1))
);

CREATE TRIGGER create_default_user_settings
AFTER INSERT ON users
BEGIN
    INSERT INTO user_settings (user_id) VALUES (NEW.id);
END;

CREATE TABLE email_verification_tokens (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL
        REFERENCES users(id) ON DELETE CASCADE,
    email TEXT NOT NULL COLLATE NOCASE,
    token_hash TEXT NOT NULL UNIQUE,
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    expires_at INTEGER NOT NULL,
    used_at INTEGER,
    CHECK (expires_at > created_at),
    CHECK (used_at IS NULL OR used_at BETWEEN created_at AND expires_at)
);

CREATE INDEX idx_email_verification_user
    ON email_verification_tokens(user_id);
CREATE INDEX idx_email_verification_expiry
    ON email_verification_tokens(expires_at);

CREATE TABLE password_reset_tokens (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL
        REFERENCES users(id) ON DELETE CASCADE,
    token_hash TEXT NOT NULL UNIQUE,
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    expires_at INTEGER NOT NULL,
    used_at INTEGER,
    CHECK (expires_at > created_at),
    CHECK (used_at IS NULL OR used_at BETWEEN created_at AND expires_at)
);

CREATE INDEX idx_password_reset_user ON password_reset_tokens(user_id);
CREATE INDEX idx_password_reset_expiry ON password_reset_tokens(expires_at);

CREATE TABLE sessions (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL
        REFERENCES users(id) ON DELETE CASCADE,
    token_hash TEXT NOT NULL UNIQUE,
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    expires_at INTEGER NOT NULL,
    revoked_at INTEGER,
    CHECK (expires_at > created_at),
    CHECK (revoked_at IS NULL OR revoked_at >= created_at)
);

CREATE INDEX idx_sessions_user ON sessions(user_id);
CREATE INDEX idx_sessions_expiry ON sessions(expires_at);

CREATE TABLE agenda_events (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL
        REFERENCES users(id) ON DELETE CASCADE,
    title TEXT NOT NULL
        CHECK (length(trim(title)) BETWEEN 1 AND 200),
    description TEXT,
    location TEXT,
    event_type TEXT NOT NULL DEFAULT 'other'
        CHECK (event_type IN ('workout', 'meal', 'appointment', 'other')),
    starts_at INTEGER NOT NULL,
    ends_at INTEGER,
    status TEXT NOT NULL DEFAULT 'planned'
        CHECK (status IN ('planned', 'completed', 'cancelled')),
    reminder_at INTEGER,
    reminder_sent_at INTEGER,
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    updated_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    CHECK (ends_at IS NULL OR ends_at >= starts_at),
    CHECK (reminder_at IS NULL OR reminder_at <= starts_at),
    UNIQUE (user_id, id)
);

CREATE INDEX idx_agenda_user_start ON agenda_events(user_id, starts_at);
CREATE INDEX idx_agenda_pending_reminders
    ON agenda_events(reminder_at)
    WHERE reminder_at IS NOT NULL
      AND reminder_sent_at IS NULL
      AND status = 'planned';

CREATE TABLE workouts (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL
        REFERENCES users(id) ON DELETE CASCADE,
    agenda_event_id INTEGER,
    activity TEXT NOT NULL
        CHECK (length(trim(activity)) BETWEEN 1 AND 100),
    performed_at INTEGER NOT NULL,
    duration_seconds INTEGER NOT NULL CHECK (duration_seconds > 0),
    distance_meters REAL CHECK (distance_meters >= 0),
    calories_burned INTEGER CHECK (calories_burned >= 0),
    notes TEXT,
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    FOREIGN KEY (user_id, agenda_event_id)
        REFERENCES agenda_events(user_id, id),
    UNIQUE (agenda_event_id)
);

CREATE INDEX idx_workouts_user_date ON workouts(user_id, performed_at);

CREATE TABLE food_entries (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL
        REFERENCES users(id) ON DELETE CASCADE,
    entry_date TEXT NOT NULL
        CHECK (
            entry_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'
            AND date(entry_date) = entry_date
        ),
    meal_type TEXT NOT NULL DEFAULT 'snack'
        CHECK (meal_type IN ('breakfast', 'lunch', 'dinner', 'snack')),
    food_name TEXT NOT NULL
        CHECK (length(trim(food_name)) BETWEEN 1 AND 200),
    serving_description TEXT,
    calories REAL NOT NULL CHECK (calories >= 0),
    protein_g REAL CHECK (protein_g >= 0),
    carbs_g REAL CHECK (carbs_g >= 0),
    fat_g REAL CHECK (fat_g >= 0),
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER))
);

CREATE INDEX idx_food_user_date ON food_entries(user_id, entry_date);

CREATE VIEW daily_nutrition_totals AS
SELECT
    user_id,
    entry_date,
    COUNT(*) AS food_entry_count,
    SUM(calories) AS total_calories,
    CASE WHEN COUNT(protein_g) = COUNT(*) THEN SUM(protein_g) END
        AS total_protein_g,
    CASE WHEN COUNT(carbs_g) = COUNT(*) THEN SUM(carbs_g) END
        AS total_carbs_g,
    CASE WHEN COUNT(fat_g) = COUNT(*) THEN SUM(fat_g) END
        AS total_fat_g
FROM food_entries
GROUP BY user_id, entry_date;

CREATE TABLE weight_entries (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL
        REFERENCES users(id) ON DELETE CASCADE,
    entry_date TEXT NOT NULL
        CHECK (
            entry_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'
            AND date(entry_date) = entry_date
        ),
    weight_kg REAL NOT NULL CHECK (weight_kg > 0),
    notes TEXT,
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER)),
    UNIQUE (user_id, entry_date)
);

CREATE TABLE images (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL
        REFERENCES users(id) ON DELETE CASCADE,
    storage_key TEXT NOT NULL UNIQUE,
    original_filename TEXT,
    mime_type TEXT NOT NULL
        CHECK (mime_type IN ('image/jpeg', 'image/png', 'image/webp')),
    size_bytes INTEGER NOT NULL CHECK (size_bytes > 0),
    purpose TEXT NOT NULL DEFAULT 'other'
        CHECK (purpose IN ('avatar', 'progress', 'other')),
    caption TEXT,
    taken_at INTEGER,
    created_at INTEGER NOT NULL
        DEFAULT (CAST(strftime('%s', 'now') AS INTEGER))
);

CREATE INDEX idx_images_user ON images(user_id);
CREATE UNIQUE INDEX idx_one_avatar_per_user
    ON images(user_id)
    WHERE purpose = 'avatar';

COMMIT;
