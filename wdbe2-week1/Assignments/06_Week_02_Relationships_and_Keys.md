# Week 2 -- Relationships, Keys, and Normalization

[Table of Contents](02_Table_of_Contents.md) | [Previous: week 1](04_Week_01_Databases_and_Tools.md) | [Next: week 3 -- SELECT](07_Week_03_SQL_SELECT.md)

## Learning objectives

After this lesson, you can:

- explain what a primary key (PK) and foreign key (FK) do;
- recognize and draw a one-to-many relationship;
- explain what `AUTO_INCREMENT` does;
- normalize a repeated data list step by step from N0 to 1NF, 2NF, and 3NF.

## From a data list to tables

Suppose album title, track title, track duration, and album image are all stored together in one long table. The album title and image would then be stored again for every track. This causes repetition and makes it harder to keep data consistent.

A useful RadioGaga model separates the data:

**categories**

| Column | Meaning |
|---|---|
| `id` | Unique category key (PK) |
| `name` | Category name |

**albums**

| Column | Meaning |
|---|---|
| `id` | Unique album key (PK) |
| `category_id` | Reference to `categories.id` (FK) |
| `title` | Album title |
| `image_path` | Path to the album image |
| `video_url` | URL or path to the album video |

**tracks**

| Column | Meaning |
|---|---|
| `id` | Unique track key (PK) |
| `album_id` | Reference to `albums.id` (FK) |
| `title` | Track title |
| `duration_seconds` | Duration in seconds |
| `audio_path` | Path to the audio file |

One category can contain multiple albums, and one album has multiple tracks. These are **one-to-many relationships**; the FK is always on the many side.

Compare your diagram with the imported tables from `radiogaga.sql`. The SQL below is for explanation; **do not run these CREATE TABLE statements again** if you have already imported the database.

## PK, FK, and AUTO_INCREMENT

- A **PK** uniquely identifies each row. Its value cannot be missing or duplicated.
- An **FK** refers to the PK of a row in another (or the same) table. For example, references prevent an album from belonging to a non-existent category or a track from belonging to a non-existent album.
- `AUTO_INCREMENT` lets the database automatically create a new unique integer value for a key.

Example schema (this DDL only creates the structure; it does not add album or track data):

```sql
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE albums (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    video_url VARCHAR(500) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE tracks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    album_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    duration_seconds SMALLINT UNSIGNED NOT NULL,
    audio_path VARCHAR(255) NOT NULL,
    FOREIGN KEY (album_id) REFERENCES albums(id)
);
```

The `id` columns have their own meaning, while the FK columns define relationships. Do not repeat a category name for every album or an album title for every track row; use the FK to refer to it.

## Normalization: N0, 1NF, 2NF, and 3NF

Normalization means organizing data to reduce unnecessary repetition and inconsistencies.

- **N0 (unnormalized starting point):** data is stored, for example, in repeated track columns (`track1`, `track2`, `track3`) or as an unstructured list in one field.
- **1NF:** each cell contains one value; there are no repeated groups of columns. Each row is identifiable.
- **2NF:** the table meets 1NF, and non-key columns depend on the entire key. This is especially important with a composite PK.
- **3NF:** the table meets 2NF, and non-key columns do not depend on the key through another non-key column.

In RadioGaga, a separate album table prevents album data from being repeated for every track. The separate track table contains one row per track and refers to the album using `album_id`. The categories table stores each category name once; albums refer to their category using `category_id`.

## Exercise

1. Draw an N0 example with a category, an album, and three tracks, where names and track data are mixed together.
2. Turn it into `categories`, `albums`, and `tracks` tables.
3. Mark the PKs in all three tables and the FKs in `albums` and `tracks`.
4. Draw the relationships as `categories 1 ---- n albums 1 ---- n tracks`.
5. Explain in your own words how the structure meets 1NF and why album data does not need to be repeated in every track row.
6. In phpMyAdmin or HeidiSQL, inspect the table structure and check PKs, FKs, and data types. Use the schema prepared by your instructor if you do not have permission to create tables.

## Check your understanding

- What goes wrong if a track refers to an album ID that does not exist?
- Why do `albums` and `tracks` each have an FK?
- What does `AUTO_INCREMENT` do, and why is it not a replacement for an FK?
- Can you explain the main ideas of 1NF, 2NF, and 3NF?

---

[Previous: week 1](04_Week_01_Databases_and_Tools.md) | [Next: week 3](07_Week_03_SQL_SELECT.md)
