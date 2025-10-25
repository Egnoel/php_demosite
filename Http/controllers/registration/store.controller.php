<?php


use Core\Validator;
use Core\App;

$email = $_POST['email'];
$password = $_POST['password'];

// validate the form inputs.
$errors = [];

if(!Validator::email($email)) {
    $errors['email'] = 'Please enter a valid email address';
}

if(!Validator::string($password, 5, 200)) {
    $errors['password'] = 'Please enter a valid password';
}

if(!empty($errors)) {
    return require 'views/registration/create.view.php';
}

// check if the account already exists

$db = App::resolve(\Core\Database::class);
$user = $db->query("SELECT * FROM users WHERE email = :email", [
    ':email' => $email
])->findOne();
    // if yes, redirect to a login page.
    if($user){
        header('Location: /login');
    }
    // if not, save one to the database, and then log the user in, and redirect.
    else{
        $db->query("INSERT INTO users (email, password) VALUES (:email, :password)", [
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }

    // mark that the user has logged in
login($user);

    header('Location: /');
    exit();