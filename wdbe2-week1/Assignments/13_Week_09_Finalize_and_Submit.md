# Week 9 -- Finalize and Submit

[Table of Contents](02_Table_of_Contents.md) | [Previous: week 8](12_Week_08_Integration_and_Testing.md) | [Schedule](01_Schedule.md)

## Learning objectives

After this lesson, you can:

- check the RadioGaga requirements and demonstrate that the basic assignment works;
- explain the data model, the PK/FK relationship, and the main `SELECT` query;
- start your project using the documentation;
- give a demonstration and reflect on areas for improvement.

Before submission, replace the example paths for audio and video with files that are actually accessible and used legally. A successful SQL import alone does not make the media players work.

## Submission checklist

### Website

- [ ] The homepage has a logo, navigation, heading, and link to the playlist.
- [ ] The navigation is clear, and all clickable elements have the requested hover effects.
- [ ] The playlist is a separate page and displays exactly three albums.
- [ ] Each album displays an image and one relevant video.
- [ ] Each album has exactly three tracks with a title, duration, and working HTML5 audio.
- [ ] A visitor can navigate between albums.

### Database and PHP

- [ ] Album and track data comes from the database.
- [ ] The tables and their relationship are known; the PK and FK can be identified.
- [ ] PHP creates a PDO connection and uses `SELECT`.
- [ ] Album selection via `$_GET` is validated and the query uses a prepared statement.
- [ ] Database data is displayed safely in HTML.
- [ ] No PHP errors, debug output, or database passwords are visible.

### Testing and explanation

- [ ] The test matrix from week 8 has been completed.
- [ ] The student can explain one album query, including the table, columns, and `WHERE`.
- [ ] The student can explain how a track is related to an album.
- [ ] The student can start the project locally or explain the steps to do so.

## Demonstration sequence

1. Show the homepage and navigation.
2. Select each album and show its image, video, and three associated tracks.
3. Play a track.
4. In phpMyAdmin or HeidiSQL, show the tables, columns, PK, and FK.
5. Run an example `SELECT` and explain how PHP uses the data.
6. Test a missing or invalid album ID.

## Reflection

Briefly answer:

- Which database concept was new or difficult?
- How did you check that a `SELECT` returns the correct data?
- How do you use the PK and FK in your data model?
- What would you improve if you had more time?
- What extension would be suitable for the professional project week?

## Week 10: professional project week

In the tenth week, you will work on custom or additional requirements. First discuss the desired extension and check that the basic assignment remains stable. New functionality extends the basic version; it does not replace the required working playlist.

---

[Previous: week 8](12_Week_08_Integration_and_Testing.md) | [Back to the table of contents](02_Table_of_Contents.md)
