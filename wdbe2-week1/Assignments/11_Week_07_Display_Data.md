# Week 7 -- Displaying Database Data

[Table of Contents](02_Table_of_Contents.md) | [Previous: week 6](10_Week_06_Choose_Album_with_GET.md) | [Next: week 8 -- Integration and Testing](12_Week_08_Integration_and_Testing.md)

## Learning objectives

After this lesson, you can:

- loop through a result set with `foreach`;
- safely place database values in HTML;
- integrate album and track results into the existing page display;
- call data functions from display functions;
- populate media attributes with paths from the database.

## Data functions and display functions

Keep functions that retrieve data separate from functions that display HTML. `getAlbum()` and `getAlbums()` return arrays; `showAlbum()` and `showAlbums()` use those results for display. By default, `showAlbums()` displays all albums and can optionally pass a category ID:

```php
function showAlbums(?int $categoryId = null): void
{
    $albums = getAlbums($categoryId);

    foreach ($albums as $album) {
        echo '<a href="playlist.php?album_id=' . (int) $album['id'] . '">'
            . htmlspecialchars($album['title'], ENT_QUOTES, 'UTF-8')
            . '</a>';
    }
}

function showAlbum(int $albumId): void
{
    $album = getAlbum($albumId);

    if ($album === null) {
        echo '<p>This album was not found.</p>';
        return;
    }

    echo '<h1>' . htmlspecialchars($album['title'], ENT_QUOTES, 'UTF-8') . '</h1>';
}
```

Calling `showAlbums()` retrieves all albums; `showAlbums($categoryId)` passes the filter to `getAlbums()`. `showAlbum($albumId)` uses the single array returned by `getAlbum()`. Escaping is still needed for text from the database.

## From a track result to HTML

A query result is data, not HTML. PHP loops through the track array with `foreach` and creates a table row for each row:

```php
<?php foreach ($tracks as $track): ?>
    <tr>
        <td><?php echo htmlspecialchars($track['title'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo (int) $track['duration_seconds']; ?></td>
        <td>
            <audio controls>
                <source
                    src="<?php echo htmlspecialchars($track['audio_path'], ENT_QUOTES, 'UTF-8'); ?>"
                    type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
        </td>
    </tr>
<?php endforeach; ?>
```

The exact MIME type depends on the media files you use. Use an appropriate value if the source is not an MP3. Escape text and attributes before displaying database values in HTML.

The database refers to `assets/album-neon.svg`, `assets/album-orbit.svg`, and `assets/album-echo.svg`. These images are included. Audio (`media/audio/...`) and video (`media/video/...`) are **not included yet**; provide your own legally usable files and update the paths in the database if needed.

## Album image and video

The album query can provide the title, image, and video URL. Use the title as the visible name and as the image's alternative text. Check that the paths or URLs exist and are accessible to the browser.

An album overview is also navigation: the link to each album passes its ID in the query string. Make sure all albums remain accessible, including when one album is currently selected.

## Exercise

1. Loop through the album results with `foreach` and create a link for each album.
2. Display the title and image of the selected album.
3. Loop through the tracks and create the requested table with title, duration, and an audio player.
4. Add the corresponding video.
5. Check the HTML in the browser and test an album with multiple tracks.

## RadioGaga assignment

Create `showAlbum($albumId)` and `showAlbums()` as display functions. Have them call `getAlbum()` and `getAlbums()` and safely display the returned arrays. Call `showAlbums()` for the overview and `showAlbum($albumId)` for the selected album. Then integrate the track query and media while maintaining the separation between data and presentation.

## Check your understanding

- What does `$tracks` contain before the `foreach` starts?
- Which function retrieves the data, and which function creates the HTML?
- Which array does `getAlbum()` pass to `showAlbum()`?
- Why use `htmlspecialchars()` for a title from the database?
- How do you check that a path from the database is actually usable?
- What does the visitor see when a query returns no tracks?

---

[Previous: week 6](10_Week_06_Choose_Album_with_GET.md) | [Next: week 8](12_Week_08_Integration_and_Testing.md)
