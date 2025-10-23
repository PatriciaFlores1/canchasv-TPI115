<?php
use Slim\Factory\AppFactory;
use Slim\Psr7\Response;

require __DIR__ . '/../vendor/autoload.php';

// Crear la app Slim
$app = AppFactory::create();

// Cargar dependencias y middlewares
require __DIR__ . '/../app/dependencies.php';
require __DIR__ . '/../app/middleware.php';

// rutas
(require __DIR__ . '/../app/routes.php')($app);

// Ejecutar la app
$app->run();
