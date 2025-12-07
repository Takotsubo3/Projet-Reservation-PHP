<?php
class Router
{
    public function dispatch($url)
    {
        $url = explode('?', $url)[0];
  
        $baseFolder = 'MVC';
        $url = trim($url, '/');

        if (strpos($url, $baseFolder) === 0) {
            $url = substr($url, strlen($baseFolder));
            $url = trim($url, '/');
        }


        $urlSegments = explode('/', $url);

        $controller = !empty($urlSegments[0]) ? ucfirst($urlSegments[0]) . 'Controller' : null;
      

        if (!$controller) {
            die('<p>404: No controller in URL</p>');
        }

        $controllerFile = __DIR__ . '/../controllers/' . $controller . '.php';
        

        if (!file_exists($controllerFile)) {
            die("<p>Controller not found: $controllerFile</p>");
        }

        require_once $controllerFile;

        if (!class_exists($controller)) {
            die("<p>Class $controller not found in file</p>");
        }

        $controllerInstance = new $controller();

        $method = isset($urlSegments[1]) && $urlSegments[1] !== '' ? $urlSegments[1] : 'index';


        if (!method_exists($controllerInstance, $method)) {
            die("<p>Method $method not found in controller $controller</p>");
        }

        
        $params = array_slice($urlSegments, 2);


        return call_user_func_array([$controllerInstance, $method], $params);
    }
}


