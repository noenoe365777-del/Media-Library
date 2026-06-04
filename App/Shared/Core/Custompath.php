<?php
namespace App\Shared\Core;
spl_autoload_register(function ($class) {
    $baseDir = dirname(__DIR__) . '/';

    $paths = [
        'App/Shared/Contracts/',
        'App/Shared/Exceptions/',
        'Controller/',
        'Controller/api/',
        'App/Service/',
        'App/Repository/',
        'view/', // ItemView lives here
        'inc/', // Database, helpers if class-based
    ];

    foreach ($paths as $path) {
        $file = $baseDir . $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
