# DAILYNEWS_CI4 - Simplified Project

## Run the project locally

1. Start MySQL in XAMPP.
2. Open Terminal and go to the project folder.
3. Run `php spark serve`.
4. Open `http://localhost:8080` in your browser.

## Main features

- View all news articles
- Open an individual article
- Browse articles by category
- Search articles
- Login and logout
- Admin dashboard
- Add, edit and delete articles

## Code organization

- `app/Controllers` contains the page and form logic.
- `app/Models` contains the database table settings.
- `app/Views` contains the pages shown in the browser.
- `app/Config/Routes.php` connects URLs to controller methods.
- `public/css/style.css` contains the common page styling.

## Article images

Images are no longer displayed on the public article pages. The optional image upload field remains in the admin form, so the existing upload code is preserved.

To clear image references from all existing articles, open phpMyAdmin, select the `dailynews` database, open the SQL tab, and run:

```sql
UPDATE articles SET image = NULL;
```

This does not delete articles or change their text. It only clears the image column.

## Database connection

The current `app/Config/Database.php` is configured for the local XAMPP MySQL socket and the `dailynews` database. If you move the project to another computer, update the database settings there.
