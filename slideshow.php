<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Photo Wall</title>
  <style>
    :root { --slide-ms: 5000ms; }
    * { box-sizing: border-box; }
    html, body { margin: 0; height: 100%; background: #0b0b12; color: #fff;
                 font-family: "Segoe UI", Arial, sans-serif; overflow: hidden; }
    body.idle { cursor: none; }

    /* Two layers that cross-fade */
    .layer { position: absolute; inset: 0; opacity: 0; transition: opacity 1.2s ease; }
    .layer.active { opacity: 1; }
    .layer .bg { position: absolute; inset: -60px; background-size: cover; background-position: center;
                 filter: blur(40px) brightness(.55) saturate(1.3); }
    .layer img { position: absolute; inset: 0; margin: auto; max-width: 92%; max-height: 82%;
                 object-fit: contain; border-radius: 18px; box-shadow: 0 20px 70px rgba(0,0,0,.6); }
    .layer.active img { animation: zoom var(--slide-ms) ease-out forwards; }
    @keyframes zoom { from { transform: scale(1); } to { transform: scale(1.05); } }

    /* Top bar */
    #top { position: fixed; top: 0; left: 0; right: 0; display: flex; justify-content: space-between;
           align-items: center; padding: 22px 34px; z-index: 5;
           background: linear-gradient(to bottom, rgba(0,0,0,.55), transparent); }
    #title { font-size: 22px; font-weight: 600; letter-spacing: 1px; }
    #counter { font-size: 18px; opacity: .85; }

    /* Name card */
    #caption { position: fixed; left: 34px; bottom: 44px; z-index: 5; display: flex; align-items: center;
               gap: 14px; padding: 12px 22px 12px 12px; border-radius: 60px;
               background: rgba(255,255,255,.14); backdrop-filter: blur(14px);
               border: 1px solid rgba(255,255,255,.25); opacity: 0; }
    #caption.in { animation: rise .8s ease forwards; }
    @keyframes rise { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: none; } }
    #avatar { width: 48px; height: 48px; border-radius: 50%; display: grid; place-items: center;
              font-size: 22px; font-weight: 700; background: linear-gradient(135deg, #ff7a18, #af002d); }
    #who { font-size: 26px; font-weight: 600; }
    #badge { display: none; margin-left: 6px; padding: 4px 12px; border-radius: 20px; font-size: 14px;
             font-weight: 700; background: #2ee59d; color: #05261a; }
    #badge.show { display: inline-block; animation: pop .6s ease; }
    @keyframes pop { 0% { transform: scale(.3); } 70% { transform: scale(1.15); } 100% { transform: scale(1); } }

    /* Progress bar */
    #barwrap { position: fixed; left: 0; right: 0; bottom: 0; height: 6px; background: rgba(255,255,255,.12); z-index: 6; }
    #bar { height: 100%; width: 0; background: linear-gradient(90deg, #ff7a18, #ffd200, #2ee59d); }
    #bar.run { animation: fill var(--slide-ms) linear forwards; }
    @keyframes fill { from { width: 0; } to { width: 100%; } }

    /* Waiting screen */
    #empty { position: fixed; inset: 0; display: grid; place-content: center; text-align: center; z-index: 4;
             background: radial-gradient(circle at 50% 40%, #1f1b4a, #0b0b12 70%); }
    #empty .ring { width: 110px; height: 110px; margin: 0 auto 28px; border-radius: 50%;
                   border: 4px solid #6c63ff; animation: pulse 2s ease-in-out infinite; }
    @keyframes pulse { 0%, 100% { transform: scale(.85); opacity: .5; } 50% { transform: scale(1.1); opacity: 1; } }
    #empty h1 { margin: 0 0 12px; font-size: 40px; }
    #empty p { margin: 0; font-size: 22px; opacity: .8; }
    #empty code { background: rgba(255,255,255,.12); padding: 4px 12px; border-radius: 8px; }

    #hint { position: fixed; right: 34px; bottom: 30px; z-index: 6; font-size: 14px; opacity: .6; transition: opacity 1s; }
  </style>
</head>
<body>
  <div class="layer" id="layer0"><div class="bg"></div><img alt=""></div>
  <div class="layer" id="layer1"><div class="bg"></div><img alt=""></div>

  <div id="top"><div id="title">Our Photo Wall</div><div id="counter"></div></div>

  <div id="caption">
    <div id="avatar"></div>
    <div><span id="who"></span><span id="badge">NEW</span></div>
  </div>

  <div id="barwrap"><div id="bar"></div></div>
  <div id="hint">Click or press F for fullscreen</div>

  <div id="empty">
    <div class="ring"></div>
    <h1>Waiting for the first photo...</h1>
    <p>Share yours at <code id="url"></code></p>
  </div>

  <script>
    const SLIDE_MS = 5000;   // how long each photo is shown
    const POLL_MS  = 3000;   // how often we check for new photos

    document.documentElement.style.setProperty('--slide-ms', SLIDE_MS + 'ms');
    document.getElementById('url').textContent = location.origin + '/';

    const layers = [document.getElementById('layer0'), document.getElementById('layer1')];
    const caption = document.getElementById('caption');
    const bar = document.getElementById('bar');
    const badge = document.getElementById('badge');

    let all = [];             // every photo we know about
    let known = new Set();    // file names already seen
    let fresh = [];           // new uploads waiting to play first
    let index = 0;            // position in the normal rotation
    let firstLoad = true;
    let current = 0;          // which layer is visible
    let timer = null;

    async function checkForPhotos() {
      try {
        const res = await fetch('photos.php', { cache: 'no-store' });
        const list = await res.json();
        all = list;
        for (const p of list) {
          if (!known.has(p.file)) {
            known.add(p.file);
            if (!firstLoad) fresh.push(p);   // an upload after the page opened
          }
        }
        firstLoad = false;
      } catch (e) { /* try again next time */ }
    }

    function showNext() {
      let p = null, isNew = false;
      if (fresh.length > 0) {
        p = fresh.shift(); isNew = true;
      } else if (all.length > 0) {
        if (index >= all.length) index = 0;
        p = all[index++];
      }
      if (!p) { timer = setTimeout(showNext, 1000); return; }   // nothing yet, look again

      const url = 'uploads/' + encodeURIComponent(p.file);
      const probe = new Image();                // load first, so there is no blank flash
      probe.onload  = () => display(p, url, isNew);
      probe.onerror = () => { timer = setTimeout(showNext, 300); };   // skip a broken or deleted photo
      probe.src = url;
    }

    function display(p, url, isNew) {
      const next = layers[1 - current];
      next.querySelector('.bg').style.backgroundImage = 'url("' + url + '")';
      next.querySelector('img').src = url;
      layers[current].classList.remove('active');
      next.classList.add('active');
      current = 1 - current;

      document.getElementById('empty').style.display = 'none';
      document.getElementById('who').textContent = p.name;                 // plain text only
      document.getElementById('avatar').textContent = Array.from(p.name.trim())[0]?.toUpperCase() || '?';
      const pos = all.findIndex(x => x.file === p.file) + 1;
      document.getElementById('counter').textContent = pos + ' / ' + all.length;

      badge.classList.remove('show');
      if (isNew) { void badge.offsetWidth; badge.classList.add('show'); }

      caption.classList.remove('in'); void caption.offsetWidth; caption.classList.add('in');
      bar.classList.remove('run');    void bar.offsetWidth;     bar.classList.add('run');

      timer = setTimeout(showNext, SLIDE_MS);
    }

    // Fullscreen and hiding the mouse
    function toggleFullscreen() {
      if (!document.fullscreenElement) document.documentElement.requestFullscreen();
      else document.exitFullscreen();
    }
    document.addEventListener('click', toggleFullscreen);
    document.addEventListener('keydown', e => { if (e.key === 'f' || e.key === 'F') toggleFullscreen(); });
    let idleTimer;
    function wake() {
      document.body.classList.remove('idle');
      document.getElementById('hint').style.opacity = .6;
      clearTimeout(idleTimer);
      idleTimer = setTimeout(() => {
        document.body.classList.add('idle');
        document.getElementById('hint').style.opacity = 0;
      }, 3000);
    }
    document.addEventListener('mousemove', wake); wake();

    checkForPhotos().then(showNext);
    setInterval(checkForPhotos, POLL_MS);
  </script>
</body>
</html>