# RadioGaga -- Introduction

**Web Development Backend | RadioGaga Project**  
**Topic:** PHP and MySQL | **Format:** individual assignment

> **From Calculator++ to RadioGaga**  
> In Calculator++, you used PHP to calculate values from a form. In RadioGaga, you take the next step: retrieve data from a database and use PHP to build a dynamic website with it.

## 1. Welcome to RadioGaga

Imagine a small online music service that wants a website where visitors can browse albums and listen to tracks. The design is already mostly known; as the backend developer, your main task is to organize the data and display the right information on the page.

You are building **RadioGaga**, a music website with a homepage and a playlist page. Album and track information comes from a **MySQL database**. You use **PHP** to read that information and make the page dynamic.

The original assignment requires **exactly three albums, each with three tracks**, and one video per album. This remains the starting point for the basic version.

## 2. What will you build?

You will deliver a working website with:

- **Homepage:** a recognizable introduction, logo, and navigation to the playlist.
- **Playlist page:** three albums with an image and album title.
- **Album selection:** a visitor chooses an album; PHP uses a value from `$_GET` to retrieve the correct album.
- **Tracks:** exactly three tracks per album, clearly presented in an HTML table with title, duration, and an HTML5 audio player.
- **Video:** one relevant video for each album.
- **Database:** album and track data stored in MySQL and retrieved through PHP.

**Important:** A good-looking website is nice, but this course is mainly about backend functionality. You do not need to redesign the complete interface each time.

## 3. What will you learn?

After this project, you will be able to explain and demonstrate how to:

1. Organize a PHP project logically into files and folders.
2. Set up and populate a database with related tables.
3. Connect PHP and MySQL using **PDO**.
4. Retrieve data from a database using SQL (`SELECT`).
5. Select an album with `$_GET` and validate the input.
6. Convert database data into HTML using `foreach` and arrays.
7. Display data safely with `htmlspecialchars()`.
8. Use functions with return values to retrieve database data and pass it to display functions.
9. Test your application and locate errors effectively.

You will use familiar techniques from Calculator++, such as variables, conditionals, functions, and superglobals, in a new context. The [PHP basics recap](03_PHP_Basics_Recap.md) briefly reviews this prior knowledge; it does not count as an additional teaching week.

## 4. What should you already know?

We assume you know the basics of **HTML and CSS** and have worked with **PHP** before. This includes variables, types, operators, `if`/`else`/`elseif`, simple functions, `$_GET`/`$_POST`, and `require`/`include`.

Use the recap for a quick review. The main **new or more advanced** topics are MySQL, relationships between data, SQL queries, PDO, and building functions that retrieve and pass on data.

## 5. How will you work?

You will work independently, but you may consult with classmates. You write your own code and must be able to explain how it works. The lesson sequence consists of short explanations, small exercises, and project assignments. You will build the website step by step.

You will work locally with **VS Code**, **XAMPP** (Apache, PHP, and MySQL), and **phpMyAdmin**. Test regularly in the browser and back up your project and database.

## 6. What will be assessed?

A successful basic version meets the functional requirements of the assignment. We will also look at:

- Correct database connection and working SQL queries.
- Understandable PHP code with logical file names.
- Safe handling of input and output.
- Clear navigation and a usable interface.
- No PHP errors visible during normal use.
- A working demonstration in which you can explain your choices.

The detailed assessment criteria and any extensions will be provided in a separate document.

## 7. Structure of the learning materials

The available project documentation is:

| File | Contents |
|---|---|
| `00_RadioGaga_Introduction.md` | What will you build and learn? (this document) |
| `01_Schedule.md` | Schedule for nine teaching weeks and the professional project week |
| `02_Table_of_Contents.md` | Overview of the project documentation |
| `03_PHP_Basics_Recap.md` | Entry-level recap of Calculator++ (not an extra teaching week) |
| `04_Week_01_Databases_and_Tools.md` and `06_Week_02_...md` through `13_Week_09_Finalize_and_Submit.md` | Lessons about databases, SQL, PHP, and delivery |
| `05_Importing_the_Database.md` | Steps for importing and checking the practice database |
| `radiogaga.sql` | Database with three categories, three albums, and nine tracks |
| `assets/` | Three original album illustrations and a RadioGaga banner |
| `WEDE - RadioGaga - 25SD - assignment.docx` | The original assignment and requirements |

The lesson sequence lasts nine weeks; the recap does not add a week. In week 10, you will work on custom or additional requirements during the professional project week. Database concepts and SQL are introduced from week 1. The basic assignment focuses on `SELECT`, optionally with `WHERE` and `ORDER BY`; `INSERT`, `UPDATE`, and `DELETE` are not required. The learning model adds categories so you can practise filtering and reusable functions; the three required albums remain unchanged.

The included audio and video paths are **example paths**: the media files themselves are not included. Use your own media or media that can legally be reused, and update the paths. The three fictional albums form a shared practice dataset; you may choose your own albums later as long as you meet the assignment requirements.

## 8. Useful resources

- [PHP Manual](https://www.php.net/manual/en/)
- [PDO: database connections](https://www.php.net/manual/en/book.pdo.php)
- [MySQL documentation](https://dev.mysql.com/doc/)
- [HTML audio element (MDN)](https://developer.mozilla.org/en-US/docs/Web/HTML/Element/audio)
- [W3Schools -- PHP MySQL](https://www.w3schools.com/php/php_mysql_intro.asp)

---

**Next step:** [01 -- Schedule](01_Schedule.md)  
**Back to the table of contents:** [02 -- Table of Contents](02_Table_of_Contents.md)
