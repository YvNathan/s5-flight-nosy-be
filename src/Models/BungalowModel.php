<?php

declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class BungalowModel
{
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function tous(): array
    {
        return $this->db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll();
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
