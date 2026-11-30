<?php
//Acceso directo clase 1: https://www.youtube.com/watch?v=AjWN7XoTbHw
//Acceso directo clase 2: https://www.youtube.com/watch?v=ypm4tzgJYmY
//Acceso directo clase 3:

define("URI", $_SERVER["REQUEST_URI"]);
define("CONTROLLER_DEFAULT", "home");
define("METHOD_DEFAULT", "default");
define("REQUEST_METHOD", $_SERVER["REQUEST_METHOD"]);

class Router
{
    private $uri;
    private $controller;
    private $method;
    private $param;

    public function __construct()
    {
        $this->setUri();
        $this->setController();
        $this->setMethod();
        $this->setParam();
    }

    public function setUri() {
        $this->uri = explode ("/", URI);

    }

    public function setController(){
        $this->controller =$this->uri[3] === "" ? CONTROLLER_DEFAULT : $this->uri[3];

    }

    public function setMethod() {
        $this->method = !empty($this->uri[4]) ? $this->uri[4] : METHOD_DEFAULT;

    }

    public function setParam() {
        if (REQUEST_METHOD === "POST") {
            $this->param = $_POST;
        }
        else if (REQUEST_METHOD === "GET") {
            $this->param = !empty($this->uri[5]) ? $this->uri[5] : "
            ";

        }
    }

    public function getUri() {
        return $this->uri;
    }

    public function getController() {
        return $this->controller;
    }

    public function getMethod() {
        return $this->method;
    }

    public function getParam() {
        return $this->param;
    }
}

$router = new Router();

$controllerName = ucfirst($router->getController()) . "Controller";
$methodName = $router->getMethod();
$param = $router->getParam();

$controllerFile = "controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        
        if (method_exists($controller, $methodName)) {
            if(!empty($param)) {
                $controller->$methodName($param);
            } else {
                $controller->$methodName();
            }
        } else {
            "Método: '$methodName' no encontrado";
        }
    } else {
        echo "Clase: '$controllerName' no encontrada";
    }
} else {
    echo "Controlador '$controllerName' no encontrado";
};
