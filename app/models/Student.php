<?php

class Student extends Model
{
    protected $table = "students";
    protected $allowedColumns = [
        "first_name", "middle_name", "last_name", "suffix", "sex", "birth_day"
    ];

    public function validate($data)
    {
        $errors = [];

        if (trim($data["first_name"] ?? "") === "") {
            $errors["first_name"] = "First name is required.";
        } elseif (mb_strlen(trim($data["first_name"])) > 100) {
            $errors["first_name"] = "First name must not exceed 100 characters.";
        }

        if (trim($data["last_name"] ?? "") === "") {
            $errors["last_name"] = "Last name is required.";
        } elseif (mb_strlen(trim($data["last_name"])) > 100) {
            $errors["last_name"] = "Last name must not exceed 100 characters.";
        }

        if (mb_strlen(trim($data["middle_name"] ?? "")) > 100) {
            $errors["middle_name"] = "Middle name must not exceed 100 characters.";
        }

        if (mb_strlen(trim($data["suffix"] ?? "")) > 20) {
            $errors["suffix"] = "Suffix must not exceed 20 characters.";
        }

        if (!in_array($data["sex"] ?? "", ["Male", "Female"], true)) {
            $errors["sex"] = "Sex must be Male or Female.";
        }

        $birthDay = $data["birth_day"] ?? "";
        $date = DateTime::createFromFormat("!Y-m-d", $birthDay);
        if (!$date || $date->format("Y-m-d") !== $birthDay) {
            $errors["birth_day"] = "Birth date must be a valid date.";
        } elseif ($date > new DateTime("today")) {
            $errors["birth_day"] = "Birth date cannot be in the future.";
        }

        return $errors;
    }

    public function search($term = "")
    {
        $term = trim($term);
        if ($term === "") {
            return $this->all();
        }

        $like = "%" . $term . "%";
        $sql = "SELECT * FROM students
                WHERE CAST(id AS CHAR) LIKE ?
                   OR first_name LIKE ? OR middle_name LIKE ?
                   OR last_name LIKE ? OR suffix LIKE ?
                   OR sex LIKE ? OR CAST(birth_day AS CHAR) LIKE ?
                ORDER BY id DESC";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$like, $like, $like, $like, $like, $like, $like]);
        return $stmt->fetchAll();
    }

    public function statistics()
    {
        $pdo = $this->db();
        $total = (int) $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
        $male = (int) $pdo->query("SELECT COUNT(*) FROM students WHERE sex = 'Male'")->fetchColumn();
        $female = (int) $pdo->query("SELECT COUNT(*) FROM students WHERE sex = 'Female'")->fetchColumn();
        $recent = $pdo->query("SELECT * FROM students ORDER BY created_at DESC, id DESC LIMIT 5")->fetchAll();

        return [
            "total" => $total,
            "male" => $male,
            "female" => $female,
            "recent" => $recent,
        ];
    }
}
