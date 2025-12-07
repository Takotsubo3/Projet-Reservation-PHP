<?php

class Autoload {

    public static function register()
    {
        spl_autoload_register(function ($class) {

            // CONTROLLERS
            $controllerPath = __DIR__ . '/../controllers/' . $class . '.php';
            if (file_exists($controllerPath)) {
                include $controllerPath;
                return;
            }

            // MODELS
            $modelPath = __DIR__ . '/../models/' . $class . '.php';
            if (file_exists($modelPath)) {
                include $modelPath;
                return;
            }

            // UTILS
            $utilsPath = __DIR__ . '/' . $class . '.php';
            if (file_exists($utilsPath)) {
                include $utilsPath;
                return;
            }
        });
    }
}

