<?php

    // 1. RESPONSE HEADERS
    // Disable caching so each request generates a fresh QR code
    header('Cache-Control: no-cache, no-store, must-revalidate');

    // Tell the browser the response is a PNG image
    header('Content-Type: image/png');


    // 2. GET USER INPUT
    // Accept 'url' parameter from POST or GET request
    // trim() removes extra whitespace from the input
    $input = trim($_POST['url'] ?? $_GET['url'] ?? '');

    // If no input is provided, stop execution
    if (empty($input)) exit;


    // 3. CREATE HTTP CONTEXT
    // Used for API requests to control timeout and user agent
    $context = stream_context_create([
        'http' => [
            'timeout' => 8,                  // Maximum wait time: 8 seconds
            'user_agent' => 'Mozilla/5.0'    // Helps avoid request blocking by servers
        ]
    ]);


    // 4. SET QR CODE SIZE
    // Defines width and height (in pixels) of the generated QR code
    $qrSize = 300;


    // 5. PRIMARY API (QRServer)
    // Build API URL with encoded input to safely include special characters
    $api1 = "https://api.qrserver.com/v1/create-qr-code/?size={$qrSize}x{$qrSize}&data=" . urlencode($input);

    // Fetch raw image data from API
    // '@' suppresses warnings if the request fails
    $qrData = @file_get_contents($api1, false, $context);


    // 6. VALIDATE RECEIVED IMAGE
    // Attempt to create an image resource from the raw data
    // If invalid or corrupted, this will return false
    $image = $qrData ? @imagecreatefromstring($qrData) : false;


    // 7. FALLBACK API (Google Charts)
    // Only used if the first API fails or returns invalid image data
    if (!$image) {

        // Build fallback API URL
        $api2 = "https://chart.googleapis.com/chart?chs={$qrSize}x{$qrSize}&cht=qr&chl=" . urlencode($input);

        // Fetch fallback image data
        $qrData = @file_get_contents($api2, false, $context);

        // Try again to create image resource
        $image = $qrData ? @imagecreatefromstring($qrData) : false;
    }


    // 8. OUTPUT FINAL IMAGE
    if ($image) {

        // Output the image as PNG to the browser
        imagepng($image);

        // Free memory associated with the image resource
        // Important for performance, especially in repeated or large operations
        imagedestroy($image);

    } else {

        // If both APIs fail:
        // Return HTTP 500 (Internal Server Error)
        // You could also output a default placeholder image here
        http_response_code(500);
    }


    // 9. END SCRIPT
    exit;

?>