# Architecture

## 1. Stack choice and reasons

| Part | Choice | Reason |
|------|--------|--------|
| Server language | PHP (built-in server for local use) | I already know PHP, and it needs no framework. Every file is small enough to explain. |
| Storage for records | One JSON file, `data/visitors.json` | The brief did not need a database. A file is easy to inspect and explain. |
| Storage for photos | `uploads/` folder | Simple, and the browser can load images straight from it. |
| Frontend | Plain HTML, CSS and JavaScript | No build step or libraries to install. |
| Returning visitor ID | Random cookie | No login needed, so uploading stays quick. |
| Live updates | The slideshow checks the server every 3 seconds | Simpler than WebSockets, and a few seconds of delay is acceptable. |

## 2. Components

```mermaid
flowchart LR
    V[Visitor browser] -->|name, photos, consent| I[index.php<br/>upload form]
    I -->|POST| U[upload.php<br/>validate and save]
    U -->|save image| UP[(uploads/ folder)]
    U -->|lock, then write| D[(data/visitors.json)]
    V -->|view or delete my photos| M[myphotos.php]
    M -->|POST| X[delete.php]
    X --> UP
    X --> D
    TV[TV or computer display] --> S[slideshow.php]
    S -->|every 3 seconds| P[photos.php<br/>list of photos]
    P -->|read, shared lock| D
    S -->|load images| UP
```

## 3. Flow: upload to slideshow

```mermaid
sequenceDiagram
    participant V as Visitor
    participant U as upload.php
    participant D as visitors.json
    participant S as slideshow.php (TV)
    participant P as photos.php
    V->>U: name, photos, consent
    U->>U: check consent, size, real file type, valid image
    U->>U: read visitor_id cookie, or create a new one
    U->>D: lock, add photo records, unlock
    U-->>V: Thank you page
    loop every 3 seconds
        S->>P: any new photos?
        P->>D: read list (shared lock)
        P-->>S: all photos, oldest first
    end
    S->>S: new photo plays next for 5 seconds, then normal rotation
```

## 4. Data model

`data/visitors.json` is an object. Each key is a visitor ID, which is the value of that visitor's cookie.

```json
{
  "a1b2c3d4e5f60718293a4b5c6d7e8f90": {
    "name": "Vidhi",
    "photos": [
      { "file": "9f8e7d6c5b4a39281706f5e4d3c2b1a0.jpg", "uploaded_at": "2026-11-29T15:43:00+05:30" }
    ]
  }
}
```

| Field | Meaning |
|-------|---------|
| Visitor ID (key) | 32 random hex characters. Identifies a returning visitor. |
| `name` | Name typed by the visitor, maximum 50 characters, shown as plain text. |
| `photos[].file` | Random file name of the saved image in `uploads/`. |
| `photos[].uploaded_at` | Upload time. The slideshow sorts by this, oldest first. |

## 5. Design decisions

- **Returning visitors:** if the browser sends a valid `visitor_id` cookie, new photos are added to that visitor's record. Older photos stay in the slideshow list.
- **Privacy and consent:** the consent box is required, and the server checks it again. A visitor can delete their own photos on `myphotos.php`, and `delete.php` only allows deleting photos that belong to the visitor's cookie.
- **File validation:** the real type is read from the file content (JPG, PNG, WebP), `getimagesize` rejects fake or corrupt images, and each photo is limited to 5 MB. A visitor can upload 5 photos at a time.
- **Several uploads at once:** `flock` locks the JSON file during writes. A second upload waits briefly, so no records are lost. Reads use a shared lock.
- **Safe file names:** saved files get random names, and `delete.php` only accepts names in that exact format. This blocks path tricks such as `../`.

## 6. Limitations

- One JSON file is not suitable for thousands of visitors. A database would be the next step.
- The cookie is per browser, so a new device means a new visitor.
- There is no admin moderation page.
- Anyone who knows a photo's file name can open it directly.
- The slideshow polls, so a new photo can take a few seconds to appear.