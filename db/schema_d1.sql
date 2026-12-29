-- Cloudflare D1 (SQLite) schema and seed data for Online School Notice Board
-- Converted from MySQL dump: online_notice.sql

CREATE TABLE IF NOT EXISTS admin (
  admin_id INTEGER PRIMARY KEY AUTOINCREMENT,
  user TEXT NOT NULL UNIQUE,
  pass TEXT NOT NULL
);

INSERT OR IGNORE INTO admin (admin_id, user, pass) VALUES
  (1, 'admin@gmail.com', 'admin');

CREATE TABLE IF NOT EXISTS notice (
  notice_id INTEGER PRIMARY KEY AUTOINCREMENT,
  user TEXT NOT NULL,
  subject TEXT NOT NULL,
  Description TEXT NOT NULL,
  Date TEXT NOT NULL
);

INSERT OR IGNORE INTO notice (notice_id, user, subject, Description, Date) VALUES
  (1, 'john@gmail.com', 'Intrams', 'Dance', '2020-07-02 22:28:14'),
  (2, 'john@gmail.com', 'Dan', '1234', '2020-07-02 22:31:13'),
  (3, 'claire@gmail.com', 'Dan', '1234', '2020-07-02 22:31:13');

CREATE TABLE IF NOT EXISTS user (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  pass TEXT NOT NULL,
  mobile TEXT NOT NULL,
  gender TEXT NOT NULL,
  hobbies TEXT NOT NULL,
  image TEXT NOT NULL,
  dob TEXT NOT NULL,
  regid TEXT NOT NULL
);

INSERT OR IGNORE INTO user (id, name, email, pass, mobile, gender, hobbies, image, dob, regid) VALUES
  (1, 'John Smith', 'john@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '12345', 'm', 'singin', 'person.jpg', '1968-10-17 00:00:00', '2147483647'),
  (2, 'Claire Redfield', 'claire@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '999999999', 'f', 'playing', 'person.jpg', '1965-10-18 00:00:00', '2147483647');
