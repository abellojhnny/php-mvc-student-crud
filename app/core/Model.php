<?php
class Model
{
    protected $table;
    protected $allowedColumns = array();

    protected function db()
    {
        return Database::connect();
    }

    // Column names can't be bound as params, so only whitelisted keys reach the SQL.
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
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert($data)
    {
        $data = $this->filter($data);
        $cols = implode(", ", array_keys($data));
        $marks = implode(", ", array_fill(0, count($data), "?"));
        $stmt = $this->db()->prepare("INSERT INTO {$this->table} ($cols) VALUES ($marks)");
        return $stmt->execute(array_values($data));
    }

    public function update($id, $data)
    {
        $data = $this->filter($data);
        $set = implode(", ", array_map(fn($c) => "$c = ?", array_keys($data)));
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET $set WHERE id = ?");
        return $stmt->execute([...array_values($data), $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db()->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
