<?php
namespace Src;

class Router
{
    private array $routes = [];
    private string $basePath;

    // Tambahkan basePath di constructor
    public function __construct(string $basePath = '')
    {
        $this->basePath = rtrim($basePath, '/'); // hapus trailing slash
    }

    public function add(string $method, string $path, callable $handler)
    {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function run()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // hapus base path
        if ($this->basePath && str_starts_with($uri, $this->basePath)) {
            $uri = substr($uri, strlen($this->basePath));
        }

        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            // ubah {id} menjadi regex (\d+)
            $pattern = "@^" . preg_replace('/\\\{[a-zA-Z0-9_]+\\\}/', '(\d+)', preg_quote($route['path'])) . "$@D";

            if ($route['method'] === $method && preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // hapus full match
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        http_response_code(404);
        echo json_encode([
            "success" => false,
            "error" => "Route not found"
        ]);
    }
}
