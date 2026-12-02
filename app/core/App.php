<?php

class App
{
    protected $controller = "Home";
    protected $method = "index";
    protected $params = [];

    public function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $url = $this->getUrl();
        $controllerName = ucfirst($url[0] ?? "Home");
        $controllerFile = __DIR__ . "/../controllers/" . $controllerName . ".php";

        if (!file_exists($controllerFile)) {
            $this->notFound();
        }

        require_once $controllerFile;
        $this->controller = new $controllerName();
        unset($url[0]);

        if (isset($url[1]) && is_callable([$this->controller, $url[1]])) {
            $this->method = $url[1];
            unset($url[1]);
        } elseif (isset($url[1])) {
            $this->notFound();
        }

        $this->params = array_values($url);
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function getUrl()
    {
        $url = $_GET["url"] ?? "Home";
        $url = filter_var(trim($url, "/"), FILTER_SANITIZE_URL);
        return $url === "" ? ["Home"] : explode("/", $url);
    }

    private function notFound()
    {
        http_response_code(404);
        exit("Page not found.");
    }
}
