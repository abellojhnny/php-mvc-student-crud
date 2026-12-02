<?php

class Controller
{
    protected function view($view, $data = [])
    {
        extract($data, EXTR_SKIP);
        $file = __DIR__ . "/../views/" . $view . ".php";

        if (!file_exists($file)) {
            http_response_code(404);
            exit("Page not found.");
        }

        include $file;
    }

    protected function redirect($path)
    {
        header("Location: " . ROOT . $path);
        exit;
    }

    protected function setFlash($type, $message)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION["flash"] = ["type" => $type, "message" => $message];
    }

    protected function getFlash()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $flash = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);
        return $flash;
    }
}
