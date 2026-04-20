<?php

require_once __DIR__ . DIRECTORY_SEPARATOR . "SslHelper.php";

$toDecrypt = trim((string) readline("Enter encrypted message: "));

$binary = base64_decode($toDecrypt, true);

$privateKey = getPrivateKey();

$details = openssl_pkey_get_details($privateKey);
$publicKey = openssl_pkey_get_public($details["key"]);

openssl_public_decrypt($binary, $decrypted, $publicKey);


echo PHP_EOL;
echo "Decrypted message: " . $decrypted;
echo PHP_EOL;