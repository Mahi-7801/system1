<?php
/**
 * Enterprise HRMS - Windows Desktop Launcher
 * Starts PHP built-in server and opens the app in the default browser
 *
 * Usage: double-click this file or run: php launcher.php
 */

// Configuration
$host = '127.0.0.1';
$port = 8080;
$docRoot = __DIR__ . '/www';
$logFile = __DIR__ . '/server.log';

echo "============================================\n";
echo "  Enterprise HRMS - Desktop Edition v2.0\n";
echo "============================================\n\n";

// Check if PHP is available
if (!defined('PHP_BINARY') || !PHP_BINARY) {
    die("ERROR: PHP not found. Please install PHP 8.1+ from https://windows.php.net\n");
}

// Check if the web files exist
if (!is_dir($docRoot)) {
    die("ERROR: Web files not found at: $docRoot\n");
}

echo "[✓] PHP: " . PHP_VERSION . "\n";
echo "[✓] Document Root: $docRoot\n";
echo "[✓] Server: http://$host:$port\n\n";

// Start the PHP built-in server
$command = sprintf(
    '%s -S %s:%d -t "%s" -c "%s"',
    PHP_BINARY,
    $host,
    $port,
    $docRoot,
    __DIR__ . '/config/php.ini'
);

echo "[*] Starting server...\n";

// Open browser after a short delay
if (PHP_OS_FAMILY === 'Windows') {
    // Start server in background
    $process = proc_open(
        "$command > \"$logFile\" 2>&1",
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w']
        ],
        $pipes,
        __DIR__,
        ['BYTES_PER_SEC' => -1]
    );

    if (!$process) {
        die("ERROR: Failed to start PHP server\n");
    }

    echo "[✓] Server started!\n";
    echo "[*] Opening browser...\n\n";

    // Wait for server to start
    sleep(1);

    // Open in default browser
    shell_exec("start http://$host:$port/admin/");

    echo "============================================\n";
    echo "  App is running at: http://$host:$port/\n";
    echo "  Login: admin / admin123\n";
    echo "  Press Ctrl+C to stop the server\n";
    echo "  Close this window to exit\n";
    echo "============================================\n";

    // Keep running
    while (true) {
        sleep(1);
        $status = proc_get_status($process);
        if (!$status['running']) break;
    }
} else {
    // Linux/Mac - use passthru
    passthru($command);
}
