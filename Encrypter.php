<?php

require_once __DIR__ . DIRECTORY_SEPARATOR . "SslHelper.php";

$toEncrypt = readline("Enter message to encrypt: ");

$privateKey = getPrivateKey();

openssl_private_encrypt($toEncrypt, $encrypted, $privateKey);

echo PHP_EOL;
echo "Encrypted message: " . base64_encode($encrypted);
echo PHP_EOL;
