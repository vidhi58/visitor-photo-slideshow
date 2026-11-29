# Manual Test Plan

Tested locally with PHP's built-in server:
`php -d upload_max_filesize=5M -d post_max_size=30M -S localhost:8000`

Browser used: ______  Date: ______

| # | Test | Steps | Expected result | Result (Pass/Fail) | Notes |
|---|------|-------|-----------------|--------------------|-------|
| 1 | Valid upload | Open the form, enter a name, choose one JPG, tick consent, click Upload | "Thank you" page; photo appears in `uploads/`; entry appears in `data/visitors.json` | | |
| 2 | Slideshow shows a new photo | Keep `slideshow.php` open in one tab, upload a photo from another tab | New photo appears within about 3 to 8 seconds with the visitor's name | | |
| 3 | Returning visitor | In the same browser, upload a second photo with the same name | Both photos are under the same visitor ID in `visitors.json` and both play in the slideshow | | |
| 4 | New visitor (private window) | Open the form in a private window and upload with a different name | A different visitor ID is created; `myphotos.php` in that window shows only its own photo | | |
| 5 | Fake image | Rename a `.txt` file to `.jpg` and upload it | Error: only valid JPG, PNG or WebP photos allowed; nothing is saved | | |
| 6 | Wrong file type | Try uploading a PDF or `.gif` | Rejected with an error | | |
| 7 | File too large | Upload a photo larger than 5 MB | Error: photo too large; nothing is saved | | |
| 8 | Too many photos | Select 6 photos at once and upload | Error: at most 5 photos at a time | | |
| 9 | Consent required (server side) | In PowerShell: `curl.exe -F "name=Test" -F "photos[]=@C:\path\to\photo.jpg" http://localhost:8000/upload.php` | Error: you must agree to show your photos publicly | | |
| 10 | Empty or long name | Submit with the name empty, then with 60 characters | Rejected both times (the name must be 1 to 50 characters) | | |
| 11 | Simultaneous uploads | Prepare two tabs (or two browsers) with photos chosen, then click Upload in both as close together as you can | Both succeed; `visitors.json` is still valid and contains both visitors | | |
| 12 | Delete own photo | On `myphotos.php`, delete one photo and confirm | Photo disappears from the page, from `uploads/` and from the slideshow | | |
| 13 | Cannot delete without a cookie | In PowerShell: `curl.exe -X POST -d "file=00000000000000000000000000000000.jpg" http://localhost:8000/delete.php` | Error "Invalid request"; nothing is deleted | | |
| 14 | Cannot delete another visitor's photo | Copy a photo name from visitor A's record, then delete it from visitor B's browser using a changed form value | Error "Photo not found"; the photo remains | | |
| 15 | No photos for a new browser | Open `myphotos.php` in a private window before uploading | "No photos found for this browser" | | |

## Summary

Tests passed: __ of 15

## Bugs found and fixed

(Write here anything that failed, what caused it, and how you fixed it.)