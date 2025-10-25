<?php

use Core\App;
use Core\Database;
use Core\Validator;

require('Validator.php');

$db = App::resolve(Database::class);

$heading = 'Create a note';
    $errors = [];

    if(!Validator::string($_POST['body'], 1, 1000)){
        $errors['body'] = 'A body of no more than 1000 characters is required';
    }

    if(!empty($errors)){
       return require './views/notes/create.view.php';
    }
$db->query('INSERT INTO notes(body, user_id) VALUES(:body, :user_id)',[
    ':body' => $_POST['body'],
    ':user_id' => 1
]);

header('Location: /notes/');
die();