<?php
class Controller
{
    protected function view($view, $data = array())
    {
        extract($data, EXTR_SKIP);
        $file = "../app/views/" . $view . ".php";
        if (file_exists($file)) {
            include_once $file;
        } else {
            die("Page not found");
        }
    }
}
