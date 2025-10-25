<?php

use \Http\Forms\LoginForm;
use Core\Authenticator;

$email = $_POST['email'];
$password = $_POST['password'];


    $form =LoginForm::validate([
        'email' => $email,
        'password' => $password
    ]);

// validate the form inputs.

$signedIn = (new Authenticator)->attemp($email, $password);

if(! $signedIn){
        $form->setErrors('email', 'Wrong email or password')->throw();
}

redirect('/');



