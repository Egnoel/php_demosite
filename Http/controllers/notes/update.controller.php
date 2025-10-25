<?php

use Core\App;
use Core\Database;
use Core\Validator;

require('Validator.php');


$db = App::resolve(Database::class);

$heading = "Update your Note";

$currentUserId = 1;


$note = $db->query("SELECT * FROM notes WHERE id = :id", [
    ':id' => $_POST['id']
])->findOrFail();

authorize($note['user_id'] === $currentUserId);

if(!Validator::string($_POST['body'], 1, 1000)){
    $errors['body'] = 'A body of no more than 1000 characters is required';
}

if(!empty($errors)){
    require './views/notes/edit.view.php';
}

$db->query('UPDATE notes SET body = :body WHERE id = :id',[
    ':body' => $_POST['body'],
    ':id' => $_POST['id']
]);

header('Location: /notes');
die();