# Week 8 -- Integration and Testing

[Table of Contents](02_Table_of_Contents.md) | [Previous: week 7](11_Week_07_Display_Data.md) | [Next: week 9 -- Finalize and Submit](13_Week_09_Finalize_and_Submit.md)

## Learning objectives

After this lesson, you can:

- explain the full path from database to browser;
- check queries separately and through the application;
- systematically test normal input, edge cases, and missing data;
- locate errors in the database, SQL, PHP, or HTML.

## The data flow

Follow one album from start to finish:

1. The album is stored as a row in `albums`.
2. Tracks refer to that album with `tracks.album_id`.
3. The URL provides an album ID through `$_GET`.
4. PHP validates the value and runs a prepared `SELECT` with PDO.
5. PHP receives the result set.
6. The page safely converts the values into HTML and media paths.

If a part does not work, first determine at which step the expected value is missing.

For media problems, first check whether the example paths in `radiogaga.sql` have been replaced with working audio and video files. The three album illustrations are included.

## Test matrix

| Test | Expected result |
|---|---|
| Open the homepage | The page loads and navigation to the playlist is visible. |
| Select each of the three albums | The title, image, video, and tracks match the selected album. |
| Album ID is missing | The page responds clearly without a visible PHP error. |
| Album ID is text or a negative number | The input is rejected; the query is not run with invalid input. |
| Numeric ID does not exist | A clear message or empty state appears; no unintended album is shown. |
| Album has no matching tracks | The page remains usable and indicates that there are no tracks. |
| Open media | Audio, image, and video refer to existing, accessible files. |
| Navigate between albums | All album links work and can be clicked. |

## Check a database query

If a page displays unexpected data:

1. Run the same `SELECT` in phpMyAdmin or HeidiSQL.
2. Check the `WHERE` value and the table relationship.
3. Check that the parameter in PHP matches the expected album ID.
4. Check the number of rows and the name of each column in the result set.
5. Only then check the HTML and media paths.

Remove temporary debug output such as `var_dump()` when you are done.

## RadioGaga assignment

Run the complete test matrix. For each failed test, note the step where the problem occurs and the correction you made. Repeat the test after the correction and check that the other albums still work.

## Check your understanding

- Can you explain the complete data flow without looking at the code?
- How do you know whether the problem is in SQL or in the HTML display?
- Which input is an edge case for selecting an album?
- Are there any visible PHP errors or test output left?

---

[Previous: week 7](11_Week_07_Display_Data.md) | [Next: week 9](13_Week_09_Finalize_and_Submit.md)
