<?php

class Students extends Controller
{
    private function input()
    {
        $fields = ["first_name", "middle_name", "last_name", "suffix", "sex", "birth_day"];
        $data = [];

        foreach ($fields as $field) {
            $data[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : "";
        }

        foreach (["middle_name", "suffix"] as $field) {
            if ($data[$field] === "") {
                $data[$field] = null;
            }
        }

        return $data;
    }

    public function index()
    {
        $search = is_string($_GET["search"] ?? null) ? trim($_GET["search"]) : "";
        $student = new Student();

        $this->view("students/index", [
            "title" => "Student Records",
            "pageTitle" => "Student Records",
            "students" => $student->search($search),
            "search" => $search,
            "flash" => $this->getFlash(),
        ]);
    }

    public function create()
    {
        $student = new Student();
        $errors = [];
        $old = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $old = $this->input();
            $errors = $student->validate($old);

            if (empty($errors) && $student->insert($old)) {
                $this->setFlash("success", "Student record created successfully.");
                $this->redirect("/students");
            }
        }

        $this->view("students/create", [
            "title" => "Add Student",
            "pageTitle" => "Add Student",
            "errors" => $errors,
            "student" => $old,
            "flash" => null,
        ]);
    }

    public function update($id = null)
    {
        if (!ctype_digit((string) $id)) {
            $this->setFlash("danger", "The requested student record was not found.");
            $this->redirect("/students");
        }

        $student = new Student();
        $row = $student->find((int) $id);
        if (!$row) {
            $this->setFlash("danger", "The requested student record was not found.");
            $this->redirect("/students");
        }

        $errors = [];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $submitted = $this->input();
            $errors = $student->validate($submitted);

            if (empty($errors) && $student->update((int) $id, $submitted)) {
                $this->setFlash("success", "Student record updated successfully.");
                $this->redirect("/students");
            }

            $row = array_merge($row, $submitted);
        }

        $this->view("students/update", [
            "title" => "Edit Student",
            "pageTitle" => "Edit Student",
            "errors" => $errors,
            "student" => $row,
            "flash" => null,
        ]);
    }

    public function delete($id = null)
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Delete requests must use POST.");
        }

        if (ctype_digit((string) $id)) {
            $student = new Student();
            if ($student->find((int) $id) && $student->delete((int) $id)) {
                $this->setFlash("success", "Student record deleted successfully.");
            } else {
                $this->setFlash("danger", "The student record could not be deleted.");
            }
        } else {
            $this->setFlash("danger", "Invalid student ID.");
        }

        $this->redirect("/students");
    }
}
