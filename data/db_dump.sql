PRAGMA foreign_keys=OFF;
BEGIN TRANSACTION;
create table calories
(
    datum  text,
    amount integer,
    userID integer
);

create table friends
(
    user1ID integer not null,
    user2ID integer not null
);

create table user
(
    id               int  not null
        constraint id_key
            primary key,
    username         TEXT not null,
    password         TEXT not null,
    "Start datum"    TEXT not null,
    "daily calories" int
);

COMMIT;
