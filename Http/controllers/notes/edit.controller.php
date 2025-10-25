<?php
use Core\Database;
use Core\App;


$db = App::resolve(Database::class);

$heading = 'Edit your note';
$errors = [];

$currentUserId = 1;


$note = $db->query("SELECT * FROM notes WHERE id = :id", [
    ':id' => $_GET['id']
])->findOrFail();

authorize($note['user_id'] === $currentUserId);



require './views/notes/edit.view.php';
