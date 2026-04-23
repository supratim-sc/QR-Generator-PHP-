<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>QR Generated</title>
    <link rel="stylesheet" href="style.css" />
  </head>

  <body class="preview-body">
    <div class="container">
      <h1>QR Code Generated!</h1>
      <div class="qr-preview">
        <!-- Dynamic QR image from generator -->
        <img
          src="generate.php?url=<?= urlencode($_POST['url']) ?>&t=<?= time() ?>"
          alt="QR Code"
        />
      </div>

      <div class="actions">
        <a
          href="generate.php?url=<?= urlencode($_POST['url']) ?>&download=1"
          class="download-btn"
          >Download</a
        >
        <a href="index.html" class="new-btn">New QR</a>
      </div>
    </div>

    <!-- Developer footer -->
    <footer class="footer">
      <div class="footer-content">
        Developed by
        <strong><a href="tel:+91 70035 05042">Supratim Chakraborty</a></strong>
      </div>
    </footer>
  </body>
</html>
