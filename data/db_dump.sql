-- keep this always on guys :)
PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;
create table sqlite_master
(
    type     TEXT,
    name     TEXT,
    tbl_name TEXT,
    rootpage INT,
    sql      TEXT
);

create table users
(
    id                INTEGER
        primary key,
    email             TEXT collate NOCASE                                      not null
        unique,
    display_name      TEXT                                                     not null,
    password_hash     TEXT                                                     not null,
    email_verified_at INTEGER,
    created_at        INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    updated_at        INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    avatar_path       TEXT,
    check (email = trim(email) AND length(email) BETWEEN 3 AND 254),
    check (length(trim(display_name)) BETWEEN 1 AND 100)
);

create table agenda_events
(
    id               INTEGER
        primary key,
    user_id          INTEGER                                                  not null
        references users
            on delete cascade,
    title            TEXT                                                     not null,
    description      TEXT,
    location         TEXT,
    event_type       TEXT    default 'other'                                  not null,
    starts_at        INTEGER                                                  not null,
    ends_at          INTEGER,
    status           TEXT    default 'planned'                                not null,
    reminder_at      INTEGER,
    reminder_sent_at INTEGER,
    created_at       INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    updated_at       INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    unique (user_id, id),
    check (ends_at IS NULL OR ends_at >= starts_at),
    check (event_type IN ('workout', 'meal', 'appointment', 'other')),
    check (length(trim(title)) BETWEEN 1 AND 200),
    check (reminder_at IS NULL OR reminder_at <= starts_at),
    check (status IN ('planned', 'completed', 'cancelled'))
);

create index idx_agenda_pending_reminders
    on agenda_events (reminder_at)
    where reminder_at IS NOT NULL
        AND reminder_sent_at IS NULL
        AND status = 'planned';

create index idx_agenda_user_start
    on agenda_events (user_id, starts_at);

create table email_verification_tokens
(
    id         INTEGER
        primary key,
    user_id    INTEGER                                                  not null
        references users
            on delete cascade,
    email      TEXT collate NOCASE                                      not null,
    token_hash TEXT                                                     not null
        unique,
    created_at INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    expires_at INTEGER                                                  not null,
    used_at    INTEGER,
    check (expires_at > created_at),
    check (used_at IS NULL OR used_at BETWEEN created_at AND expires_at)
);

create index idx_email_verification_expiry
    on email_verification_tokens (expires_at);

create index idx_email_verification_user
    on email_verification_tokens (user_id);

create table food_entries
(
    id                  INTEGER
        primary key,
    user_id             INTEGER                                                  not null
        references users
            on delete cascade,
    entry_date          TEXT                                                     not null,
    meal_type           TEXT    default 'snack'                                  not null,
    food_name           TEXT                                                     not null,
    serving_description TEXT,
    calories            REAL                                                     not null,
    protein_g           REAL,
    carbs_g             REAL,
    fat_g               REAL,
    created_at          INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    check (calories >= 0),
    check (carbs_g >= 0),
    check (entry_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'
        AND date(entry_date) = entry_date),
    check (fat_g >= 0),
    check (length(trim(food_name)) BETWEEN 1 AND 200),
    check (meal_type IN ('breakfast', 'lunch', 'dinner', 'snack')),
    check (protein_g >= 0)
);

create index idx_food_user_date
    on food_entries (user_id, entry_date);

create table images
(
    id                INTEGER
        primary key,
    user_id           INTEGER                                                  not null
        references users
            on delete cascade,
    storage_key       TEXT                                                     not null
        unique,
    original_filename TEXT,
    mime_type         TEXT                                                     not null,
    size_bytes        INTEGER                                                  not null,
    purpose           TEXT    default 'other'                                  not null,
    caption           TEXT,
    taken_at          INTEGER,
    created_at        INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    check (mime_type IN ('image/jpeg', 'image/png', 'image/webp')),
    check (purpose IN ('avatar', 'progress', 'other')),
    check (size_bytes > 0)
);

create index idx_images_user
    on images (user_id);

create unique index idx_one_avatar_per_user
    on images (user_id)
    where purpose = 'avatar';

create table password_reset_tokens
(
    id         INTEGER
        primary key,
    user_id    INTEGER                                                  not null
        references users
            on delete cascade,
    token_hash TEXT                                                     not null
        unique,
    created_at INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    expires_at INTEGER                                                  not null,
    used_at    INTEGER,
    check (expires_at > created_at),
    check (used_at IS NULL OR used_at BETWEEN created_at AND expires_at)
);

create index idx_password_reset_expiry
    on password_reset_tokens (expires_at);

create index idx_password_reset_user
    on password_reset_tokens (user_id);

create table sessions
(
    id         INTEGER
        primary key,
    user_id    INTEGER                                                  not null
        references users
            on delete cascade,
    token_hash TEXT                                                     not null
        unique,
    created_at INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    expires_at INTEGER                                                  not null,
    revoked_at INTEGER,
    check (expires_at > created_at),
    check (revoked_at IS NULL OR revoked_at >= created_at)
);

create index idx_sessions_expiry
    on sessions (expires_at);

create index idx_sessions_user
    on sessions (user_id);

create table user_settings
(
    user_id                 INTEGER
        primary key
        references users
            on delete cascade,
    timezone                TEXT    default 'UTC'    not null,
    unit_system             TEXT    default 'metric' not null,
    theme                   TEXT    default 'system' not null,
    daily_calorie_goal      INTEGER,
    weekly_workout_goal     INTEGER,
    email_reminders_enabled INTEGER default 0        not null,
    weight                  REAL,
    animations_enabled      INTEGER default 1        not null,
    check (daily_calorie_goal > 0),
    check (email_reminders_enabled IN (0, 1)),
    check (theme IN ('light', 'dark', 'system')),
    check (unit_system IN ('metric', 'imperial')),
    check (weekly_workout_goal BETWEEN 0 AND 100)
);

CREATE TRIGGER create_default_user_settings
    AFTER INSERT ON users
BEGIN
    INSERT INTO user_settings (user_id) VALUES (NEW.id);
END;

create table weight_entries
(
    id         INTEGER
        primary key,
    user_id    INTEGER                                                  not null
        references users
            on delete cascade,
    entry_date TEXT                                                     not null,
    weight_kg  REAL                                                     not null,
    notes      TEXT,
    created_at INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    unique (user_id, entry_date),
    check (entry_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'
        AND date(entry_date) = entry_date),
    check (weight_kg > 0)
);

create table workouts
(
    id               INTEGER
        primary key,
    user_id          INTEGER                                                  not null
        references users
            on delete cascade,
    agenda_event_id  INTEGER
        unique,
    activity         TEXT                                                     not null,
    performed_at     INTEGER                                                  not null,
    duration_seconds INTEGER                                                  not null,
    distance_meters  REAL,
    calories_burned  INTEGER,
    notes            TEXT,
    created_at       INTEGER default (CAST(strftime('%s', 'now') AS INTEGER)) not null,
    foreign key (user_id, agenda_event_id) references agenda_events (user_id, id),
    check (calories_burned >= 0),
    check (distance_meters >= 0),
    check (duration_seconds > 0),
    check (length(trim(activity)) BETWEEN 1 AND 100)
);

create index idx_workouts_user_date
    on workouts (user_id, performed_at);


COMMIT;
