# RadioGaga -- Schedule

[Introduction](00_RadioGaga_Introduction.md) | [Table of Contents](02_Table_of_Contents.md) | [Assignment brief](../WEDE%20-%20RadioGaga%20-%2025SD%20-%20assignment.docx)

## Goal and starting points

Over nine teaching weeks, you will build a dynamic music website with PHP and MySQL step by step. In week 10, you will work on custom or additional requirements during the professional project week. This is an individual assignment.

Database knowledge is developed throughout the course: first you learn to understand data and relationships, then to inspect and manage databases with phpMyAdmin or HeidiSQL, then to write SQL queries, and finally to retrieve and display the results with PHP.

Start with the [PHP basics recap from Calculator++](03_PHP_Basics_Recap.md). This is a brief introductory review, not an additional teaching week. The basic assignment mainly asks you to retrieve data. Students write `SELECT` queries for this, optionally with `WHERE` and `ORDER BY`. `INSERT`, `UPDATE`, and `DELETE` are not required for the basic assignment. The initial data is provided in `radiogaga.sql`. Import it in week 1 by following the [import instructions](05_Importing_the_Database.md).

## Weekly schedule

| Week | Lesson material | Topic | Outcome by the end of the week |
|---:|---|---|---|
| 1 | [Databases and tools](04_Week_01_Databases_and_Tools.md); [import instructions](05_Importing_the_Database.md) and [`radiogaga.sql`](../radiogaga.sql) | Database concepts, tables, rows/records/tuples, columns and data types; introduction to phpMyAdmin and HeidiSQL; import and check the starter database | The student imports `radiogaga.sql` and can check the three categories, three albums, nine tracks, and their table structure. |
| 2 | [Relationships and keys](06_Week_02_Relationships_and_Keys.md) | Modeling tables, PK, FK, `AUTO_INCREMENT`, categories, one-to-many relationships, and normalization from N0 to 1NF, 2NF, and 3NF | The imported model can be explained: categories, albums, and tracks with primary and foreign keys are worked out. |
| 3 | [SQL: SELECT](07_Week_03_SQL_SELECT.md) | `SELECT`, `FROM`, choosing columns, aliases, and checking results in a database management tool | The student can retrieve specific data from a table. |
| 4 | [SQL: WHERE and ORDER BY](08_Week_04_SQL_WHERE_ORDER_BY.md) | Filtering, combining conditions, sorting, and retrieving album/track data | Queries show only the requested albums or tracks in an agreed order. |
| 5 | [PHP and PDO](09_Week_05_PHP_and_PDO.md) | PDO, `dbConnect()`, and functions that return arrays containing database data | PHP can retrieve database data and a function can return results as an array. |
| 6 | [Choose an album with GET](10_Week_06_Choose_Album_with_GET.md) | `$_GET`, input validation, `getAlbum()`, category filtering, and prepared statements | An album is retrieved safely through a function; albums can also be filtered by category. |
| 7 | [Displaying data](11_Week_07_Display_Data.md) | `showAlbum()` and `showAlbums()` use return values, `foreach`, tables, images, audio, and video | Display functions use the arrays from data functions to render the playlist dynamically. |
| 8 | [Integration and testing](12_Week_08_Integration_and_Testing.md) | Integration, testing queries and input, troubleshooting, and navigation accessibility | All basic functionality is integrated and checked. |
| 9 | [Finalize and submit](13_Week_09_Finalize_and_Submit.md) | Check requirements, document, demonstrate, and reflect | The student submits the basic assignment and can explain the database and PHP functions. |
| 10 | Professional project week | Custom / additional requirements for an existing application | An agreed extension is built, tested, and explained. |

## Milestones

| When | Milestone | Check |
|---|---|---|
| After week 1 | Starter database ready | The import succeeds; `categories`, `albums`, and `tracks` exist and contain 3, 3, and 9 rows respectively. |
| After week 2 | Data model ready | Albums and tracks are in separate tables; the relationship and PK/FK are explained. |
| After week 4 | SQL basics work | The student can run a `SELECT`, filter, and sort in phpMyAdmin or HeidiSQL. |
| After week 6 | PHP can retrieve the selected album | A valid album ID from the URL returns the expected results; invalid input does not produce a visible PHP error. |
| After week 8 | Feature-complete basic version | Homepage, playlist, albums, tracks, and media work together. |
| After week 9 | Ready to submit | Requirements are checked, the code and database can be explained, and the website is demonstrated. |

## Workflow and scope

1. Understand the data and schema before writing PHP code.
2. Run SQL queries in phpMyAdmin or HeidiSQL first; then check the same query from PHP.
3. Use prepared statements for URL input and check whether the selected album exists.
4. Display database data safely, for example with `htmlspecialchars()`.
5. Test normal cases and edge cases, such as a missing or unknown album ID.
6. Keep `radiogaga.sql` as a recovery file. The basic assignment retrieves data; students do not need to build an administration interface or CRUD functionality.
7. Reserve the tenth week for custom or additional requirements. Start only when the basic version works reliably and the extension has been agreed upon.

## Minimum submission

- A homepage with a logo, navigation, heading, and link to the playlist.
- A playlist page with exactly three albums and exactly three tracks per album.
- A relational MySQL database with album and track data and suitable PK/FK.
- Categories for albums to practise retrieval with an optional category filter; the playlist can still show all three albums.
- A working `SELECT` flow with album selection via `$_GET`; filters and sorting where appropriate.
- An image and one video per album, plus playable tracks with HTML5 audio.
- A clear project structure, without visible PHP errors.
- A short demonstration in which the student can explain the data model, a query, and the PHP display.

---

[Back to introduction](00_RadioGaga_Introduction.md) | [Table of Contents](02_Table_of_Contents.md) | [PHP basics recap](03_PHP_Basics_Recap.md)
