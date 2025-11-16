<?php
$serverName = "127.0.0.1";  // Try this first. If it fails, we'll test another one.
$connectionOptions = [
    "Database" => "LibraryDB",
    "TrustServerCertificate" => true
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if (!$conn) {
    die(print_r(sqlsrv_errors(), true));
}
?>