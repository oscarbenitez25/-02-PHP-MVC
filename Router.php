<?php
/**
 * Router
 * Dirigeix cada petició HTTP cap al controlador i l'acció adequats.
 * Calcula sol el basePath (carpeta on està instal·lada l'aplicació).
 */
class Router
{
    /** Rutes registrades: [method, path, controller, action] */
    private array $routes = [];

    /** Carpeta de l'aplicació dins de localhost (p. ex. "/mini-mvc" o "") */
    private string $basePath;

    /**
     * Calcula el basePath a partir de $_SERVER['SCRIPT_NAME'].
     * Així funciona a qualsevol carpeta sense tocar el codi.
     */
    public function __construct()
    {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $this->basePath = rtrim($dir, '/');
    }

    /** Retorna el basePath (per construir URLs a les vistes). */
    public function getBasePath(): string
    {
        return $this->basePath;
    }

    /**
     * Registra una ruta.
     * Exemple: addRoute('GET', '/tasques/{id}/edit', 'TaskController', 'edit');
     */
    public function addRoute(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method'     => $method,
            'path'       => $path,
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    /**
     * Converteix una ruta com /tasques/{id} en una expressió regular.
     */
    private function toPattern(string $routePath): string
    {
        $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
        return "#^$pattern$#";
    }

    /**
     * Processa la petició actual: busca la ruta i executa el controlador.
     * Les rutes fixes (/tasques/create) es proven abans que les dinàmiques.
     */
    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestPath   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Traiem el basePath de la URL: /mini-mvc/tasques → /tasques
        if ($this->basePath !== '' && strpos($requestPath, $this->basePath) === 0) {
            $requestPath = substr($requestPath, strlen($this->basePath));
        }
        if ($requestPath === '' || $requestPath === false) {
            $requestPath = '/';
        }

        // Primer les rutes fixes, després les dinàmiques (amb {param})
        $fixes = [];
        $dinamiques = [];
        foreach ($this->routes as $route) {
            if (strpos($route['path'], '{') === false) {
                $fixes[] = $route;
            } else {
                $dinamiques[] = $route;
            }
        }

        foreach (array_merge($fixes, $dinamiques) as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }
            if (preg_match($this->toPattern($route['path']), $requestPath, $matches) === 1) {
                $params     = array_slice($matches, 1);   // ['5']
                $controller = new $route['controller']();
                $action     = $route['action'];
                $controller->$action(...$params);
                return;
            }
        }

        // Cap ruta coincideix: 404
        (new HomeController())->notFound();
    }
}
