<?php
    // ====================== SECURITY & CACHE HEADERS ======================
    // Prevent browser from caching the image (important for dynamic QR codes)
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    // ====================== INPUT VALIDATION ======================
    if (!isset($_POST['url']) && !isset($_GET['url'])) {
        http_response_code(400);
        exit('No input provided');
    }

    // Get and clean user input
    $input = trim($_POST['url'] ?? $_GET['url']);
    $qrSize = 300;                    // QR code size in pixels
    $download = isset($_GET['download']);  // Check if user wants to download

    // ====================== HTTP CONTEXT FOR EXTERNAL REQUESTS ======================
    // User-Agent helps avoid being blocked by some APIs
    $context = stream_context_create([
        'http' => [
            'timeout' => 8,
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
        ]
    ]);

    // ====================== URL DETECTION FUNCTIONS ======================

    /**
     * Detects whether the input is a website URL or plain text
     * 
     * @param string $str User input
     * @return bool True if it looks like a website URL
     */
    function isWebsite($str) {
        $str = trim($str);
        
        // Case 1: Has http or https protocol
        if (preg_match('#^https?://#i', $str)) {
            return true;
        }
        
        // Case 2: Common domain pattern (google.com, example.co.in, etc.)
        if (preg_match('/^([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i', $str)) {
            return true;
        }
        
        // Case 3: Fallback - Try adding https:// and validate as URL
        $test = (strpos($str, '://') === false) ? 'https://' . ltrim($str, '/') : $str;
        if (filter_var($test, FILTER_VALIDATE_URL)) {
            return true;
        }
        
        return false;
    }

    /**
     * Normalizes URL by adding https:// if missing
     * 
     * @param string $str Raw URL input
     * @return string Normalized URL with protocol
     */
    function normalizeUrl($str) {
        $str = trim($str);
        
        // Add https:// if no protocol is present
        if (!preg_match('#^https?://#i', $str)) {
            $str = 'https://' . ltrim($str, '/');
        }
        
        // Ensure valid host exists for favicon fetching
        $parsed = parse_url($str);
        if (empty($parsed['host'])) {
            $str = 'https://' . $str;
        }
        
        return $str;
    }

    // ====================== DECIDE MODE (URL or Text) ======================
    $isUrl = isWebsite($input);                    // True = Smart QR with favicon
    $dataForQR = $isUrl ? normalizeUrl($input) : $input;   // Data to encode in QR code

    // ====================== STEP 1: FETCH FAVICON (Only for URLs) ======================
    $faviconData = null;
    $dominantColor = '#000000';   // Reserved for future use (dynamic coloring)

    if ($isUrl) {
        // Extract domain for favicon API
        $domain = parse_url($dataForQR, PHP_URL_HOST) ?? $input;
        
        // Google Favicon API (reliable and fast)
        $faviconUrl = "https://www.google.com/s2/favicons?domain=" . urlencode($domain) . "&sz=64";
        
        $faviconData = @file_get_contents($faviconUrl, false, $context);
        
        // Extract dominant color (currently not used, but kept for future enhancement)
        if ($faviconData) {
            $tempPath = sys_get_temp_dir() . '/fav_' . uniqid();
            file_put_contents($tempPath, $faviconData);
            $dominantColor = getDominantColor($tempPath);
            unlink($tempPath);
        }
    }

    // ====================== STEP 2: GENERATE QR CODE IMAGE ======================
    $qrData = null;

    // Multiple fallback APIs for better reliability
    $qrApis = [
        // Primary: QR Server API (most reliable)
        "https://api.qrserver.com/v1/create-qr-code/?size={$qrSize}x{$qrSize}&data=" . urlencode($dataForQR),
        
        // Secondary: Google Charts API (backup)
        "https://chart.googleapis.com/chart?chs={$qrSize}x{$qrSize}&cht=qr&chl=" . urlencode($dataForQR) . "&choe=UTF-8",
    ];

    foreach ($qrApis as $apiUrl) {
        $qrData = @file_get_contents($apiUrl, false, $context);
        if ($qrData !== false && strlen($qrData) > 1000) {
            break;   // Stop at first successful response
        }
    }

    // If both APIs fail, create a simple fallback QR
    if ($qrData === false || strlen($qrData) < 1000) {
        $qrImage = createSimpleQR($dataForQR, $qrSize);
    } else {
        $qrImage = imagecreatefromstring($qrData);
        if (!$qrImage) {
            $qrImage = createSimpleQR($dataForQR, $qrSize);
        }
    }

    // ====================== STEP 3: OVERLAY FAVICON (Only if it's a URL) ======================
    if ($isUrl && $faviconData) {
        $tempFavicon = sys_get_temp_dir() . '/logo_' . uniqid();
        file_put_contents($tempFavicon, $faviconData);
        
        overlayFavicon($qrImage, $tempFavicon, $qrSize);
        
        unlink($tempFavicon);   // Clean up temporary file
    }

    // ====================== STEP 4: OUTPUT THE FINAL IMAGE ======================
    header('Content-Type: image/png');

    // Smart filename generation
    if ($download) {
        if ($isUrl) {
            // Extract domain and clean it for filename
            $domain = parse_url($dataForQR, PHP_URL_HOST) ?? 'website';
            $cleanName = preg_replace('/^www\./i', '', $domain);           // Remove www.
            $cleanName = preg_replace('/[^a-zA-Z0-9.-]/', '', $cleanName); // Keep only safe characters
            $filename = "QR-" . strtolower($cleanName);
        } else {
            // Plain text → Use timestamp
            $filename = "QR-" . time();
        }
        
        header('Content-Disposition: attachment; filename="' . $filename . '.png"');
    }

    // Output image and clean up memory
    imagepng($qrImage, null, 0);
    imagedestroy($qrImage);

    exit;

    // ====================== HELPER FUNCTIONS ======================

    /**
     * Creates a simple QR code using QR Server as fallback
     */
    function createSimpleQR($data, $size) {
        $im = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($im, 255, 255, 255);
        imagefill($im, 0, 0, $white);

        $context = stream_context_create(['http' => ['timeout' => 5]]);
        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data=" . urlencode($data);
        
        $qrData = @file_get_contents($qrUrl, false, $context);

        if ($qrData !== false) {
            $qrSource = imagecreatefromstring($qrData);
            if ($qrSource) {
                imagecopy($im, $qrSource, 0, 0, 0, 0, $size, $size);
                imagedestroy($qrSource);
            }
        }
        return $im;
    }

    /**
     * Extracts dominant color from an image (Prepared for future color customization)
     */
    function getDominantColor($imagePath) {
        $image = @imagecreatefromstring(file_get_contents($imagePath));
        if (!$image) return '#000000';

        $width = imagesx($image);
        $height = imagesy($image);
        $colors = [];

        // Sample pixels (step 8 for better performance)
        for ($x = 0; $x < $width; $x += 8) {
            for ($y = 0; $y < $height; $y += 8) {
                $rgb = imagecolorat($image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $key = (int)($r/32)*32 . ',' . (int)($g/32)*32 . ',' . (int)($b/32)*32;
                $colors[$key] = ($colors[$key] ?? 0) + 1;
            }
        }
        
        imagedestroy($image);

        arsort($colors);
        [$r, $g, $b] = explode(',', array_key_first($colors));
        
        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    /**
     * Overlays favicon in the center of QR code (20% size)
     */
    function overlayFavicon($qrImage, $faviconPath, $qrSize) {
        $logoSize = (int)($qrSize * 0.20);   // 20% of QR size

        $faviconImage = @imagecreatefromstring(file_get_contents($faviconPath));
        if (!$faviconImage) return;

        // Create transparent canvas for resized logo
        $resized = imagecreatetruecolor($logoSize, $logoSize);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefill($resized, 0, 0, $transparent);

        // Resize favicon and copy to canvas
        imagecopyresampled($resized, $faviconImage, 0, 0, 0, 0, $logoSize, $logoSize, 
                        imagesx($faviconImage), imagesy($faviconImage));

        // Calculate center position
        $x = (int)(($qrSize - $logoSize) / 2);
        $y = (int)(($qrSize - $logoSize) / 2);

        // Overlay favicon on QR code
        imagecopy($qrImage, $resized, $x, $y, 0, 0, $logoSize, $logoSize);

        // Clean up memory
        imagedestroy($faviconImage);
        imagedestroy($resized);
    }
?>