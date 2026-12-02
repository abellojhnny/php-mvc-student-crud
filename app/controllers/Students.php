<?php
class Students extends Controller
{
    private function redirect($path = "")
    {
        header("Location: " . ROOT . "/students" . $path);
        exit;
    }

    // Empty optional fields go in as NULL, not ""
    private function input()
    {
        $fields = ["first_name", "middle_name", "last_name", "suffix", "sex", "birth_day"];
        $data = array_map("trim", array_intersect_key($_POST, array_flip($fields)));
        foreach (["middle_name", "suffix"] as $k) {
            if (($data[$k] ?? "") === "") $data[$k] = null;
        }
        return $data;
    }

    public function index()
    {
        $this->view("students/index", [
            "students" => (new Student())->all(),
            "title" => "Student List"
        ]);
    }

    public function create()
    {
        $student = new Student();
        $errors = array();
        $old = array();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $old = $this->input();
            $errors = $student->validate($old);
            if (!$errors) {
                $student->insert($old);
                $this->redirect();
            }
        }

        $this->view("students/create", [
            "title" => "Add Student",
            "errors" => $errors,
            "student" => $old
        ]);
    }

    public function update($id = null)
    {
        $student = new Student();
        $row = $student->find($id);
        if (!$row) $this->redirect();

        $errors = array();
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $row = array_merge($row, $this->input());
            $errors = $student->validate($row);
            if (!$errors) {
                $student->update($id, $row);
                $this->redirect();
            }
        }

        $this->view("students/update", [
            "title" => "Edit Student",
            "errors" => $errors,
            "student" => $row
        ]);
    }

    public function delete($id = null)
    {
        // Only POST deletes, so a crawled/prefetched link can't wipe a record.
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            (new Student())->delete($id);
        }
        $this->redirect();
    }
}
