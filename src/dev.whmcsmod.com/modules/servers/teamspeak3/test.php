<?php 

$host = '185.140.33.9';
$port = 10022;
$user = 'serveradmin';
$pass = '9IRQgoh0';

// Force TS6-compatible algorithms
$methods = [
    'kex' => 'diffie-hellman-group1-sha1',
    'hostkey' => 'ssh-rsa',
];

$connection = ssh2_connect($host, $port, $methods);

if (!$connection) {
    die('Connection failed: ' . print_r(error_get_last(), true));
}

if (!ssh2_auth_password($connection, $user, $pass)) {
    die('Authentication failed');
}

$stream = ssh2_exec($connection, 'serverinfo'); // TS6 Query command
stream_set_blocking($stream, true);
$output = stream_get_contents($stream);
fclose($stream);

echo $output;
