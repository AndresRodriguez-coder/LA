<?php

class PQRSF {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function create($data) {
        $sql = "INSERT INTO pqrsf (type, subject, description, priority, category, due_date, created_by, assigned_to, is_recurring) 
                VALUES (:type, :subject, :description, :priority, :category, :due_date, :created_by, :assigned_to, :is_recurring)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function getAll($filters = []) {
        $sql = "SELECT p.*, u.name as creator_name, a.name as assigned_name 
                FROM pqrsf p 
                LEFT JOIN users u ON p.created_by = u.id 
                LEFT JOIN users a ON p.assigned_to = a.id
                WHERE p.deleted_at IS NULL";

        $params = [];
        if (!empty($filters['type'])) {
            $sql .= " AND p.type = :type";
            $params[':type'] = $filters['type'];
        }
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $sql .= " AND p.priority = :priority";
            $params[':priority'] = $filters['priority'];
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT p.*, u.name as creator_name, a.name as assigned_name 
                FROM pqrsf p 
                LEFT JOIN users u ON p.created_by = u.id 
                LEFT JOIN users a ON p.assigned_to = a.id
                WHERE p.id = ? AND p.deleted_at IS NULL";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $data) {
        $fields = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
        }
        $sql = "UPDATE pqrsf SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $sql = "UPDATE pqrsf SET deleted_at = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
