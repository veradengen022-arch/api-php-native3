<?php
namespace Src;

class Router {
    private array $routes = [];

    public function add(string $method, string $path, callable $handler) {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function run() {
        $fullUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $basePath = dirname($scriptName);
        if (str_starts_with($fullUri, $basePath)) {
            $uri = substr($fullUri, strlen($basePath));
            $uri = '/' . ltrim($uri, '/');
        } else {
            // Jika basePath tidak ditemukan (misal di root domain)
            $uri = $fullUri;
        }

        $method = $_SERVER['REQUEST_METHOD'];
        
        // PERBAIKAN: Khusus kasus Postman/root, bersihkan `/index.php` jika masih ada
        $uri = str_replace('/index.php', '', $uri);

        // Jika URI kosong, pastikan menjadi '/'
        if ($uri === '') {
            $uri = '/';
        }


        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                call_user_func($route['handler']);
                return;
            }
        }

        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "error" => "Route not found. URI tried: " . $uri
        ]);
    }
}