<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Report
{
    public function __construct(private PDO $db) {}

    public function create(int $memberId, array $data): int
    {
        $sql = 'INSERT INTO signalement
            (membre_id, titre, lieu, categorie, description, photo)
            VALUES (:membre_id, :titre, :lieu, :categorie, :description, :photo)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'membre_id' => $memberId,
            'titre' => $data['titre'],
            'lieu' => $data['lieu'],
            'categorie' => $data['categorie'],
            'description' => $data['description'],
            'photo' => $data['photo'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findForMember(int $memberId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, titre, lieu, categorie, description, photo, statut, cree_le
             FROM signalement WHERE membre_id = :membre_id ORDER BY cree_le DESC'
        );
        $stmt->execute(['membre_id' => $memberId]);
        return $stmt->fetchAll();
    }
}
