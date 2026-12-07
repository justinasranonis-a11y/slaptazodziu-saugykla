<?php

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/Encryptor.php';

/** Vartotojų registracija, prisijungimas ir slaptažodžio keitimas */
class User extends Model
{
    private Encryptor $encryptor;

    public function __construct(?PDO $db = null, ?Encryptor $encryptor = null)
    {
        parent::__construct($db);
        $this->encryptor = $encryptor ?? new Encryptor();
    }

    protected function table(): string
    {
        return 'users';
    }

    public function exists(string $username): bool
    {
        $st = $this->db->prepare('SELECT 1 FROM users WHERE username = ?');
        $st->execute([$username]);
        return (bool)$st->fetchColumn();
    }

    /**
     * Registracija: slaptažodis saugomas hash, sukuriamas RAKTAS ir užkoduojamas
     * AES metodu, kai kodavimo raktas yra PLAIN slaptažodis.
     */
    public function register(string $username, string $password): int
    {
        $username = trim($username);
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
            throw new InvalidArgumentException('Vartotojo vardas: 3–50 simbolių (raidės, skaičiai, _ . -).');
        }
        if (strlen($password) < 8) {
            throw new InvalidArgumentException('Slaptažodis turi būti bent 8 simbolių.');
        }
        if ($this->exists($username)) {
            throw new InvalidArgumentException('Toks vartotojas jau egzistuoja.');
        }
        $key = Encryptor::generateKey();
        $st = $this->db->prepare('INSERT INTO users (username, password_hash, encrypted_key) VALUES (?, ?, ?)');
        $st->execute([
            $username,
            password_hash($password, PASSWORD_DEFAULT),
            $this->encryptor->encrypt($key, $password),
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Prisijungimas. Grąžina ['id', 'username', 'key'] arba null.
     * RAKTAS iškoduojamas su PLAIN slaptažodžiu ir laikomas sesijoje.
     */
    public function login(string $username, string $password): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $st->execute([trim($username)]);
        $u = $st->fetch();
        if (!$u || !password_verify($password, $u['password_hash'])) {
            return null;
        }
        return [
            'id'       => (int)$u['id'],
            'username' => $u['username'],
            'key'      => $this->encryptor->decrypt($u['encrypted_key'], $password),
        ];
    }

    /**
     * Slaptažodžio keitimas: RAKTAS nekeičiamas, bet jo AES kopija
     * peršifruojama nauju slaptažodžiu.
     */
    public function changePassword(int $userId, string $oldPassword, string $newPassword): void
    {
        if (strlen($newPassword) < 8) {
            throw new InvalidArgumentException('Naujas slaptažodis turi būti bent 8 simbolių.');
        }
        $st = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $st->execute([$userId]);
        $u = $st->fetch();
        if (!$u || !password_verify($oldPassword, $u['password_hash'])) {
            throw new InvalidArgumentException('Neteisingas dabartinis slaptažodis.');
        }
        $key = $this->encryptor->decrypt($u['encrypted_key'], $oldPassword);
        $st = $this->db->prepare('UPDATE users SET password_hash = ?, encrypted_key = ? WHERE id = ?');
        $st->execute([
            password_hash($newPassword, PASSWORD_DEFAULT),
            $this->encryptor->encrypt($key, $newPassword),
            $userId,
        ]);
    }
}
