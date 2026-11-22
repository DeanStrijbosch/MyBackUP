# Week 5 -- PHP and PDO

[Table of Contents](02_Table_of_Contents.md) | [Previous: week 4](08_Week_04_SQL_WHERE_ORDER_BY.md) | [Next: week 6 -- Choose an Album with GET](10_Week_06_Choose_Album_with_GET.md)

## Learning objectives

After this lesson, you can:

- explain what PDO does between PHP and MySQL;
- create a PDO connection to the local database;
- run a `SELECT` query and receive its results in PHP;
- distinguish connection settings from query logic;
- write a database function that returns a PDO object;
- write a data function that returns matching rows as an array.

First check that you have imported the database using the [import instructions](05_Importing_the_Database.md). The database is called `radiogaga`.

## `dbConnect()` returns a PDO object

Adjust the database, user, and password settings to match your local environment. Do not put real passwords in shared code or a public repository.

```php
function dbConnect(): PDO
{
    $dsn = 'mysql:host=localhost;dbname=radiogaga;charset=utf8mb4';
    $username = 'root';
    $password = '';

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
```

The DSN specifies the database driver, server, database name, and character encoding. PDO is the PHP interface the application uses to send the query to MySQL. The `return` statement gives the PDO object back to the code that calls `dbConnect()`. Follow the local project conventions for settings; do not put real passwords in shared code.

## `getAlbums()` returns an array

```php
function getAlbums(): array
{
    $pdo = dbConnect();
    $statement = $pdo->query(
        'SELECT id, category_id, title, image_path, video_url
         FROM albums
         ORDER BY title ASC'
    );

    return $statement->fetchAll();
}

$albums = getAlbums();
```

`fetchAll()` returns the matching rows as an array. `getAlbums()` returns that array; the caller can display the data. This keeps the data function separate from HTML.

## Handle errors carefully

During development, connection errors should be possible to find. Do not show database passwords, stack traces, or technical details to visitors. Follow your instructor's project conventions for logging and a general error message. Catch only errors you can actually handle.

## Exercise

1. Create `dbConnect()` and check that the function returns a PDO object.
2. Write `getAlbums()` to retrieve an explicit list of columns and return `fetchAll()`.
3. Temporarily use `var_dump(getAlbums())` to inspect the returned array; remove the test output afterwards.
4. Temporarily change the database name and investigate the resulting error. Then restore the correct setting.

## RadioGaga assignment

Put `dbConnect()` and `getAlbums()` in a shared file, such as `inc/functions.php`, and load it with `require_once`. Have `getAlbums()` return the rows; build the HTML display in a separate function. Add the category filter next week.

## Check your understanding

- What does a DSN describe?
- What does `fetchAll()` return?
- What is the difference between `return $albums` and `echo $albums`?
- Why should `var_dump()` output be removed after testing?
- Why must a database password not be visible to visitors?

---

[Previous: week 4](08_Week_04_SQL_WHERE_ORDER_BY.md) | [Next: week 6](10_Week_06_Choose_Album_with_GET.md)
