# AI Log

Tool used: Claude (chat). Entries are in the order they happened.

## Entry 1: Understanding the assignment
- **My prompt:** I uploaded the assignment PDF and asked "what are do in this?"
- **What the AI gave me:** A summary of the app, the four design questions (returning visitor, privacy and consent, file validation, simultaneous uploads), the required repo files and the submission rules.
- **Correct?** Yes. I checked it against the PDF.
- **What I did:** Asked for a tracker spreadsheet and a step-by-step order of work.

## Entry 2: Choosing the stack (AI was wrong)
- **My prompt:** "no django in this no database", then "php used".
- **What the AI gave me:** It first suggested Django with SQLite, and later Node.js with Express, before settling on PHP.
- **Correct?** No. The first suggestion ignored what I wanted to use, and Django also needed a database.
- **How I noticed:** I read the stack list and saw it did not match my requirements.
- **How I fixed it:** I told the AI the constraints (no Django, no database, use PHP). The new plan used PHP, a JSON file for records and an `uploads/` folder for photos.

## Entry 3: Git commands with a placeholder (AI was wrong)
- **My prompt:** I asked how to connect my project folder to a new GitHub repo.
- **What the AI gave me:** A command containing `YOUR-USERNAME` in the repository link.
- **Correct?** No. I ran it as written, and git said "Repository not found".
- **How I noticed:** The error message showed the link with the placeholder text.
- **How I fixed it:** I replaced it with my real username using `git remote set-url origin ...`, then pulled and pushed again.

## Entry 4: Writing the upload handler
- **My prompt:** I asked the AI to write `upload.php` for the name, photos and consent form.
- **What the AI gave me:** Code that checks consent, name length, file size, the real file type from the file content, and `getimagesize` for fake or corrupt images. It also sets the visitor cookie, saves photos with random names and writes to `visitors.json` under a lock.
- **Correct?** Yes. I tested a valid photo and a text file renamed to `.jpg`. The valid photo uploaded and the fake file was rejected.
- **What I learned:** Checking only the file extension is not safe, and a lock stops two uploads from damaging the JSON file.

## Entry 5: Server upload limit
- **My prompt:** I asked what to do when the upload test ran.
- **What the AI gave me:** A warning that PHP's default upload limit is 2 MB, plus a server command that raises it to 5 MB (`-d upload_max_filesize=5M -d post_max_size=30M`).
- **Correct?** Yes. Without the flags, photos over 2 MB would have failed even though the code allows 5 MB.

## Entry 6: Slideshow and live updates
- **My prompt:** I asked for the slideshow page.
- **What the AI gave me:** `photos.php` (returns the photo list as JSON) and `slideshow.php`, which checks every 3 seconds. A new photo plays next, then the normal rotation continues, and returning visitors' old photos are in the list.
- **Correct?** Yes. I opened the slideshow in one tab, uploaded from another tab, and the photo appeared within a few seconds.
- **What I learned:** Polling is simpler than WebSockets, and it is why a few seconds of delay is possible.

## Entry 7: Privacy and deleting photos
- **My prompt:** I asked for the next step after the slideshow worked.
- **What the AI gave me:** `myphotos.php` and `delete.php`. Delete only works for the visitor's own cookie and only accepts file names in the exact random format, which blocks tricks like `../`.
- **Correct?** Yes. I uploaded two photos, deleted one, and it vanished from the page, the `uploads` folder and the slideshow. A private window showed "No photos found".

## Entry 8: `.env.example` looked more complete than the code (AI was wrong)
- **My prompt:** I asked for the repo setup steps.
- **What the AI gave me:** A `.env.example` with `MAX_UPLOAD_MB` and `SLIDE_DURATION_SECONDS`.
- **Correct?** Partly. The code never reads those values. The limits are written directly in `upload.php` and `slideshow.php`.
- **How I noticed:** When writing `ASSUMPTIONS.md`, the AI pointed out that the file listed settings the code ignores.
- **How I fixed it:** I added a comment to `.env.example` explaining that the values are only documentation.