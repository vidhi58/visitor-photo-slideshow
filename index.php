<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Share Your Photo</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
           font-family: "Segoe UI", Arial, sans-serif; color: #1d1b3a;
           background: linear-gradient(135deg, #6c63ff 0%, #b05cff 45%, #ff7a8a 100%); }
    .card { width: 100%; max-width: 520px; background: #fff; border-radius: 24px; padding: 34px 30px;
            box-shadow: 0 25px 70px rgba(30, 20, 80, .35); }
    h1 { margin: 0 0 6px; font-size: 30px; }
    .sub { margin: 0 0 26px; color: #6b6a85; }

    label.field { display: block; margin-bottom: 8px; font-weight: 600; font-size: 15px; }
    input[type=text] { width: 100%; padding: 14px 16px; font-size: 16px; border: 2px solid #e2e1f0;
                       border-radius: 12px; outline: none; transition: border-color .2s, box-shadow .2s; }
    input[type=text]:focus { border-color: #6c63ff; box-shadow: 0 0 0 4px rgba(108, 99, 255, .15); }

    .drop { margin-top: 22px; padding: 30px 16px; text-align: center; border: 2px dashed #b9b6e8;
            border-radius: 16px; background: #f7f6ff; cursor: pointer; transition: all .2s; }
    .drop:hover, .drop.over { border-color: #6c63ff; background: #eeecff; transform: translateY(-2px); }
    .drop .icon { font-size: 40px; line-height: 1; }
    .drop strong { display: block; margin-top: 8px; font-size: 17px; }
    .drop span { display: block; margin-top: 4px; font-size: 13px; color: #6b6a85; }
    #photos { display: none; }

    #previews { display: grid; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr)); gap: 10px; margin-top: 14px; }
    #previews img { width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,.15); }

    #error { display: none; margin-top: 14px; padding: 12px 14px; border-radius: 10px;
             background: #ffe9ec; color: #a1122b; font-size: 14px; }

    .consent { display: flex; gap: 12px; align-items: flex-start; margin-top: 22px; padding: 14px;
               background: #f7f6ff; border-radius: 12px; font-size: 14px; line-height: 1.45; cursor: pointer; }
    .consent input { width: 20px; height: 20px; margin-top: 2px; accent-color: #6c63ff; flex-shrink: 0; }

    button { width: 100%; margin-top: 22px; padding: 16px; font-size: 18px; font-weight: 700; color: #fff;
             border: 0; border-radius: 14px; cursor: pointer;
             background: linear-gradient(135deg, #6c63ff, #b05cff); transition: transform .15s, box-shadow .15s; }
    button:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(108, 99, 255, .45); }
    button:disabled { opacity: .7; cursor: wait; transform: none; box-shadow: none; }

    .links { display: flex; justify-content: space-between; gap: 10px; margin-top: 22px; font-size: 14px; }
    .links a { color: #6c63ff; text-decoration: none; font-weight: 600; }
    .links a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Share Your Photo</h1>
    <p class="sub">Add your name and photos. They will appear on the big screen in a few seconds.</p>

    <form id="form" action="upload.php" method="POST" enctype="multipart/form-data">
      <label class="field" for="name">Your name</label>
      <input type="text" id="name" name="name" required maxlength="50" placeholder="For example: Vidhi" autocomplete="name">

      <div class="drop" id="drop">
        <div class="icon">📷</div>
        <strong>Drop photos here or click to choose</strong>
        <span>JPG, PNG or WebP. Up to 5 photos, 5 MB each.</span>
      </div>
      <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
      <div id="previews"></div>
      <div id="error"></div>

      <label class="consent">
        <input type="checkbox" name="consent" value="yes" required>
        <span>I agree that my name and photos will be shown publicly on the display screen. I can delete my photos later from the My Photos page.</span>
      </label>

      <button type="submit" id="submit">Upload</button>
    </form>

    <div class="links">
      <a href="myphotos.php">View or delete my photos</a>
      <a href="slideshow.php" target="_blank">Open the slideshow</a>
    </div>
  </div>

  <script>
    const MAX_FILES = 5, MAX_BYTES = 5 * 1024 * 1024;
    const TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const drop = document.getElementById('drop');
    const input = document.getElementById('photos');
    const previews = document.getElementById('previews');
    const errorBox = document.getElementById('error');

    drop.addEventListener('click', () => input.click());
    input.addEventListener('change', () => showFiles(input.files));

    ['dragenter', 'dragover'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.add('over'); }));
    ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.remove('over'); }));
    drop.addEventListener('drop', e => {
      const dt = new DataTransfer();
      for (const f of e.dataTransfer.files) dt.items.add(f);
      input.files = dt.files;
      showFiles(input.files);
    });

    function showError(msg) { errorBox.textContent = msg; errorBox.style.display = msg ? 'block' : 'none'; }

    function showFiles(files) {
      previews.innerHTML = '';
      showError('');
      let problem = '';
      if (files.length > MAX_FILES) problem = 'Please choose at most ' + MAX_FILES + ' photos.';
      for (const f of files) {
        if (!TYPES.includes(f.type)) problem = f.name + ' is not a JPG, PNG or WebP photo.';
        else if (f.size > MAX_BYTES) problem = f.name + ' is larger than 5 MB.';
      }
      if (problem) { showError(problem); input.value = ''; return; }
      for (const f of files) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(f);
        img.alt = 'Preview';
        previews.appendChild(img);
      }
    }

    document.getElementById('form').addEventListener('submit', () => {
      const b = document.getElementById('submit');
      b.disabled = true; b.textContent = 'Uploading...';
    });
  </script>
</body>
</html>