<?php

use Core\Database;
use Core\App;


$db = App::resolve(Database::class);

$heading = "My Notes";



$notes = $db->query("SELECT * FROM notes WHERE user_id = 1")->findAll();

require './views/notes/index.view.php';
