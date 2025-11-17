<?php
// Alias for pnr_status.php.php which was accidentally named with double extension
if (file_exists(__DIR__ . '/pnr_status.php.php')) {
    include __DIR__ . '/pnr_status.php.php';
    exit;
}

// Otherwise show informational message
echo "<h3 style='text-align:center;color:crimson;'>PNR status functionality not available. Please contact admin.</h3>";
?>
