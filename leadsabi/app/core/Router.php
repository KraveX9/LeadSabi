<?php
class Router {
    private $routes = [];
    public function add($method, $path, $action) {
        $this->routes[] = ['method' => $method, 'path' => $path, 'action' => $action];
    }
    public function resolve($method, $path) {
        $path = trim(parse_url($path, PHP_URL_PATH), '/');
        foreach ($this->routes as $r) {
            if ($r['method'] === $method && preg_match("#^{$r['path']}$#", $path, $m)) {
                array_shift($m);
                return [$r['action'], $m];
            }
        }
        return null;
    }
    public function dispatch($method, $path) {
        $res = $this->resolve($method, $path);
        if ($res === null) {
            http_response_code(404);
            $valid = [];
            foreach ($this->routes as $r) { if ($r['method'] === 'GET') $valid[] = ($r['path'] === '' ? '(root)' : $r['path']); }
            echo "<h1>404 Not Found</h1><p>No GET route for <b>".htmlspecialchars($path)."</b>. Valid pages: ".htmlspecialchars(implode(', ', $valid))."</p>";
            return;
        }
        list($action, $args) = $res;
        list($controllerName, $methodName) = explode('@', $action);
        if (!class_exists($controllerName)) { echo "500: class $controllerName missing"; return; }
        $controller = new $controllerName();
        if (!method_exists($controller, $methodName)) { echo "500: method $methodName missing on $controllerName"; return; }
        return call_user_func_array([$controller, $methodName], $args);
    }
}
