<?php


const BASE_PATH = __DIR__.'/../';

function dumpAndDie($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";

    die();
}
function urlIs($value)
{
    return $_SERVER['REQUEST_URI'] === $value;
}

function abort($code = 404)
{
    http_response_code($code);

    require ("./views/{$code}.php");

    die();
}

function authorize($condition, $status=Response::FORBIDDEN){
    if(!$condition){
        abort($status);
    }
}

function redirect($location){
    header("Location: $location");
    exit();
}

function old($key, $default = ''){
    return \Core\Session::get('old')[$key] ?? $default;
}