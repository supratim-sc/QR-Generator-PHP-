<!doctype html>
<html lang="en">
  <head>
    <!-- Character encoding for international text support -->
    <meta charset="UTF-8" />
    <!-- Responsive viewport for mobile compatibility -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ISWPL QR Generator</title>
    <!-- External stylesheet link -->
    <link rel="stylesheet" href="./style.css" />
  </head>
  <body>
    <!-- Main content wrapper -->
    <div class="container">
      <!-- Project title -->
      <h1>SC QR Generator</h1>

      <!-- QR generation form -->
      <form action="preview.php" method="POST">
        <div class="form-group">
          <!-- Form label for accessibility -->
          <label for="url">Enter URL or Text:</label>
          <!-- User input field -->
          <input
            type="text"
            id="url"
            name="url"
            placeholder="Type iswpl.org or Hello World"
            required
          />
        </div>
        <!-- Form submit button -->
        <button type="submit" class="generate-btn">Generate QR Code</button>
      </form>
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
