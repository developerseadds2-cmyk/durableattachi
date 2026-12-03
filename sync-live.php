<?php

// Utility script to upload single or multiple files to live Hostinger FTP
$host = '145.79.210.17';
$user = 'u802604832.komalji';
$pass = '|p8ckZvDS3';
$port = 21;

$filesToUpload = [
    'resources/views/frontend/home/index.blade.php',
    'public/images/Durable Storefront at Dusk.png',
    'app/Http/Middleware/AdminMiddleware.php',
    'resources/views/frontend/layouts/app.blade.php',
    'resources/views/admin/layout/app.blade.php',
    'public/images/brownlogo.png',
    'resources/views/frontend/product/show.blade.php',
    'resources/views/frontend/contact/index.blade.php',
    'resources/views/frontend/auth/login.blade.php',
    'resources/views/frontend/auth/register.blade.php',
    'resources/views/frontend/auth/forgot-password.blade.php',
    'resources/views/frontend/auth/reset-password.blade.php',
    'app/Http/Controllers/Frontend/CheckoutController.php',
    'app/Http/Controllers/Frontend/ShopController.php',
    'app/Http/Controllers/PaymentController.php',
    'resources/views/frontend/checkout/index.blade.php',
    'resources/views/frontend/checkout/success.blade.php',
    'resources/views/frontend/account/wishlist.blade.php',
    '.htaccess',
];

$conn = @ftp_connect($host, $port, 20);
if (!$conn) {
    die("Connection failed to $host\n");
}
if (!@ftp_login($conn, $user, $pass)) {
    ftp_close($conn);
    die("Login failed for $user\n");
}
ftp_pasv($conn, true);

echo "Connected to Hostinger FTP successfully!\nUploading latest updated files:\n\n";

foreach ($filesToUpload as $relPath) {
    $localFile = __DIR__ . '/' . $relPath;
    if (!file_exists($localFile)) {
        echo " [SKIP] Local file not found: $relPath\n";
        continue;
    }

    $remoteFile = '/' . str_replace('\\', '/', $relPath);
    $remoteDir = dirname($remoteFile);

    // Ensure remote directory exists
    $parts = explode('/', trim($remoteDir, '/'));
    $currentPath = '';
    foreach ($parts as $part) {
        if ($part === '' || $part === '.') continue;
        $currentPath .= '/' . $part;
        @ftp_mkdir($conn, $currentPath);
    }

    if (ftp_put($conn, $remoteFile, $localFile, FTP_BINARY)) {
        echo " ✔ Uploaded: $relPath -> $remoteFile\n";
    } else {
        echo " ✖ FAILED to upload: $relPath\n";
    }
}

ftp_close($conn);
echo "\nFinished uploading files!\n";
