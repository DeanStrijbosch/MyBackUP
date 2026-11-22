# Week 1 -- Databases and Tools

[Table of Contents](02_Table_of_Contents.md) | [Schedule](01_Schedule.md) | [Next: week 2 -- Relationships and Keys](06_Week_02_Relationships_and_Keys.md)

## Learning objectives

After this lesson, you can:

- explain what a database and a database management system (DBMS) are;
- distinguish databases, tables, rows/records/tuples, and columns;
- give examples of data types;
- view the database and tables in phpMyAdmin or HeidiSQL.

## Key concepts

- **Database:** an organized collection of data.
- **DBMS:** software that manages databases, such as MySQL/MariaDB.
- **phpMyAdmin and HeidiSQL:** programs used to connect to, view, and manage a database. They are not databases themselves.
- **Table:** data about one kind of subject, such as albums.
- **Row / record / tuple:** one instance in a table, such as one album.
- **Column / field:** one property stored for each row, such as `title`.
- **Data type:** determines what kind of value a column contains, such as an integer (`INT`), text (`VARCHAR`), or date (`DATE`).

## Demonstration

1. Start MySQL/MariaDB in XAMPP.
2. Open phpMyAdmin, or connect to the local MySQL server from HeidiSQL.
3. First import [`radiogaga.sql`](../radiogaga.sql) using the [import instructions](05_Importing_the_Database.md); then open the `radiogaga` database.
4. Open the `categories`, `albums`, and `tracks` tables; inspect the column names, data types, and rows.
5. Compare an album row with the columns that describe the album's properties.

In HeidiSQL, the connection type, host, user, and password must match the local XAMPP installation. Use the settings agreed on by your instructor.

## Exercise: read a table

Choose a row from `albums` in the database and write down:

1. Which values belong to that row?
2. Which columns describe those values?
3. Which data type seems appropriate for each column?
4. How is a row different from a column?
5. Why is phpMyAdmin or HeidiSQL not the same thing as the database?

## RadioGaga assignment

Open the provided RadioGaga database in phpMyAdmin or HeidiSQL. Do not change any data yet. Create a small overview of the tables and note the columns and data types for each table. The learning model contains `categories`, `albums`, and `tracks`; the import already includes all three tables and their sample data.

## Check your understanding

- Can you explain what database, table, row, column, and data type mean?
- Can you open a table in phpMyAdmin or HeidiSQL and view its structure?
- Can you say where you expect to find album data and where to find track data?

---

[Previous](03_PHP_Basics_Recap.md) | [Next: week 2](06_Week_02_Relationships_and_Keys.md)
