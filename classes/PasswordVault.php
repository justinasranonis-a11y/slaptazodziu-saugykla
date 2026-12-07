<?php

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/Encryptor.php';

/** Vartotojo slaptažodžių įrašai (užkoduoti vartotojo RAKTU) */
class PasswordVault extends Model
{
    private Encryptor $encryptor;

    public function __construct(private int $userId, private string $key, ?PDO $db = null, ?Encryptor $encryptor = null)
    {
        parent::__construct($db);
        $this->encryptor = $encryptor ?? new Encryptor();
    }

    protected function table(): string
    {
        return 'passwords';
    }

    public function add(string $title, string $password): int
    {
        $title = trim($title);
        if ($title === '' || mb_strlen($title) > 100) {
            throw new InvalidArgumentException('Įveskite pavadinimą (iki 100 simbolių).');
        }
        if ($password === '') {
            throw new InvalidArgumentException('Slaptažodis negali būti tuščias.');
        }
        // created_at pildomas automatiškai (DEFAULT CURRENT_TIMESTAMP)
        $st = $this->db->prepare('INSERT INTO passwords (user_id, title, encrypted_password) VALUES (?, ?, ?)');
        $st->execute([$this->userId, $title, $this->encryptor->encrypt($password, $this->key)]);
        return (int)$this->db->lastInsertId();
    }

    /** Visi vartotojo įrašai su iškoduotais slaptažodžiais */
    public function all(): array
    {
        $st = $this->db->prepare('SELECT id, title, encrypted_password, created_at FROM passwords WHERE user_id = ? ORDER BY created_at DESC, id DESC');
        $st->execute([$this->userId]);
        $rows = [];
        foreach ($st->fetchAll() as $r) {
            $r['password'] = $this->encryptor->decrypt($r['encrypted_password'], $this->key);
            unset($r['encrypted_password']);
            $rows[] = $r;
        }
        return $rows;
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM passwords WHERE id = ? AND user_id = ?');
        $st->execute([$id, $this->userId]);
    }
}
