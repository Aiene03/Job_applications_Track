<?php
/**
 * Router Class
 * Handles URL routing and dispatching to controllers
 */

class Router {
    private $routes = [];
    private $params = [];

    /**
     * Add a route
     * @param string $route Route pattern
     * @param array $params Controller and action
     */
    public function add($route, $params = []) {
        // Convert route to regex pattern
        $route = preg_replace('/\//', '\\/', $route);
        $route = preg_replace('/\{([a-z]+)\}/', '(?P<\1>[a-z0-9-]+)', $route);
        $route = preg_replace('/\{([a-z]+):([^\}]+)\}/', '(?P<\1>\2)', $route);
        $route = '/^' . $route . '$/i';

        $this->routes[$route] = $params;
    }

    /**
     * Match the URL to a route
     * @param string $url URL to match
     * @return bool
     */
    public function match($url) {
        foreach ($this->routes as $route => $params) {
            if (preg_match($route, $url, $matches)) {
                foreach ($matches as $key => $match) {
                    if (is_string($key)) {
                        $params[$key] = $match;
                    }
                }
                $this->params = $params;
                return true;
            }
        }
        return false;
    }

    /**
     * Get the current route parameters
     * @return array
     */
    public function getParams() {
        return $this->params;
    }

    /**
     * Dispatch to the controller action
     * @param string $url URL to dispatch
     */
    public function dispatch($url) {
        $url = $this->removeQueryString($url);

        if ($this->match($url)) {
            $controller = $this->params['controller'] ?? DEFAULT_CONTROLLER;
            $controller = $this->convertToStudlyCaps($controller);
            $controller .= 'Controller';

            if (class_exists($controller)) {
                $controllerObject = new $controller();

                $action = $this->params['action'] ?? DEFAULT_ACTION;
                $action = $this->convertToCamelCase($action);

                if (method_exists($controllerObject, $action)) {
                    // Remove controller and action from params
                    unset($this->params['controller'], $this->params['action']);

                    call_user_func_array([$controllerObject, $action], $this->params);
                } else {
                    throw new Exception("Method {$action} not found in controller {$controller}");
                }
            } else {
                throw new Exception("Controller class {$controller} not found");
            }
        } else {
            throw new Exception("No route matched for URL: {$url}");
        }
    }

    /**
     * Convert string to StudlyCaps
     * @param string $string
     * @return string
     */
    protected function convertToStudlyCaps($string) {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $string)));
    }

    /**
     * Convert string to camelCase
     * @param string $string
     * @return string
     */
    protected function convertToCamelCase($string) {
        return lcfirst($this->convertToStudlyCaps($string));
    }

    /**
     * Remove query string from URL
     * @param string $url
     * @return string
     */
    protected function removeQueryString($url) {
        if ($url !== '') {
            $parts = explode('&', $url, 2);
            if (strpos($parts[0], '=') === false) {
                $url = $parts[0];
            } else {
                $url = '';
            }
        }
        return $url;
    }
}
