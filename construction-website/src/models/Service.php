<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Service extends Model {
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM services ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function countAll(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM services");
        return (int)$stmt->fetchColumn();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO services (title, description, icon) VALUES (:title, :description, :icon)");
        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'icon' => $data['icon']
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM services WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function update($id, array $data) {
        $stmt = $this->db->prepare(
            "UPDATE services
             SET title = :title,
                 description = :description,
                 icon = :icon
             WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'description' => $data['description'],
            'icon' => $data['icon'],
        ]);
    }
}
