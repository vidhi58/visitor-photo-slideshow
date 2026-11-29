# Visitor Photo Slideshow

A small web app where visitors give their name, agree to public display, and upload photos. Each new photo plays on a shared slideshow screen (a TV or computer) within a few seconds. A returning visitor's earlier photos keep playing in the slideshow too.

Built for Assignment 1 at GLS University, with AI tools used for coding help. Every decision is documented in the files listed below.

## Features

- Name and photo upload form (up to 5 photos at a time, 5 MB each)
- Required consent checkbox, checked in the browser and again on the server
- Shared slideshow page: each photo plays for 5 seconds, and new uploads play next
- Returning visitors are recognized by a random cookie, and their older photos stay in the rotation
- "My Photos" page where a visitor can delete their own photos
- File validation by real file content (JPG, PNG, WebP), plus a check that the file is a valid image
- A file lock so several people can upload at the same moment without damaging the data

## Tech stack

- PHP (built-in development server, no framework)
- Plain HTML, CSS and JavaScript
- `data/visitors.json` for visitor records (no database)
- `uploads/` folder for photos

## Setup and run

You need PHP 8 or newer. On Windows, XAMPP includes PHP at `C:\xampp\php\php.exe`.

1. Clone the repo:
   ```
   git clone https://github.com/vidhi58/visitor-photo-slideshow.git
   cd visitor-photo-slideshow
   ```
2. Check that the `uploads` and `data` folders exist. They should come with the repo.
3. Start the server (Windows with XAMPP):
   ```
   C:\xampp\php\php.exe -d upload_max_filesize=5M -d post_max_size=30M -S localhost:8000
   ```
   If `php` is already on your PATH, use `php` instead of the full path.
4. Open the pages:
   - Upload form: http://localhost:8000
   - Slideshow (for the TV or display): http://localhost:8000/slideshow.php
   - My photos (view or delete): http://localhost:8000/myphotos.php

The `-d` options raise PHP's upload limits. Without them, PHP's default of 2 MB blocks larger photos.

No secrets or API keys are needed. `.env.example` only documents the default settings.

## How to use

1. Open the slideshow page on the display.
2. On another device or tab, open the upload form, enter a name, tick the consent box and upload photos.
3. The new photo appears on the slideshow within a few seconds.
4. Upload again from the same browser to be recognized as a returning visitor.
5. Open "My photos" to delete any photo.

## Project files

| File | Purpose |
|------|---------|
| `index.php` | Upload form |
| `upload.php` | Validates and saves photos, sets the visitor cookie, writes records |
| `photos.php` | Returns the list of photos as JSON for the slideshow |
| `slideshow.php` | Slideshow page for the display |
| `myphotos.php` | Shows a visitor their own photos |
| `delete.php` | Deletes a visitor's own photo |

## Documentation

- [ASSUMPTIONS.md](ASSUMPTIONS.md): every gap in the brief and the choice I made
- [ARCHITECTURE.md](ARCHITECTURE.md): stack reasons, data model and diagrams
- [AI_LOG.md](AI_LOG.md): key AI interactions, including where the AI was wrong
- [TEST_PLAN.md](TEST_PLAN.md): manual test plan with results

## Deployed link

Not deployed. The app runs locally for the demo.

## Limitations

- JSON file storage suits a demo, not thousands of users
- The cookie is per browser, so a new device counts as a new visitor
- No admin moderation page
- Run locally only: a public version would need HTTPS, rate limiting and a retention policy