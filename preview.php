<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Generated - Download</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="preview-body">

    <div class="container">
        
        <!-- Page Header -->
        <h1>QR Code Generated!</h1>
        
        <!-- QR Code Preview Section -->
        <div class="qr-preview">
            <!-- 
                Display the generated QR code.
                We pass the original input to generate.php and add a timestamp (?t=<?= time() ?>) 
                to prevent browser caching of the image.
            -->
            <img src="generate.php?url=<?= urlencode($_POST['url']) ?>&t=<?= time() ?>" 
                 alt="Generated QR Code" 
                 id="qrImage">
        </div>
        
        <!-- Download Section -->
        <div class="download-section">
            <a href="generate.php?url=<?= urlencode($_POST['url']) ?>&download=1" 
               class="download-btn" 
               id="downloadBtn">
                📥 Download QR Code
            </a>
        </div>
        
        <!-- Actions -->
        <div class="actions">
            <a href="index.php" class="new-btn">
                Generate New QR Code
            </a>
        </div>


    </div>
    
    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-content">
            Developed by <strong><a href="tel:+91 70035 05042">Supratim Chakraborty</a></strong>
        </div>
    </footer>

    <!-- JavaScript Section -->
    <script>
        /**
         * Alternative download function using JavaScript
         * (Currently not in use as we are using direct <a> tag with download attribute)
         */
        function downloadQR() {
            const link = document.createElement('a');
            link.href = document.getElementById('qrImage').src;
            link.download = 'qr-code.png';
            link.click();
        }
        
        // Auto-focus the download button for better user experience
        document.getElementById('downloadBtn').focus();
    </script>

</body>
</html>