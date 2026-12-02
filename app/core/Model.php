<?php

class Model
{
    protected $table;
    protected $allowedColumns = [];

    protected function db()
    {
        return Database::connect();
    }

    protected function filter($data)
    {
        return array_intersect_key($data, array_flip($this->allowedColumns));
    }

    public function all()
    {
        return $this->db()->query("SELECT * FROM {$this->table} ORDER BY id DESC")->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE id = ? LIMIT 1");
        $stmt->execute([(int) $id]);
        return $stmt->fetch();
    }

    public function insert($data)
    {
        $data = $this->filter($data);
        if (empty($data)) {
            return false;
        }

        $columns = array_keys($data);
        $sql = "INSERT INTO {$this->table} (" . implode(", ", $columns) . ") VALUES (" . implode(", ", array_fill(0, count($columns), "?")) . ")";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute(array_values($data));
    }

    public function update($id, $data)
    {
        $data = $this->filter($data);
        if (empty($data)) {
            return false;
        }

        $set = implode(", ", array_map(function ($column) {
            return $column . " = ?";
        }, array_keys($data)));
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET {$set} WHERE id = ?");
        $values = array_values($data);
        $values[] = (int) $id;
        return $stmt->execute($values);
    }

    public function delete($id)
    {
        $stmt = $this->db()->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([(int) $id]);
    }
}
