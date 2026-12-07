<?php

/** Bazinė (abstrakti) klasė visiems DB modeliams: bendras PDO ir lentelės pavadinimas */
abstract class Model
{
    protected PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::get();
    }

    /** Kiekvienas modelis nurodo savo lentelę */
    abstract protected function table(): string;

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM ' . $this->table())->fetchColumn();
    }
}
