<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Photo Slideshow</title>
  <style>
    body { margin: 0; background: #000; color: #fff; font-family: Arial, sans-serif;
           display: flex; align-items: center; justify-content: center; height: 100vh; }
    img  { max-width: 100%; max-height: 100vh; object-fit: contain; }
    #caption { position: fixed; bottom: 20px; left: 0; right: 0; text-align: center;
               font-size: 28px; text-shadow: 0 0 8px #000; }
    #empty { font-size: 28px; }
  </style>
</head>
<body>
  <p id="empty">Waiting for the first photo...</p>
  <img id="photo" style="display:none">
  <div id="caption"></div>

  <script>
    const SLIDE_MS = 5000;     // how long each photo is shown
    const POLL_MS  = 3000;     // how often we check for new photos

    let all = [];              // every photo we know about
    let known = new Set();     // file names we have already seen
    let fresh = [];            // new photos waiting to be shown first
    let index = 0;             // position in the normal rotation
    let firstLoad = true;

    async function checkForPhotos() {
      try {
        const res = await fetch('photos.php');
        const list = await res.json();
        all = list;
        for (const p of list) {
          if (!known.has(p.file)) {
            known.add(p.file);
            if (!firstLoad) fresh.push(p);   // new upload: show it next
          }
        }
        firstLoad = false;
      } catch (e) { /* ignore, try again */ }
    }

    function showNext() {
      let p = null;
      if (fresh.length > 0) {
        p = fresh.shift();
      } else if (all.length > 0) {
        if (index >= all.length) index = 0;
        p = all[index++];
      }
      if (p) {
        document.getElementById('empty').style.display = 'none';
        const img = document.getElementById('photo');
        img.src = 'uploads/' + encodeURIComponent(p.file);
        img.style.display = 'block';
        document.getElementById('caption').textContent = p.name;
      }
    }

    checkForPhotos().then(showNext);
    setInterval(checkForPhotos, POLL_MS);
    setInterval(showNext, SLIDE_MS);
  </script>
</body>
</html>