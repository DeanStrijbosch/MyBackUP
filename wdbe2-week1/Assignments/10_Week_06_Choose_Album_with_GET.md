# Week 6 -- Choose an Album with GET

[Table of Contents](02_Table_of_Contents.md) | [Previous: week 5](09_Week_05_PHP_and_PDO.md) | [Next: week 7 -- Displaying Data](11_Week_07_Display_Data.md)

## Learning objectives

After this lesson, you can:

- explain how a query parameter ends up in `$_GET`;
- check whether an album ID exists and has a valid format;
- safely pass a parameter to SQL with a prepared statement;
- have a function return whether one album was found, or `null` if it was not;
- retrieve multiple albums by category with an optional filter;
- handle an album with no results appropriately.

For the first tests, use `album_id=1`, `album_id=2`, and `album_id=3` from the imported database.

## A value from the URL

A link can point to, for example, `playlist.php?album_id=2`. PHP reads the parameter from `$_GET['album_id']`. All URL input is untrusted: a visitor can change the value.

First check that the input is a positive integer:

```php
$albumId = filter_input(INPUT_GET, 'album_id', FILTER_VALIDATE_INT);

if ($albumId === false || $albumId === null || $albumId < 1) {
    http_response_code(400);
    exit('Choose a valid album.');
}
```

Adapt the error handling to the existing project structure. A non-existent but numeric ID must also be handled as an album that was not found.

## `getAlbum()` returns one album

```php
function getAlbum(int $albumId): ?array
{
    $pdo = dbConnect();
    $statement = $pdo->prepare(
        'SELECT id, category_id, title, image_path, video_url
         FROM albums
         WHERE id = :id'
    );
    $statement->execute(['id' => $albumId]);
    $album = $statement->fetch();

    return $album === false ? null : $album;
}

$album = getAlbum($albumId);
```

`getAlbum()` returns one associative array, or `null` if the ID does not exist. The `:id` placeholder separates the SQL structure from the input value. Do not insert input into the SQL query using string concatenation.

## `getAlbums()` with a category filter

```php
function getAlbums(?int $categoryId = null): array
{
    $pdo = dbConnect();
    $sql = 'SELECT id, category_id, title, image_path, video_url FROM albums';
    $parameters = [];

    if ($categoryId !== null) {
        $sql .= ' WHERE category_id = :category_id';
        $parameters['category_id'] = $categoryId;
    }

    $sql .= ' ORDER BY title ASC';
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);

    return $statement->fetchAll();
}

$allAlbums = getAlbums();
$categoryId = 1; // replace with an existing ID from categories
$categoryAlbums = getAlbums($categoryId);
```

Without an argument, the function returns all albums; with a category ID, it returns only the associated albums. The value is bound as a prepared statement parameter.

For tracks from the selected album:

```php
$trackStatement = $pdo->prepare(
    'SELECT title, duration_seconds, audio_path
     FROM tracks
     WHERE album_id = :album_id
     ORDER BY title ASC'
);
$trackStatement->execute(['album_id' => $albumId]);
$tracks = $trackStatement->fetchAll();
```

## Exercise

1. Create album links with an `album_id` query parameter.
2. Read the value and check its type and boundary value.
3. Test: parameter missing, text, zero, negative, an existing ID, and a numeric but non-existent ID.
4. Use a prepared statement for the album query.
5. Check that an invalid value does not add a PHP warning or SQL error to the page.

## RadioGaga assignment

Use the `dbConnect()` from week 5 inside `getAlbum()` and `getAlbums()`. Retrieve the selected album with `getAlbum($albumId)` and handle a `null` result. Test `getAlbums()` both without a filter and with an existing `category_id`. The original assignment has three albums; categories are a learning model for practising parameters and filtering, not an additional CRUD requirement.

## Check your understanding

- Why can a user change `$_GET`?
- Why is a prepared statement necessary, even if you validate the input?
- What is the difference between an invalid input value and a valid format that does not return an existing album?
- What does `getAlbum()` return if the ID is valid but does not exist?
- What is the difference between `getAlbums()` and `getAlbums($categoryId)`?

---

[Previous: week 5](09_Week_05_PHP_and_PDO.md) | [Next: week 7](11_Week_07_Display_Data.md)
