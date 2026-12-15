<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class User
{
    public function __construct(private PDO $db) {}

    public function create(string $prenom, string $email, string $password): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO membre (prenom, email, mot_de_passe) VALUES (:prenom, :email, :password)'
        );
        $stmt->execute([
            'prenom' => $prenom,
            'email' => mb_strtolower($email),
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM membre WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => mb_strtolower($email)]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM membre WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => mb_strtolower($email)]);
        return (bool) $stmt->fetchColumn();
    }
}
