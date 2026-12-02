<?php
class Student extends Model
{
    protected $table = "students";
    protected $allowedColumns = [
        "first_name", "middle_name", "last_name", "suffix", "sex", "birth_day"
    ];

    public function validate($data)
    {
        $errors = array();

        if (trim($data["first_name"] ?? "") === "")
            $errors[] = "First name is required.";

        if (trim($data["last_name"] ?? "") === "")
            $errors[] = "Last name is required.";

        if (!in_array($data["sex"] ?? "", ["Male", "Female"], true))
            $errors[] = "Sex must be Male or Female.";

        $d = DateTime::createFromFormat("Y-m-d", $data["birth_day"] ?? "");
        if (!$d || $d->format("Y-m-d") !== ($data["birth_day"] ?? ""))
            $errors[] = "Birth day must be a valid date.";

        return $errors;
    }
}
