# Week 3 -- SQL SELECT

[Table of Contents](02_Table_of_Contents.md) | [Previous: week 2](06_Week_02_Relationships_and_Keys.md) | [Next: week 4 -- WHERE and ORDER BY](08_Week_04_SQL_WHERE_ORDER_BY.md)

## Learning objectives

After this lesson, you can:

- explain that SQL is a language for working with relational databases;
- retrieve columns from a table with `SELECT`;
- explain the difference between `SELECT *` and an explicit list of columns;
- run a query and check its result in phpMyAdmin or HeidiSQL.

## Structure of a SELECT query

```sql
SELECT title, image_path
FROM albums;
```

- `SELECT` chooses which columns you want to see.
- `FROM` chooses the table from which the data comes.
- The semicolon ends the query.

You can retrieve all columns with `*`:

```sql
SELECT *
FROM albums;
```

Use `*` mainly for quick exploration. In an application, an explicit list of columns is clearer and prevents retrieving unnecessary data.

You can give a column a readable alias in the result:

```sql
SELECT title AS album_name
FROM albums;
```

An alias does not change the table or stored column; it is only a name in the query result.

## Exercises

Use the imported `radiogaga` database. Run these queries in phpMyAdmin or HeidiSQL and inspect the results:

1. Retrieve all columns from `albums`.
2. Retrieve only `id`, `category_id`, and `title` from `albums`.
3. Retrieve `title` and `duration_seconds` from `tracks`.
4. Give `duration_seconds` the alias `duration_in_seconds` in the result.
5. Check whether the number of results matches the rows you see in the table.

## RadioGaga assignment

Make a list of the data needed by the playlist. For each list, note which table and columns are required. First run a query that retrieves only the necessary album columns, then run a query that retrieves track columns.

You do not need to combine all albums and tracks into one query yet; this week focuses on understanding one table per query.

## Check your understanding

- What roles do `SELECT` and `FROM` have?
- Why is `SELECT *` less suitable as a permanent query in an application?
- How do you check that your query returns the expected results?

---

[Previous: week 2](06_Week_02_Relationships_and_Keys.md) | [Next: week 4](08_Week_04_SQL_WHERE_ORDER_BY.md)
