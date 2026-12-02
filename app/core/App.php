<?php
class App
{
    protected $controller = "Home";
    protected $method = "index";
    protected $params = array();

    public function __construct()
    {
        $URL = $this->getUrl();
        $file = "../app/controllers/" . ucfirst($URL[0]) . ".php";
        if (file_exists($file)) {
            $this->controller = ucfirst($URL[0]);
            unset($URL[0]);
        }
        require_once "../app/controllers/" . $this->controller . ".php";
        $this->controller = new $this->controller();

        if (isset($URL[1]) && is_callable([$this->controller, $URL[1]])) {
            $this->method = $URL[1];
            unset($URL[1]);
        }

        $this->params = array_values($URL);
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function getUrl()
    {
        $url = isset($_GET["url"]) ? $_GET["url"] : "Home";
        return explode("/", filter_var(trim($url, "/"), FILTER_SANITIZE_URL));
    }
}
