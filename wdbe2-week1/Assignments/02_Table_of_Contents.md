# RadioGaga -- Table of Contents

[Introduction](00_RadioGaga_Introduction.md) | [Schedule](01_Schedule.md) | [Assignment brief](../WEDE%20-%20RadioGaga%20-%2025SD%20-%20assignment.docx)

---

## Welcome to RadioGaga

In this project, you will build a dynamic music website with a homepage and a playlist featuring albums, tracks, and videos. PHP retrieves album and track data from a relational MySQL database.

The lesson sequence lasts nine weeks. In week 10, you will work on custom or additional requirements. Database knowledge is revisited in every phase: from tables and keys to `SELECT` queries and displaying results with PHP.
For week 1, there is a short [PHP basics recap from Calculator++](03_PHP_Basics_Recap.md); it is not an additional teaching week.

## How to use this documentation

1. Start with the [introduction](00_RadioGaga_Introduction.md).
2. Check the [schedule](01_Schedule.md) for the goals and outcomes of each week.
3. Before or at the start of week 1, import the starter database using the [import instructions](05_Importing_the_Database.md) and the [`radiogaga.sql`](../radiogaga.sql) file.
4. Work through the weekly documents in order.
5. Also read the [original assignment](../WEDE%20-%20RadioGaga%20-%2025SD%20-%20assignment.docx) for the complete functional requirements.

## Project documentation

- [00 -- RadioGaga Introduction](00_RadioGaga_Introduction.md)
- [01 -- Schedule](01_Schedule.md)
- [02 -- Table of Contents](02_Table_of_Contents.md)
- [03 -- PHP Basics Recap from Calculator++ (not an extra week)](03_PHP_Basics_Recap.md)
- [04 -- Week 1: Databases and Tools](04_Week_01_Databases_and_Tools.md)
- [05 -- Import and Check the Database (for week 1)](05_Importing_the_Database.md)
- [SQL starter file](../radiogaga.sql)
- [06 -- Week 2: Relationships and Keys](06_Week_02_Relationships_and_Keys.md)
- [07 -- Week 3: SQL SELECT](07_Week_03_SQL_SELECT.md)
- [08 -- Week 4: SQL WHERE and ORDER BY](08_Week_04_SQL_WHERE_ORDER_BY.md)
- [09 -- Week 5: PHP and PDO](09_Week_05_PHP_and_PDO.md)
- [10 -- Week 6: Choose an Album with GET](10_Week_06_Choose_Album_with_GET.md)
- [11 -- Week 7: Displaying Data](11_Week_07_Display_Data.md)
- [12 -- Week 8: Integration and Testing](12_Week_08_Integration_and_Testing.md)
- [13 -- Week 9: Finalize and Submit](13_Week_09_Finalize_and_Submit.md)
- [Assignment brief -- WEDE RadioGaga](../WEDE%20-%20RadioGaga%20-%2025SD%20-%20assignment.docx)

## What will you build?

- A homepage with a logo and navigation to the playlist.
- A playlist with exactly three albums and three tracks per album.
- An album selection where PHP processes an album ID from `$_GET`.
- Track information from MySQL, displayed with title, duration, and an HTML5 audio player.
- An image and a suitable video for each album.

## Database and SQL in this assignment

You will learn about databases, tables, rows/records (also called tuples), columns, data types, primary and foreign keys, and `AUTO_INCREMENT`. You will practise with phpMyAdmin and/or HeidiSQL and learn how a data model can be split from an unstructured list (N0), through 1NF and 2NF, into 3NF.

For the basic assignment, retrieve data with `SELECT`. You will learn to filter results with `WHERE` and sort them with `ORDER BY` where needed. `INSERT`, `UPDATE`, and `DELETE` are not part of the required basic functionality; the starter data is in `radiogaga.sql` and is imported in week 1.
The learning model adds categories to albums so you can practise filters and functions with parameters. This does not change the number of required albums or teaching weeks.

---

[Start with the introduction](00_RadioGaga_Introduction.md) → [Review PHP basics](03_PHP_Basics_Recap.md)
