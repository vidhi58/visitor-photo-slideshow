<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Share Your Photo</title>
</head>
<body>
  <h1>Share Your Photo</h1>

  <form action="upload.php" method="POST" enctype="multipart/form-data">
    <label>Your name:</label><br>
    <input type="text" name="name" required maxlength="50"><br><br>

    <label>Choose photos:</label><br>
    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required><br><br>

    <input type="checkbox" name="consent" value="yes" required>
    <label>I agree that my photos will be shown publicly on the display screen.</label><br><br>

    <button type="submit">Upload</button>
    <p><a href="myphotos.php">View or delete my photos</a></p>
  </form>
</body>
</html>