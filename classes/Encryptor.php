<?php

require_once __DIR__ . '/EncryptorInterface.php';

/**
 * AES-256-CBC kodavimas.
 * Iš slapto žodžio (slaptažodžio arba RAKTO) PBKDF2 būdu išvedamas 256 bitų raktas.
 * Rezultatas: base64( druska[16] | IV[16] | HMAC[32] | šifruotas tekstas ).
 */
class Encryptor implements EncryptorInterface
{
    private const CIPHER = 'aes-256-cbc';
    private const ITERATIONS = 100000;

    public function encrypt(string $plain, string $secret): string
    {
        $salt = random_bytes(16);
        $iv   = random_bytes(16);
        [$encKey, $macKey] = $this->deriveKeys($secret, $salt);
        $cipher = openssl_encrypt($plain, self::CIPHER, $encKey, OPENSSL_RAW_DATA, $iv);
        $mac = hash_hmac('sha256', $salt . $iv . $cipher, $macKey, true);
        return base64_encode($salt . $iv . $mac . $cipher);
    }

    public function decrypt(string $cipherText, string $secret): string
    {
        $raw = base64_decode($cipherText, true);
        if ($raw === false || strlen($raw) < 65) {
            throw new RuntimeException('Neteisingas užkoduotas tekstas.');
        }
        $salt   = substr($raw, 0, 16);
        $iv     = substr($raw, 16, 16);
        $mac    = substr($raw, 32, 32);
        $cipher = substr($raw, 64);
        [$encKey, $macKey] = $this->deriveKeys($secret, $salt);
        if (!hash_equals($mac, hash_hmac('sha256', $salt . $iv . $cipher, $macKey, true))) {
            throw new RuntimeException('Neteisingas raktas arba sugadinti duomenys.');
        }
        $plain = openssl_decrypt($cipher, self::CIPHER, $encKey, OPENSSL_RAW_DATA, $iv);
        if ($plain === false) {
            throw new RuntimeException('Nepavyko iškoduoti.');
        }
        return $plain;
    }

    /** @return string[] [kodavimo raktas, HMAC raktas] */
    private function deriveKeys(string $secret, string $salt): array
    {
        $bytes = hash_pbkdf2('sha256', $secret, $salt, self::ITERATIONS, 64, true);
        return [substr($bytes, 0, 32), substr($bytes, 32, 32)];
    }

    /** Atsitiktinis 32 simbolių RAKTAS */
    public static function generateKey(int $length = 32): string
    {
        return substr(bin2hex(random_bytes($length)), 0, $length);
    }
}
