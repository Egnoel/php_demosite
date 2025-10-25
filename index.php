<?php

session_start();

require 'vendor/autoload.php';

// require './Core/Validator.php';
// require './Core/Middleware/Middleware.php';
// require './Core/Middleware/Auth.php';
// require './Core/Middleware/Guest.php';
// require './Core/Authenticator.php';
// require './Http/Forms/LoginForm.php';
require './Response.php';
require './functions.php';

// require './Core/Container.php';
// require './Core/App.php';
// require './Core/Database.php';
// require './Core/Session.php';
// require './Core/ValidationException.php';

require './bootstrap.php';

require './Router.php';

$router = new Router();

$routes = require './routes.php';

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

try {
    $router->route($uri, $method);
} catch (\Core\ValidationException $exception){
    \Core\Session::flash('errors', $exception->getErrors());
    \Core\Session::flash('old', $exception->getOld());

    redirect($router->previousUrl());
}

\Core\Session::unflash();