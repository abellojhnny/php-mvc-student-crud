<?php

class Home extends Controller
{
    public function index()
    {
        $student = new Student();
        $this->view("home", [
            "title" => "Dashboard",
            "pageTitle" => "Dashboard",
            "stats" => $student->statistics(),
            "flash" => $this->getFlash(),
        ]);
    }
}
