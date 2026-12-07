<?php

interface EncryptorInterface
{
    public function encrypt(string $plain, string $secret): string;
    public function decrypt(string $cipher, string $secret): string;
}
