<?php
// app/core/Router.php
// Patch 17: دعم POST + Fallback ديناميكي /controller/method لتفادي 404 عند عدم تعريف Route صراحةً

class Router
{
    private array $routes = [];

    public function get(string $path, string $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, string $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    private function normalizeUri(): string
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // 1) بدون Rewrite: ?r=/test-db
        $r = $_GET['r'] ?? null;
        if (is_string($r) && $r !== '') {
            $uri = $r;
        } else {
            // 2) PATH_INFO: /public/index.php/test-db
            $uri = $_SERVER['PATH_INFO'] ?? null;
            if (!is_string($uri) || $uri === '') {
                // 3) REQUEST_URI (مع .htaccess سيصل هنا كـ /something)
                $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            }
        }

        // إزالة /alqahtani/public أو /alqahtani من البداية عند الحاجة
        foreach (['/alqahtani/public', '/alqahtani'] as $base) {
            if (str_starts_with($uri, $base)) {
                $uri = substr($uri, strlen($base));
                break;
            }
        }

        if ($uri === '') $uri = '/';
        if ($uri[0] !== '/') $uri = '/' . $uri;

        return $uri;
    }

    private function runAction(string $controller, string $methodName): void
    {
        $controllerFile = BASE_PATH . '/app/controllers/' . $controller . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "404 - Controller غير موجود (Controller: " . htmlspecialchars($controller, ENT_QUOTES, 'UTF-8') . ")";
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controller)) {
            http_response_code(500);
            echo "Class غير موجود داخل الملف: " . htmlspecialchars($controller, ENT_QUOTES, 'UTF-8');
            return;
        }

        $obj = new $controller();

        if (!method_exists($obj, $methodName)) {
            http_response_code(404);
            echo "404 - Method غير موجود (Method: " . htmlspecialchars($methodName, ENT_QUOTES, 'UTF-8') . ")";
            return;
        }

        $obj->$methodName();
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $this->normalizeUri();

        // ✅ 1) Route صريح (المفضل)
        if (isset($this->routes[$method][$uri])) {
            [$controller, $methodName] = explode('@', $this->routes[$method][$uri], 2);
            $this->runAction($controller, $methodName);
            return;
        }

        // ✅ 2) Fallback ديناميكي: /settlements/addTransfer
        // controller = SettlementsController, method = addTransfer
        $path = trim($uri, '/');
        if ($path === '') {
            $this->runAction('DashboardController', 'index');
            return;
        }

        $parts = explode('/', $path);
        $controllerSlug = $parts[0] ?? '';
        $methodName = $parts[1] ?? 'index';

        // settlements -> SettlementsController
        $controller = ucfirst($controllerSlug) . 'Controller';

        $this->runAction($controller, $methodName);
    }
}
