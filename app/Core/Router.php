<?php
namespace App\Core;

class Router {
    private array $routes = ['GET'=>[], 'POST'=>[]];

    public function get(string $path, string $handler){ $this->routes['GET'][$path]=$handler; }
    public function post(string $path, string $handler){ $this->routes['POST'][$path]=$handler; }

    public function dispatch(){
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        foreach($this->routes[$method] as $route=>$handler){
            $pattern = "@^" . preg_replace('@\{(\w+)\}@', '(?P<$1>\d+)', $route) . "$@";
            if (preg_match($pattern, $uri, $m)){
                [$controller,$action] = explode('@',$handler);
                $fqcn = "App\\Controllers\\$controller";
                $c = new $fqcn();
                return $c->$action(array_filter($m,'is_string',ARRAY_FILTER_USE_KEY));
            }
        }
        http_response_code(404);
        echo "Not found";
    }
}
