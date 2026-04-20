# Cryptographer

> Criptografia e descriptografia de mensagens com PHP e OpenSSL.

Gere sua chave RSA:

```bash
openssl genrsa -out private_key_rsa.pem 2048
```

## Uso

Ao executar `Encrypter.php` e inserir um texto, o programa devolve a mensagem criptografada codificada em Base64.

Ao executar `Decrypter.php` e colar esse valor (Base64), o programa recupera e exibe a mensagem original em texto claro.
