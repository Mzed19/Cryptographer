<?php

function getPrivateKey() {
    $pemPath = __DIR__ . DIRECTORY_SEPARATOR . "private_key_rsa.pem";

    $pem = file_get_contents($pemPath);
    if ($pem === false) {
        exit("Chave não encontrada: {$pemPath}\n");
    }
    return openssl_pkey_get_private($pem);
}