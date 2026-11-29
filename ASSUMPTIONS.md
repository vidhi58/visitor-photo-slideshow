# Assumptions

Every gap in the brief that I filled, and why.

| # | Gap in the brief | What I chose | Why |
|---|------------------|--------------|-----|
| 1 | How is a returning visitor identified? | A random cookie (`visitor_id`, 32 hex characters, valid 1 year) | No login or email needed, so uploading stays quick. The cookie is random, so it cannot be guessed. It is `HttpOnly`, so page scripts cannot read it. |
| 2 | What if the visitor uses another browser or device, or clears cookies? | They are treated as a new visitor | Accepted trade-off of the cookie approach. Their old photos stay in the slideshow, but they cannot manage them from the new browser. |
| 3 | Who sees the slideshow? | One shared slideshow page (`slideshow.php`) on a TV or computer, showing all visitors' photos | The brief says photos play on a display, not per person. |
| 4 | How long does each photo play? | 5 seconds | A short, readable duration. It is set in `slideshow.php`. |
| 5 | How does a new upload appear "as soon as it completes"? | The slideshow checks for new photos every 3 seconds, and a new photo plays next | Polling is simple and needs no extra software. A delay of a few seconds is acceptable. |
| 6 | What plays for a returning visitor? | Their earlier photos stay in the slideshow rotation, oldest first | The brief says previous photos play too. |
| 7 | Privacy and consent | A required consent checkbox saying photos will be shown publicly, checked in the browser and again on the server | Photos of people are shown in public. |
| 8 | Can a visitor remove a photo? | Yes, on the My Photos page. Only the visitor whose cookie matches can delete, and the file is removed from disk | People must be able to withdraw consent. |
| 9 | Allowed file types | JPG, PNG, WebP, checked by the real file content, not the file name | A renamed file such as `virus.exe` is rejected. |
| 10 | Corrupt or fake images | Rejected if PHP cannot read them as an image | Stops broken files from appearing in the slideshow. |
| 11 | Maximum photo size | 5 MB per photo | Large enough for phone photos, small enough to protect the server. |
| 12 | Maximum photos per upload | 5 | Prevents one person from flooding the slideshow. |
| 13 | Name rules | Required, maximum 50 characters, shown as plain text | Prevents code from being injected through the name. |
| 14 | Several people upload at once | The data file is locked while it is being written, so uploads queue briefly and no record is lost | Two writes to one file at the same moment could corrupt it. |
| 15 | Storage | Photos in the `uploads/` folder, records in `data/visitors.json`, no database | Simple to run and explain, and it is the stack I chose. Not suitable for thousands of users. |
| 16 | Stored file names | Random names, not the original names | Stops guessing, overwriting and unsafe file names. |
| 17 | Moderation | None. There is no admin page to remove inappropriate photos | Out of scope for this assignment. Listed as a limitation. |
| 18 | Deployment | Runs locally with PHP's built-in server | Enough for a demo. A public version would need HTTPS and rate limiting. |

## Known limitations
- Anyone who knows a photo's file URL can open it directly.
- There is no limit on how many times one person can upload over time.
- Old photos are never removed automatically, so there is no retention policy.