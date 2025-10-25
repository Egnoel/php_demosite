<?php

$router->get('/','/index.controller.php' );
$router->get('/about','/about.controller.php' );


$router->get('/notes','/notes/index.controller.php' )->only('auth');
$router->get('/notes/','/notes/index.controller.php' )->only('auth');


$router->get('/note','/notes/note.controller.php' );
$router->get('/note/','/notes/note.controller.php' );
$router->delete('/note','/notes/destroy.controller.php' );

$router->get('/note/edit','/notes/edit.controller.php' );
$router->patch('/note','/notes/update.controller.php' );

$router->get('/notes/create','/notes/create.controller.php' );
$router->get('/notes/create/','/notes/create.controller.php' );
$router->post('/notes','/notes/store.controller.php' );

$router->get('/register','/registration/create.controller.php' )->only('guest');
$router->post('/register','/controllers/registration/store.controller.php' )->only('guest');

$router->get('/login','/sessions/create.controller.php' )->only('guest');
$router->post('/login','/sessions/store.controller.php' )->only('guest');
$router->delete('/session','/sessions/destroy.controller.php' )->only('auth');