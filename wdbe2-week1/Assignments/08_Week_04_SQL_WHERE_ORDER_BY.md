# Week 4 -- SQL WHERE and ORDER BY

[Table of Contents](02_Table_of_Contents.md) | [Previous: week 3](07_Week_03_SQL_SELECT.md) | [Next: week 5 -- PHP and PDO](09_Week_05_PHP_and_PDO.md)

## Learning objectives

After this lesson, you can:

- filter a result with `WHERE`;
- combine conditions with `AND` and `OR`;
- sort results with `ORDER BY`;
- explain why text values are written between single quotes.

## Filtering with WHERE

```sql
SELECT id, title
FROM albums
WHERE id = 1;
```

Common comparison operators are `=`, `<>`, `<`, `>`, `<=`, and `>=`. Write text values as string literals between single quotes:

```sql
SELECT id, album_id, title
FROM tracks
WHERE title = 'Neon Nights';
```

Combine conditions when, for example, you want to find tracks from one album that meet a minimum duration:

```sql
SELECT title, duration_seconds
FROM tracks
WHERE album_id = 1
  AND duration_seconds >= 180;
```

Use parentheses when a combination of `AND` and `OR` could otherwise be unclear. Test `NULL` with `IS NULL` or `IS NOT NULL`, not with `= NULL`.

## Sorting with ORDER BY

```sql
SELECT title, duration_seconds
FROM tracks
WHERE album_id = 1
ORDER BY title ASC;
```

`ASC` sorts in ascending order and `DESC` in descending order. If `ASC` or `DESC` is omitted, MySQL sorts in ascending order by default.

## Exercises

1. Retrieve one album with `WHERE id = ...`.
2. Retrieve all tracks from one album with `WHERE album_id = ...`.
3. Sort those tracks by title in ascending order.
4. Sort them by duration in descending order.
5. Find tracks whose duration is greater than a chosen number of seconds.
6. Test an album ID that does not exist and describe why no rows are returned.

The supplied database has albums with IDs 1, 2, and 3. Check this first with `SELECT id, title FROM albums;`.
An album can also be filtered by its category with `category_id = ...`.

## RadioGaga assignment

Write and test two queries for the playlist:

- a query for albums, sorted by name;
- a query for tracks belonging to one album ID, sorted in a logical order.

For each query, note which page or component needs the result. Next week, the queries will be run from PHP.

## Check your understanding

- What is the difference between `WHERE` and `ORDER BY`?
- What is the difference between `AND` and `OR`?
- Why does a non-existent ID return an empty result instead of an SQL error?
- How do you check for a missing value (`NULL`)?

---

[Previous: week 3](07_Week_03_SQL_SELECT.md) | [Next: week 5](09_Week_05_PHP_and_PDO.md)
