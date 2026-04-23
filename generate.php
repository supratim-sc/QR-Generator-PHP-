<?php
    
    // 1. SECURITY HEADERS - Prevent browser caching of QR codes
    // This ensures users always get fresh QR codes for new URLs
    header('Cache-Control: no-cache, no-store, must-revalidate');
    // Set content type to PNG image (required for browser to display as image)
    header('Content-Type: image/png');

    // 2. GET USER INPUT - Extract URL from POST or GET request
    // trim() removes whitespace, ?? is null coalescing operator (PHP 7+)
    // Falls back to POST first, then GET, then empty string
    $input = trim($_POST['url'] ?? $_GET['url'] ?? '');
    
    // Validate input - if empty, return 400 Bad Request
    if (empty($input)) {
        http_response_code(400);  // Sets HTTP status code
        exit;                     // Stop script execution
    }

    // 3. QR CODE API CONFIGURATION
    // Using QRServer API (free, reliable, no API key required)
    $qrSize = 300;  // QR code size in pixels (300x300)
    
    // Build API URL with URL-encoded data parameter
    // urlencode() ensures special characters in URL are properly encoded
    $qrApiUrl = "https://api.qrserver.com/v1/create-qr-code/?size={$qrSize}x{$qrSize}&data=" . urlencode($input);

    // 4. FETCH QR IMAGE FROM EXTERNAL API
    // Create HTTP context with timeout (8 seconds) and User-Agent header
    // User-Agent mimics browser to avoid API blocking
    $context = stream_context_create([
        'http' => [
            'timeout' => 8,           // Prevent hanging on slow responses
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        ]
    ]);
    
    // Fetch raw image data from QR API
    // @ suppresses warnings if request fails
    $qrData = @file_get_contents($qrApiUrl, false, $context);

    // 5. PROCESS AND OUTPUT IMAGE
    if ($qrData) {
        // Create GD image resource from raw PNG data
        $image = imagecreatefromstring($qrData);
        
        // Output PNG image directly to browser
        imagepng($image);
        
        // =====================================================
        // imagedestroy() FUNCTION EXPLANATION:
        // =====================================================
        // Purpose: **Frees memory used by the GD image resource**
        // 
        // What it does:
        // - Destroys the image resource created by imagecreatefromstring()
        // - Releases all memory allocated for the image pixels, palette, etc.
        // - Prevents memory leaks in long-running scripts
        // 
        // Why it's CRITICAL:
        // - PHP GD images consume significant RAM (300x300 PNG ≈ 100KB+)
        // - Without imagedestroy(), memory usage grows with each request
        // - In high-traffic scenarios, this causes server crashes (Out of Memory)
        // - Best practice: ALWAYS call imagedestroy() after imagepng()
        // 
        // Technical details:
        // - Returns TRUE on success, FALSE on failure
        // - Image resource becomes invalid after destruction
        // - Garbage collection happens automatically in PHP 8+, but manual cleanup is safer
        // 
        // Alternative (PHP 8.0+): Images are auto-destroyed at script end
        // But explicit call ensures compatibility and immediate memory release
        // =====================================================
        imagedestroy($image);
    }
    // No else block needed - empty response for failed API calls (404-like behavior)
    
    exit;  // Ensure clean script termination
?>