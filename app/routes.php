<?php
use Slim\App;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

return function (App $app) {

    // Vista principal
    $app->get('/', function (Request $request, Response $response) {
        $html = file_get_contents(__DIR__ . '/../public/view/index.html');
        $response->getBody()->write($html);
        return $response->withHeader('Content-Type', 'text/html');
    });

    // API de prueba
    $app->get('/api/test', function (Request $request, Response $response) {
        $data = ['status' => 'ok', 'message' => 'API Slim funcionando correctamente'];
        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    });

    // Redirección /login → /authentication/login
    $app->get('/login', function (Request $request, Response $response) {
        return $response
            ->withHeader('Location', '/authentication/login')
            ->withStatus(302);
    });

    // Ruta /registro -> redirige a /authentication/registro
    $app->get('/registro', function (Request $request, Response $response) {
        return $response
            ->withHeader('Location', '/authentication/registro')
            ->withStatus(302);
    });

    // Ruta /recuperar-cuenta -> redirige a /authentication/recuperar-cuenta
    $app->get('/recuperar-cuenta', function ($request, $response) {
        return $response
            ->withHeader('Location', '/authentication/recuperar-cuenta')
            ->withStatus(302);
    });


    // Servir vistas de forma automática
    $app->get('/{folder}/{file}', function (Request $request, Response $response, $args) {
        $folder = $args['folder'];
        $file = $args['file'];
        $path = __DIR__ . "/../public/view/{$folder}/{$file}.html";

        if (file_exists($path)) {
            $html = file_get_contents($path);
            $response->getBody()->write($html);
            return $response->withHeader('Content-Type', 'text/html');
        }

        $response->getBody()->write("Página no encontrada");
        return $response->withStatus(404);
    });
};
