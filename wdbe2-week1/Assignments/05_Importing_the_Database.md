# RadioGaga -- Importing and Checking the Database

[Table of Contents](02_Table_of_Contents.md) | [Week 1](04_Week_01_Databases_and_Tools.md) | [Week 2](06_Week_02_Relationships_and_Keys.md)

## What do you get?

The [`radiogaga.sql`](../radiogaga.sql) file contains `CREATE DATABASE`, three `CREATE TABLE` statements, and `INSERT` statements for **3 categories, 3 fictional albums, and 9 fictional tracks**. The tables are `categories`, `albums`, and `tracks`. The SQL includes primary and foreign keys.

**Note:** The import does not delete existing tables and is intended for a new database. Does `radiogaga` already exist with tables? First make a backup and consult your instructor; importing a second time may produce errors.

## Import with phpMyAdmin

1. Start **Apache** and **MySQL** in XAMPP.
2. Open `http://localhost/phpmyadmin/`.
3. Click **Import** at the server level, or first select the database if it already exists and is empty.
4. Select `radiogaga.sql` and check that the character encoding is **utf-8**.
5. Click **Import / Go**.
6. Open the `radiogaga` database on the left and inspect the `categories`, `albums`, and `tracks` tables.

## Alternative: HeidiSQL

1. Connect to the local MySQL/MariaDB server.
2. Open the SQL file using **File → Load SQL file** (menu names may differ).
3. Check that you are using the correct local system and execute the script.
4. Refresh the database list and open `radiogaga`.

## Verification queries

```sql
USE radiogaga;

SHOW TABLES;

SELECT COUNT(*) AS category_count FROM categories;
SELECT COUNT(*) AS album_count FROM albums;
SELECT COUNT(*) AS track_count FROM tracks;

SELECT id, title, category_id FROM albums ORDER BY id;
SELECT album_id, title, duration_seconds FROM tracks ORDER BY album_id, id;
```

The counts should be **3**, **3**, and **9**, respectively. Album IDs are 1, 2, and 3; each album has exactly three tracks.

## Media: what works right away?

The three original album images in `assets/` are included. Copy the `assets` folder to the root of your web project. The database contains paths relative to the web project folder.

**Audio and video are not included.** The `audio_path` and `video_url` fields refer to example files in `media/audio/` and `media/video/`. Create those folders yourself, add files you have the right to use, and update the database paths if necessary. An HTML5 audio player cannot play a file that is missing. For video, for example, use a local MP4 file in an HTML5 video element; external videos have different embed requirements.

## Student assignment

1. Take a screenshot of the three tables and their row counts.
2. Find the primary key in each table and the foreign keys in `albums` and `tracks`.
3. Run a query for the three tracks of album 2.
4. Explain why `tracks.album_id` does not contain the album title.
5. Explain why the starter file contains `INSERT` statements even though the basic assignment mainly teaches `SELECT`.

---

[Back to the table of contents](02_Table_of_Contents.md) | [Next: week 1](04_Week_01_Databases_and_Tools.md)
